<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\RideRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PassengerRideController extends Controller
{
    public function createRide(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pickup_latitude' => 'required|numeric|between:-90,90',
            'pickup_longitude' => 'required|numeric|between:-180,180',
            'destination_latitude' => 'required|numeric|between:-90,90',
            'destination_longitude' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $passengerId = $request->header('X-User-Id');
        $passenger = User::find($passengerId);

        if (!$passenger || !$passenger->isPassenger()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid passenger'
            ], 403);
        }

        $ride = Ride::create([
            'passenger_id' => $passengerId,
            'pickup_latitude' => $request->pickup_latitude,
            'pickup_longitude' => $request->pickup_longitude,
            'destination_latitude' => $request->destination_latitude,
            'destination_longitude' => $request->destination_longitude,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ride request created successfully',
            'data' => $ride
        ], 201);
    }

    public function approveDriver(Request $request, int $rideId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $passengerId = $request->header('X-User-Id');
        $ride = Ride::find($rideId);

        if (!$ride) {
            return response()->json([
                'success' => false,
                'message' => 'Ride not found'
            ], 404);
        }

        if ($ride->passenger_id != $passengerId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to approve driver for this ride'
            ], 403);
        }

        if (!$ride->isPending() && $ride->status !== 'requested') {
            return response()->json([
                'success' => false,
                'message' => 'Ride cannot be approved in current status'
            ], 400);
        }

        $rideRequest = RideRequest::where('ride_id', $rideId)
            ->where('driver_id', $request->driver_id)
            ->where('status', 'pending')
            ->first();

        if (!$rideRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Driver has not requested this ride'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $rideRequest->update(['status' => 'approved']);
            
            RideRequest::where('ride_id', $rideId)
                ->where('driver_id', '!=', $request->driver_id)
                ->update(['status' => 'rejected']);

            $ride->update([
                'driver_id' => $request->driver_id,
                'status' => 'in_progress'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Driver approved successfully',
                'data' => $ride->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve driver'
            ], 500);
        }
    }

    public function completeRide(Request $request, int $rideId): JsonResponse
    {
        $passengerId = $request->header('X-User-Id');
        $ride = Ride::find($rideId);

        if (!$ride) {
            return response()->json([
                'success' => false,
                'message' => 'Ride not found'
            ], 404);
        }

        if ($ride->passenger_id != $passengerId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to complete this ride'
            ], 403);
        }

        if ($ride->status !== 'in_progress' && $ride->status !== 'driver_completed') {
            return response()->json([
                'success' => false,
                'message' => 'Ride cannot be completed in current status'
            ], 400);
        }

        if ($ride->passenger_completed_at) {
            return response()->json([
                'success' => false,
                'message' => 'Ride already marked as completed by passenger'
            ], 400);
        }

        $ride->update([
            'passenger_completed_at' => now(),
            'status' => $ride->driver_completed_at ? 'completed' : 'passenger_completed'
        ]);

        $ride->checkAndUpdateCompletion();

        return response()->json([
            'success' => true,
            'message' => 'Ride marked as completed by passenger',
            'data' => $ride->fresh()
        ]);
    }
}
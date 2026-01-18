<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverLocation;
use App\Models\Ride;
use App\Models\RideRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DriverRideController extends Controller
{
    public function updateLocation(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $driverId = $request->header('X-User-Id');
        $driver = User::find($driverId);

        if (!$driver || !$driver->isDriver()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid driver'
            ], 403);
        }

        $location = DriverLocation::updateOrCreate(
            ['driver_id' => $driverId],
            [
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'updated_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'data' => $location
        ]);
    }

    public function getNearbyRides(Request $request): JsonResponse
    {
        $driverId = $request->header('X-User-Id');
        $driver = User::find($driverId);

        if (!$driver || !$driver->isDriver()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid driver'
            ], 403);
        }

        $driverLocation = DriverLocation::where('driver_id', $driverId)->first();

        if (!$driverLocation) {
            return response()->json([
                'success' => false,
                'message' => 'Driver location not found. Please update your location first.'
            ], 400);
        }

        $radius = $request->input('radius', 5);

        $nearbyRides = Ride::where('status', 'pending')
            ->orWhere('status', 'requested')
            ->get()
            ->filter(function ($ride) use ($driverLocation, $radius) {
                $distance = $this->calculateDistance(
                    $driverLocation->latitude,
                    $driverLocation->longitude,
                    $ride->pickup_latitude,
                    $ride->pickup_longitude
                );
                return $distance <= $radius;
            })
            ->map(function ($ride) use ($driverLocation) {
                $distance = $this->calculateDistance(
                    $driverLocation->latitude,
                    $driverLocation->longitude,
                    $ride->pickup_latitude,
                    $ride->pickup_longitude
                );
                $ride->distance_km = round($distance, 2);
                return $ride;
            })
            ->sortBy('distance_km')
            ->values();

        return response()->json([
            'success' => true,
            'data' => $nearbyRides
        ]);
    }

    public function requestRide(Request $request, int $rideId): JsonResponse
    {
        $driverId = $request->header('X-User-Id');
        $driver = User::find($driverId);

        if (!$driver || !$driver->isDriver()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid driver'
            ], 403);
        }

        $ride = Ride::find($rideId);

        if (!$ride) {
            return response()->json([
                'success' => false,
                'message' => 'Ride not found'
            ], 404);
        }

        if (!$ride->isPending() && $ride->status !== 'requested') {
            return response()->json([
                'success' => false,
                'message' => 'Ride is not available for requests'
            ], 400);
        }

        $existingRequest = RideRequest::where('ride_id', $rideId)
            ->where('driver_id', $driverId)
            ->first();

        if ($existingRequest) {
            return response()->json([
                'success' => false,
                'message' => 'You have already requested this ride'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $rideRequest = RideRequest::create([
                'ride_id' => $rideId,
                'driver_id' => $driverId,
                'status' => 'pending',
            ]);

            $ride->update(['status' => 'requested']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ride request sent successfully',
                'data' => $rideRequest
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to request ride'
            ], 500);
        }
    }

    public function completeRide(Request $request, int $rideId): JsonResponse
    {
        $driverId = $request->header('X-User-Id');
        $ride = Ride::find($rideId);

        if (!$ride) {
            return response()->json([
                'success' => false,
                'message' => 'Ride not found'
            ], 404);
        }

        if ($ride->driver_id != $driverId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to complete this ride'
            ], 403);
        }

        if ($ride->status !== 'in_progress' && $ride->status !== 'passenger_completed') {
            return response()->json([
                'success' => false,
                'message' => 'Ride cannot be completed in current status'
            ], 400);
        }

        if ($ride->driver_completed_at) {
            return response()->json([
                'success' => false,
                'message' => 'Ride already marked as completed by driver'
            ], 400);
        }

        $ride->update([
            'driver_completed_at' => now(),
            'status' => $ride->passenger_completed_at ? 'completed' : 'driver_completed'
        ]);

        $ride->checkAndUpdateCompletion();

        return response()->json([
            'success' => true,
            'message' => 'Ride marked as completed by driver',
            'data' => $ride->fresh()
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371;

        $latDiff = deg2rad($lat2 - $lat1);
        $lonDiff = deg2rad($lon2 - $lon1);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDiff / 2) * sin($lonDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;

class AdminRideController extends Controller
{
    public function index(Request $request)
    {
        $query = Ride::with(['passenger', 'driver'])
            ->orderBy('created_at', 'desc');

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->whereHas('passenger', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('driver', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $rides = $query->paginate(15);

        return view('admin.rides.index', compact('rides'));
    }

    public function show($id)
    {
        $ride = Ride::with(['passenger', 'driver', 'rideRequests.driver'])
            ->findOrFail($id);

        return view('admin.rides.show', compact('ride'));
    }
}
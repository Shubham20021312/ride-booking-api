@extends('admin.layout')

@section('title', 'Ride Details - Admin Panel')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('admin.rides.index') }}" class="btn btn-secondary">← Back to All Rides</a>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>Ride #{{ $ride->id }}</h2>
        <span class="badge badge-{{ str_replace('_', '-', $ride->status) }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
            {{ ucwords(str_replace('_', ' ', $ride->status)) }}
        </span>
    </div>

    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-label">Passenger</div>
            <div class="detail-value">
                <strong>{{ $ride->passenger->name }}</strong><br>
                {{ $ride->passenger->email }}
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Driver</div>
            <div class="detail-value">
                @if($ride->driver)
                    <strong>{{ $ride->driver->name }}</strong><br>
                    {{ $ride->driver->email }}
                @else
                    <span style="color: #95a5a6;">Not assigned yet</span>
                @endif
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Created At</div>
            <div class="detail-value">{{ $ride->created_at->format('F d, Y') }}<br>{{ $ride->created_at->format('h:i A') }}</div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Last Updated</div>
            <div class="detail-value">{{ $ride->updated_at->format('F d, Y') }}<br>{{ $ride->updated_at->format('h:i A') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 1rem;">Location Details</h3>
    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-label">Pickup Location</div>
            <div class="detail-value">
                <strong>Latitude:</strong> {{ $ride->pickup_latitude }}<br>
                <strong>Longitude:</strong> {{ $ride->pickup_longitude }}
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Destination Location</div>
            <div class="detail-value">
                <strong>Latitude:</strong> {{ $ride->destination_latitude }}<br>
                <strong>Longitude:</strong> {{ $ride->destination_longitude }}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 1rem;">Completion Status</h3>
    <div class="detail-grid">
        <div class="detail-item">
            <div class="detail-label">Passenger Completion</div>
            <div class="detail-value">
                @if($ride->passenger_completed_at)
                    ✅ Completed<br>
                    <small>{{ $ride->passenger_completed_at->format('F d, Y h:i A') }}</small>
                @else
                    ⏳ Not completed yet
                @endif
            </div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Driver Completion</div>
            <div class="detail-value">
                @if($ride->driver_completed_at)
                    ✅ Completed<br>
                    <small>{{ $ride->driver_completed_at->format('F d, Y h:i A') }}</small>
                @else
                    ⏳ Not completed yet
                @endif
            </div>
        </div>
    </div>
</div>

@if($ride->rideRequests->count() > 0)
<div class="card">
    <h3 style="margin-bottom: 1rem;">Driver Requests ({{ $ride->rideRequests->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>Driver Name</th>
                <th>Email</th>
                <th>Request Status</th>
                <th>Requested At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ride->rideRequests as $request)
            <tr>
                <td><strong>{{ $request->driver->name }}</strong></td>
                <td>{{ $request->driver->email }}</td>
                <td>
                    <span class="badge badge-{{ $request->status }}">
                        {{ ucfirst($request->status) }}
                    </span>
                </td>
                <td>{{ $request->created_at->format('M d, Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="card" style="background-color: #ecf0f1;">
    <h4 style="margin-bottom: 0.5rem;">Status Flow</h4>
    <p style="color: #555; line-height: 1.8;">
        <strong>Pending</strong> → <strong>Requested</strong> (when driver requests) → <strong>In Progress</strong> (when passenger approves) → 
        <strong>Passenger/Driver Completed</strong> (when one party completes) → <strong>Completed</strong> (when both complete)
    </p>
</div>
@endsection
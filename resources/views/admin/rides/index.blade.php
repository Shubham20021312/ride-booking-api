@extends('admin.layout')

@section('title', 'All Rides - Admin Panel')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 1.5rem;">All Rides</h2>

    <form method="GET" action="{{ route('admin.rides.index') }}" class="filter-form">
        <div class="form-group">
            <label for="status">Filter by Status</label>
            <select name="status" id="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="requested" {{ request('status') == 'requested' ? 'selected' : '' }}>Requested</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="passenger_completed" {{ request('status') == 'passenger_completed' ? 'selected' : '' }}>Passenger Completed</option>
                <option value="driver_completed" {{ request('status') == 'driver_completed' ? 'selected' : '' }}>Driver Completed</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <div class="form-group">
            <label for="search">Search Passenger/Driver</label>
            <input type="text" name="search" id="search" class="form-control" placeholder="Enter name or email" value="{{ request('search') }}">
        </div>

        <div class="form-group" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.rides.index') }}" class="btn btn-secondary" style="margin-left: 0.5rem;">Clear</a>
        </div>
    </form>

    @if($rides->count() > 0)
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Passenger</th>
                <th>Driver</th>
                <th>Pickup Location</th>
                <th>Destination</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rides as $ride)
            <tr>
                <td>#{{ $ride->id }}</td>
                <td>
                    <strong>{{ $ride->passenger->name }}</strong><br>
                    <small style="color: #7f8c8d;">{{ $ride->passenger->email }}</small>
                </td>
                <td>
                    @if($ride->driver)
                        <strong>{{ $ride->driver->name }}</strong><br>
                        <small style="color: #7f8c8d;">{{ $ride->driver->email }}</small>
                    @else
                        <span style="color: #95a5a6;">Not assigned</span>
                    @endif
                </td>
                <td>
                    {{ number_format($ride->pickup_latitude, 4) }},<br>
                    {{ number_format($ride->pickup_longitude, 4) }}
                </td>
                <td>
                    {{ number_format($ride->destination_latitude, 4) }},<br>
                    {{ number_format($ride->destination_longitude, 4) }}
                </td>
                <td>
                    <span class="badge badge-{{ str_replace('_', '-', $ride->status) }}">
                        {{ ucwords(str_replace('_', ' ', $ride->status)) }}
                    </span>
                </td>
                <td>{{ $ride->created_at->format('M d, Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.rides.show', $ride->id) }}" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">View Details</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        @if ($rides->onFirstPage())
            <span class="page-link" style="opacity: 0.5; cursor: not-allowed;">Previous</span>
        @else
            <a href="{{ $rides->previousPageUrl() }}" class="page-link">Previous</a>
        @endif

        @for ($i = 1; $i <= $rides->lastPage(); $i++)
            <a href="{{ $rides->url($i) }}" class="page-link {{ $i == $rides->currentPage() ? 'active' : '' }}">
                {{ $i }}
            </a>
        @endfor

        @if ($rides->hasMorePages())
            <a href="{{ $rides->nextPageUrl() }}" class="page-link">Next</a>
        @else
            <span class="page-link" style="opacity: 0.5; cursor: not-allowed;">Next</span>
        @endif
    </div>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">📭</div>
        <h3>No rides found</h3>
        <p>Try adjusting your filters or check back later.</p>
    </div>
    @endif
</div>
@endsection
@extends('layouts.app')

@section('title', 'Services - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Services</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('services.returning-customer') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-repeat me-1"></i>Returning Customer
        </a>
        <a href="{{ route('services.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Service
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('services.index') }}" class="row g-3">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by registration..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="service_type" class="form-select">
                    <option value="">All Types</option>
                    @foreach($serviceTypes as $type)
                        <option value="{{ $type }}" {{ request('service_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control" placeholder="From" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control" placeholder="To" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Services Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vehicle</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Cost</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td><a href="{{ route('services.show', $service) }}">#{{ $service->id }}</a></td>
                    <td>{{ $service->vehicle->registration_number }}</td>
                    <td>{{ $service->vehicle->customer->full_name }}</td>
                    <td>
                        <span class="badge bg-{{ $service->service_type == 'Full' ? 'info' : 'secondary' }}">
                            {{ $service->service_type }}
                        </span>
                    </td>
                    <td>
                        <span class="badge status-{{ str_replace(' ', '-', strtolower($service->status)) }}">
                            {{ $service->status }}
                        </span>
                    </td>
                    <td>KES {{ number_format($service->total_cost, 2) }}</td>
                    <td>KES {{ number_format($service->total_paid, 2) }}</td>
                    <td>
                        @if($service->balance > 0)
                            <span class="text-danger fw-medium">KES {{ number_format($service->balance, 2) }}</span>
                        @else
                            <span class="text-success">Paid</span>
                        @endif
                    </td>
                    <td>{{ $service->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No services found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="card-footer">
        {{ $services->links() }}
    </div>
    @endif
</div>
@endsection

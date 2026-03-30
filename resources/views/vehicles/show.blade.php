@extends('layouts.app')

@section('title', $vehicle->registration_number . ' - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Vehicle Details</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-success">
            <i class="bi bi-wrench me-1"></i>New Service
        </a>
        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Vehicle Information -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>Vehicle Information
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Registration</td>
                        <td class="text-end fw-medium">{{ $vehicle->registration_number }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Make</td>
                        <td class="text-end fw-medium">{{ $vehicle->make }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Model</td>
                        <td class="text-end fw-medium">{{ $vehicle->model }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Category</td>
                        <td class="text-end">
                            <span class="badge bg-secondary">{{ $vehicle->category }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Chassis Number</td>
                        <td class="text-end fw-medium">{{ $vehicle->chassis_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Current Mileage</td>
                        <td class="text-end fw-medium">{{ number_format($vehicle->current_mileage) }} km</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Owner</td>
                        <td class="text-end">
                            <a href="{{ route('customers.show', $vehicle->customer) }}">
                                {{ $vehicle->customer->full_name }}
                            </a>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Service History -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Service History</span>
                <span class="badge bg-primary">{{ $vehicle->services->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Service ID</th>
                            <th>Type</th>
                            <th>Driver</th>
                            <th>Status</th>
                            <th>Cost</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicle->services as $service)
                        <tr>
                            <td><a href="{{ route('services.show', $service) }}">#{{ $service->id }}</a></td>
                            <td>
                                <span class="badge bg-{{ $service->service_type == 'Full' ? 'info' : 'secondary' }}">
                                    {{ $service->service_type }}
                                </span>
                            </td>
                            <td>{{ $service->driver_name }}</td>
                            <td>
                                <span class="badge status-{{ str_replace(' ', '-', strtolower($service->status)) }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td>KES {{ number_format($service->total_cost, 2) }}</td>
                            <td>{{ $service->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No service history
                                <br>
                                <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-success mt-2">
                                    <i class="bi bi-plus-lg me-1"></i>Create First Service
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

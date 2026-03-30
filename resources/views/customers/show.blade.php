@extends('layouts.app')

@section('title', $customer->full_name . ' - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Customer Details</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-success">
            <i class="bi bi-car-front me-1"></i>Add Vehicle
        </a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Customer Information -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>Personal Information
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Full Name</td>
                        <td class="text-end fw-medium">{{ $customer->full_name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Phone</td>
                        <td class="text-end fw-medium">{{ $customer->phone }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td class="text-end fw-medium">{{ $customer->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">National ID</td>
                        <td class="text-end fw-medium">{{ $customer->national_id }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Address</td>
                        <td class="text-end fw-medium">{{ $customer->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Registered</td>
                        <td class="text-end fw-medium">{{ $customer->created_at->format('M d, Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Vehicles -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-car-front me-2"></i>Vehicles</span>
                <span class="badge bg-primary">{{ $customer->vehicles->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Registration</th>
                            <th>Make & Model</th>
                            <th>Category</th>
                            <th>Mileage</th>
                            <th>Services</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->vehicles as $vehicle)
                        <tr>
                            <td>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="text-decoration-none fw-medium">
                                    {{ $vehicle->registration_number }}
                                </a>
                            </td>
                            <td>{{ $vehicle->full_name }}</td>
                            <td>{{ $vehicle->category }}</td>
                            <td>{{ number_format($vehicle->current_mileage) }} km</td>
                            <td>
                                <span class="badge bg-info">{{ $vehicle->services->count() }}</span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-outline-success" title="New Service">
                                        <i class="bi bi-wrench"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No vehicles registered
                                <br>
                                <a href="{{ route('vehicles.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-success mt-2">
                                    <i class="bi bi-plus-lg me-1"></i>Add First Vehicle
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Services -->
        @if($customer->vehicles->isNotEmpty())
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-wrench me-2"></i>Recent Services</span>
                <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Service ID</th>
                            <th>Vehicle</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $recentServices = $customer->vehicles->flatMap(function($vehicle) {
                                return $vehicle->services;
                            })->sortByDesc('created_at')->take(5);
                        @endphp
                        @forelse($recentServices as $service)
                        <tr>
                            <td><a href="{{ route('services.show', $service) }}">#{{ $service->id }}</a></td>
                            <td>{{ $service->vehicle->registration_number }}</td>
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
                            <td>{{ $service->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No services yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Vehicles - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Vehicles</h2>
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Register Vehicle
    </a>
</div>

<!-- Search and Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('vehicles.index') }}" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by registration..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="customer_id" class="form-select">
                    <option value="">All Customers</option>
                    @foreach($customers as $id => $name)
                        <option value="{{ $id }}" {{ request('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Vehicles Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Registration</th>
                    <th>Make & Model</th>
                    <th>Category</th>
                    <th>Customer</th>
                    <th>Mileage</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                <tr>
                    <td>
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="text-decoration-none fw-medium">
                            {{ $vehicle->registration_number }}
                        </a>
                    </td>
                    <td>{{ $vehicle->full_name }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $vehicle->category }}</span>
                    </td>
                    <td>
                        <a href="{{ route('customers.show', $vehicle->customer) }}" class="text-decoration-none">
                            {{ $vehicle->customer->full_name }}
                        </a>
                    </td>
                    <td>{{ number_format($vehicle->current_mileage) }} km</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-sm btn-outline-success" title="New Service">
                                <i class="bi bi-wrench"></i>
                            </a>
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger confirm-delete" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No vehicles found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($vehicles->hasPages())
    <div class="card-footer">
        {{ $vehicles->links() }}
    </div>
    @endif
</div>
@endsection

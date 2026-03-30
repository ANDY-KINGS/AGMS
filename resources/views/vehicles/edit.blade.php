@extends('layouts.app')

@section('title', 'Edit Vehicle - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Edit Vehicle</h2>
    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to List
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>Vehicle Information
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="customer_id" class="form-label">Owner (Customer) <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                    id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $id => $name)
                                    <option value="{{ $id }}" {{ old('customer_id', $vehicle->customer_id) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="registration_number" class="form-label">Registration Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                                   id="registration_number" name="registration_number" 
                                   value="{{ old('registration_number', $vehicle->registration_number) }}" required>
                            @error('registration_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" 
                                    id="category" name="category" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $vehicle->category) == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="make" class="form-label">Make <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('make') is-invalid @enderror" 
                                   id="make" name="make" value="{{ old('make', $vehicle->make) }}" required>
                            @error('make')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                   id="model" name="model" value="{{ old('model', $vehicle->model) }}" required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="chassis_number" class="form-label">Chassis Number</label>
                            <input type="text" class="form-control @error('chassis_number') is-invalid @enderror" 
                                   id="chassis_number" name="chassis_number" value="{{ old('chassis_number', $vehicle->chassis_number) }}">
                            @error('chassis_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="current_mileage" class="form-label">Current Mileage (km) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_mileage') is-invalid @enderror" 
                                   id="current_mileage" name="current_mileage" 
                                   value="{{ old('current_mileage', $vehicle->current_mileage) }}" min="0" required>
                            @error('current_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Vehicle
                        </button>
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-2"></i>Vehicle Info
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Vehicle ID:</strong> #{{ $vehicle->id }}</p>
                <p class="mb-2"><strong>Registered:</strong> {{ $vehicle->created_at->format('M d, Y') }}</p>
                <p class="mb-0"><strong>Services:</strong> {{ $vehicle->services->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Register Vehicle - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Register New Vehicle</h2>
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
                <form method="POST" action="{{ route('vehicles.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="customer_id" class="form-label">Owner (Customer) <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                    id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $id => $name)
                                    <option value="{{ $id }}" {{ old('customer_id', $preselectedCustomer) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="mt-2">
                                <a href="{{ route('customers.create') }}" class="small text-primary">
                                    <i class="bi bi-plus-circle me-1"></i>Create new customer
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="registration_number" class="form-label">Registration Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                                   id="registration_number" name="registration_number" 
                                   value="{{ old('registration_number') }}" 
                                   placeholder="e.g., KAB 123A" required>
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
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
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
                                   id="make" name="make" value="{{ old('make') }}" 
                                   placeholder="e.g., Toyota" required>
                            @error('make')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                   id="model" name="model" value="{{ old('model') }}" 
                                   placeholder="e.g., Corolla" required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="chassis_number" class="form-label">Chassis Number</label>
                            <input type="text" class="form-control @error('chassis_number') is-invalid @enderror" 
                                   id="chassis_number" name="chassis_number" value="{{ old('chassis_number') }}">
                            @error('chassis_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="current_mileage" class="form-label">Current Mileage (km) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_mileage') is-invalid @enderror" 
                                   id="current_mileage" name="current_mileage" 
                                   value="{{ old('current_mileage', 0) }}" min="0" required>
                            @error('current_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Register Vehicle
                        </button>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Quick Tips
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Registration number must be unique</li>
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Select the correct vehicle category</li>
                    <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Enter current odometer reading</li>
                    <li><i class="bi bi-check2 text-success me-2"></i>You can create a service after registration</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Service #' . $service->id . ' - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Edit Service #{{ $service->id }}</h2>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Service
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-wrench me-2"></i>Service Information
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('services.update', $service) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="service_type" class="form-label">Service Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('service_type') is-invalid @enderror" 
                                    id="service_type" name="service_type" required>
                                <option value="">Select Type</option>
                                @foreach($serviceTypes as $type)
                                    <option value="{{ $type }}" {{ old('service_type', $service->service_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">Select Status</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status', $service->status) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="service_bay_number" class="form-label">Service Bay Number</label>
                            <input type="number" class="form-control @error('service_bay_number') is-invalid @enderror" 
                                   id="service_bay_number" name="service_bay_number" 
                                   value="{{ old('service_bay_number', $service->service_bay_number) }}" min="1">
                            @error('service_bay_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="current_mileage" class="form-label">Current Mileage (km) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_mileage') is-invalid @enderror" 
                                   id="current_mileage" name="current_mileage" 
                                   value="{{ old('current_mileage', $service->current_mileage) }}" min="0" required>
                            @error('current_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="driver_name" class="form-label">Driver Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('driver_name') is-invalid @enderror" 
                                   id="driver_name" name="driver_name" value="{{ old('driver_name', $service->driver_name) }}" required>
                            @error('driver_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="driver_phone" class="form-label">Driver Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('driver_phone') is-invalid @enderror" 
                                   id="driver_phone" name="driver_phone" value="{{ old('driver_phone', $service->driver_phone) }}" required>
                            @error('driver_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="driver_email" class="form-label">Driver Email</label>
                            <input type="email" class="form-control @error('driver_email') is-invalid @enderror" 
                                   id="driver_email" name="driver_email" value="{{ old('driver_email', $service->driver_email) }}">
                            @error('driver_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="service_notes" class="form-label">Service Notes</label>
                            <textarea class="form-control @error('service_notes') is-invalid @enderror" 
                                      id="service_notes" name="service_notes" rows="3">{{ old('service_notes', $service->service_notes) }}</textarea>
                            @error('service_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Service
                        </button>
                        <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>Vehicle Info
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Registration:</strong> {{ $service->vehicle->registration_number }}</p>
                <p class="mb-2"><strong>Make/Model:</strong> {{ $service->vehicle->full_name }}</p>
                <p class="mb-2"><strong>Customer:</strong> {{ $service->vehicle->customer->full_name }}</p>
                <p class="mb-0"><strong>Created:</strong> {{ $service->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

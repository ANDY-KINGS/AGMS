@extends('layouts.app')

@section('title', 'New Service - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Create New Service</h2>
    <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to List
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-wrench me-2"></i>Service Information
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('services.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="vehicle_id" class="form-label">Vehicle <span class="text-danger">*</span></label>
                            <select class="form-select @error('vehicle_id') is-invalid @enderror" 
                                    id="vehicle_id" name="vehicle_id" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" 
                                            data-mileage="{{ $vehicle->current_mileage }}"
                                            {{ old('vehicle_id', $preselectedVehicle) == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->registration_number }} - {{ $vehicle->full_name }} 
                                        ({{ $vehicle->customer->full_name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="service_type" class="form-label">Service Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('service_type') is-invalid @enderror" 
                                    id="service_type" name="service_type" required>
                                <option value="">Select Type</option>
                                @foreach($serviceTypes as $type)
                                    <option value="{{ $type }}" {{ old('service_type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                Regular: Every 5,000 km or 90 days<br>
                                Full: Every 10,000 km or 180 days
                            </div>
                            @error('service_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="service_bay_number" class="form-label">Service Bay Number</label>
                            <input type="number" class="form-control @error('service_bay_number') is-invalid @enderror" 
                                   id="service_bay_number" name="service_bay_number" 
                                   value="{{ old('service_bay_number') }}" min="1">
                            @error('service_bay_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="driver_name" class="form-label">Driver Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('driver_name') is-invalid @enderror" 
                                   id="driver_name" name="driver_name" value="{{ old('driver_name') }}" required>
                            @error('driver_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="driver_phone" class="form-label">Driver Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('driver_phone') is-invalid @enderror" 
                                   id="driver_phone" name="driver_phone" value="{{ old('driver_phone') }}" required>
                            @error('driver_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="driver_email" class="form-label">Driver Email</label>
                            <input type="email" class="form-control @error('driver_email') is-invalid @enderror" 
                                   id="driver_email" name="driver_email" value="{{ old('driver_email') }}">
                            @error('driver_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="current_mileage" class="form-label">Current Mileage (km) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_mileage') is-invalid @enderror" 
                                   id="current_mileage" name="current_mileage" 
                                   value="{{ old('current_mileage') }}" min="0" required>
                            <div class="form-text" id="mileage-help">Enter current odometer reading</div>
                            @error('current_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="service_notes" class="form-label">Service Notes</label>
                            <textarea class="form-control @error('service_notes') is-invalid @enderror" 
                                      id="service_notes" name="service_notes" rows="3">{{ old('service_notes') }}</textarea>
                            @error('service_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Create Service
                        </button>
                        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Service Information
            </div>
            <div class="card-body">
                <h6 class="fw-bold">Regular Service</h6>
                <ul class="list-unstyled small text-muted mb-3">
                    <li>• Every 5,000 km or 90 days</li>
                    <li>• Oil & filter change</li>
                    <li>• Fluid checks</li>
                    <li>• Tire inspection</li>
                </ul>

                <h6 class="fw-bold">Full Service</h6>
                <ul class="list-unstyled small text-muted mb-0">
                    <li>• Every 10,000 km or 180 days</li>
                    <li>• All regular service items</li>
                    <li>• Spark plug replacement</li>
                    <li>• Air filter change</li>
                    <li>• Brake fluid check</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('vehicle_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const mileage = selectedOption.getAttribute('data-mileage');
        if (mileage) {
            document.getElementById('current_mileage').value = mileage;
            document.getElementById('mileage-help').textContent = 'Previous mileage: ' + parseInt(mileage).toLocaleString() + ' km';
        }
    });
</script>
@endpush

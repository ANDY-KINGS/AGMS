@extends('layouts.app')

@section('title', 'Add Repair - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Add Repair/Diagnosis</h2>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Service
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-tools me-2"></i>Service #{{ $service->id }} - {{ $service->vehicle->registration_number }}
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('repairs.store', $service) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="diagnosis" class="form-label">Diagnosis <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('diagnosis') is-invalid @enderror" 
                                  id="diagnosis" name="diagnosis" rows="4" required
                                  placeholder="Describe the problem or diagnosis...">{{ old('diagnosis') }}</textarea>
                        @error('diagnosis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="repair_action" class="form-label">Repair Action <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('repair_action') is-invalid @enderror" 
                                  id="repair_action" name="repair_action" rows="4" required
                                  placeholder="Describe the repair action taken...">{{ old('repair_action') }}</textarea>
                        @error('repair_action')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="labor_cost" class="form-label">Labor Cost (KES) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('labor_cost') is-invalid @enderror" 
                               id="labor_cost" name="labor_cost" value="{{ old('labor_cost', 0) }}" min="0" required>
                        @error('labor_cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="additional_notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control @error('additional_notes') is-invalid @enderror" 
                                  id="additional_notes" name="additional_notes" rows="3"
                                  placeholder="Any additional notes...">{{ old('additional_notes') }}</textarea>
                        @error('additional_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Save Repair
                        </button>
                        <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

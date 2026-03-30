@extends('layouts.app')

@section('title', 'Edit Part - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Edit Part</h2>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Service
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-box-seam me-2"></i>Service #{{ $service->id }} - {{ $service->vehicle->registration_number }}
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('parts.update', [$service, $part]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="part_name" class="form-label">Part Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('part_name') is-invalid @enderror" 
                               id="part_name" name="part_name" value="{{ old('part_name', $part->part_name) }}" required>
                        @error('part_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity', $part->quantity) }}" min="1" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_price" class="form-label">Unit Price (KES) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('unit_price') is-invalid @enderror" 
                                       id="unit_price" name="unit_price" value="{{ old('unit_price', $part->unit_price) }}" min="0" required>
                                @error('unit_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Total Price:</strong> KES <span id="total-display">{{ number_format($part->total_price, 2) }}</span>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Part
                        </button>
                        <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function calculateTotal() {
        const quantity = parseFloat(document.getElementById('quantity').value) || 0;
        const unitPrice = parseFloat(document.getElementById('unit_price').value) || 0;
        const total = quantity * unitPrice;
        document.getElementById('total-display').textContent = total.toFixed(2);
    }

    document.getElementById('quantity').addEventListener('input', calculateTotal);
    document.getElementById('unit_price').addEventListener('input', calculateTotal);
</script>
@endpush

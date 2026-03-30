@extends('layouts.app')

@section('title', 'Edit Payment - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Edit Payment</h2>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Service
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cash-stack me-2"></i>Service #{{ $service->id }} - {{ $service->vehicle->registration_number }}
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Total Cost:</strong> KES {{ number_format($service->total_cost, 2) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Total Paid:</strong> KES {{ number_format($service->total_paid - $payment->amount, 2) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Balance:</strong> <span class="text-danger">KES {{ number_format($service->balance + $payment->amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('payments.update', [$service, $payment]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" 
                                id="payment_method" name="payment_method" required>
                            <option value="">Select Method</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" {{ old('payment_method', $payment->payment_method) == $method ? 'selected' : '' }}>
                                    {{ $method }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="mpesa-code-field" style="display: {{ $payment->payment_method == 'M-Pesa' ? 'block' : 'none' }};">
                        <label for="mpesa_transaction_code" class="form-label">M-Pesa Transaction Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('mpesa_transaction_code') is-invalid @enderror" 
                               id="mpesa_transaction_code" name="mpesa_transaction_code" 
                               value="{{ old('mpesa_transaction_code', $payment->mpesa_transaction_code) }}">
                        @error('mpesa_transaction_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (KES) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                               id="amount" name="amount" value="{{ old('amount', $payment->amount) }}" min="0.01" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes', $payment->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Payment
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
    document.getElementById('payment_method').addEventListener('change', function() {
        const mpesaField = document.getElementById('mpesa-code-field');
        if (this.value === 'M-Pesa') {
            mpesaField.style.display = 'block';
            document.getElementById('mpesa_transaction_code').setAttribute('required', 'required');
        } else {
            mpesaField.style.display = 'none';
            document.getElementById('mpesa_transaction_code').removeAttribute('required');
        }
    });
</script>
@endpush

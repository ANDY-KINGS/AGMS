@extends('layouts.app')

@section('title', 'Service #' . $service->id . ' - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Service #{{ $service->id }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('services.print-report', $service) }}" class="btn btn-outline-dark" target="_blank">
            <i class="bi bi-printer me-1"></i>Print Report
        </a>
        @if($service->canBeClosed())
            <form action="{{ route('services.close', $service) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to close this service?')">
                    <i class="bi bi-check-circle me-1"></i>Close Service
                </button>
            </form>
        @endif
        <a href="{{ route('services.edit', $service) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<!-- Service Header Info -->
<div class="row g-4 mb-4">
    <div class="col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Status</h6>
                <span class="badge status-{{ str_replace(' ', '-', strtolower($service->status)) }} fs-6">
                    {{ $service->status }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card info h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Service Type</h6>
                <span class="badge bg-info fs-6">{{ $service->service_type }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Cost</h6>
                <h4 class="mb-0">KES {{ number_format($service->total_cost, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card {{ $service->balance > 0 ? 'danger' : 'success' }} h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Balance</h6>
                <h4 class="mb-0">KES {{ number_format($service->balance, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column -->
    <div class="col-lg-4">
        <!-- Vehicle & Customer Info -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>Vehicle Information
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Registration</td>
                        <td class="text-end fw-medium">
                            <a href="{{ route('vehicles.show', $service->vehicle) }}">
                                {{ $service->vehicle->registration_number }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Make & Model</td>
                        <td class="text-end fw-medium">{{ $service->vehicle->full_name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Category</td>
                        <td class="text-end">
                            <span class="badge bg-secondary">{{ $service->vehicle->category }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Customer</td>
                        <td class="text-end fw-medium">
                            <a href="{{ route('customers.show', $service->vehicle->customer) }}">
                                {{ $service->vehicle->customer->full_name }}
                            </a>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Driver Info -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>Driver Information
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Name</td>
                        <td class="text-end fw-medium">{{ $service->driver_name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Phone</td>
                        <td class="text-end fw-medium">{{ $service->driver_phone }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td class="text-end fw-medium">{{ $service->driver_email ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Service Details -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar me-2"></i>Service Details
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Service Bay</td>
                        <td class="text-end fw-medium">{{ $service->service_bay_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Current Mileage</td>
                        <td class="text-end fw-medium">{{ number_format($service->current_mileage) }} km</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Next Service Date</td>
                        <td class="text-end fw-medium">{{ $service->next_service_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Next Service Mileage</td>
                        <td class="text-end fw-medium">{{ number_format($service->next_service_mileage) }} km</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Created By</td>
                        <td class="text-end fw-medium">{{ $service->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Created At</td>
                        <td class="text-end fw-medium">{{ $service->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-8">
        <!-- Checklist -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard-check me-2"></i>Service Checklist</span>
                <div>
                    <a href="{{ route('checklists.print', $service) }}" class="btn btn-sm btn-outline-dark me-1" target="_blank">
                        <i class="bi bi-printer"></i>
                    </a>
                    <a href="{{ route('checklists.edit', $service) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i> Update
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($service->checklist)
                    @php
                        $items = $service->checklist->getChecklistItems();
                        $regularItems = array_slice($items, 0, 14, true);
                        $fullItems = array_slice($items, 14, null, true);
                        $checklistTotal = $service->checklist->calculateCheckedCost();
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3 text-primary border-bottom pb-2">Regular Service Items</h6>
                            @foreach($regularItems as $key => $item)
                                <div class="d-flex justify-content-between align-items-center mb-2 px-3 py-2 bg-light rounded-3 border {{ $item['checked'] ? 'border-primary border-opacity-50' : 'border-light' }}">
                                    <span class="fw-medium">{{ $item['label'] }}</span>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item['checked'] && $item['cost'] > 0)
                                            <span class="badge bg-primary rounded-pill px-3 py-2">KES {{ number_format($item['cost'], 2) }}</span>
                                        @endif
                                        @if($item['checked'])
                                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        @else
                                            <i class="bi bi-circle text-muted fs-5"></i>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3 text-info border-bottom pb-2">Full Service Items</h6>
                            @foreach($fullItems as $key => $item)
                                <div class="d-flex justify-content-between align-items-center mb-2 px-3 py-2 bg-light rounded-3 border {{ $item['checked'] ? 'border-info border-opacity-50' : 'border-light' }}">
                                    <span class="fw-medium">{{ $item['label'] }}</span>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item['checked'] && $item['cost'] > 0)
                                            <span class="badge bg-info text-dark rounded-pill px-3 py-2">KES {{ number_format($item['cost'], 2) }}</span>
                                        @endif
                                        @if($item['checked'])
                                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        @else
                                            <i class="bi bi-circle text-muted fs-5"></i>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if($checklistTotal > 0)
                        <div class="d-flex justify-content-between align-items-center mt-4 p-4 bg-primary bg-opacity-10 rounded-4 shadow-sm border-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calculator fs-4 text-primary me-3"></i>
                                <span class="fw-bold fs-5 text-primary">Checklist Services Total</span>
                            </div>
                            <span class="fw-black fs-3 text-primary bg-white px-4 py-2 rounded-3 shadow-sm">KES {{ number_format($checklistTotal, 2) }}</span>
                        </div>
                    @endif
                    @if($service->checklist->additional_notes)
                        <div class="mt-3">
                            <h6>Additional Notes</h6>
                            <p class="mb-0">{{ $service->checklist->additional_notes }}</p>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0">No checklist available.</p>
                @endif
            </div>
        </div>

        <!-- Repairs/Diagnostics -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-tools me-2"></i>Repairs & Diagnostics</span>
                <a href="{{ route('repairs.create', $service) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-plus-lg"></i> Add
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Diagnosis</th>
                            <th>Repair Action</th>
                            <th>Labor Cost</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($service->repairs as $repair)
                        <tr>
                            <td>{{ Str::limit($repair->diagnosis, 50) }}</td>
                            <td>{{ Str::limit($repair->repair_action, 50) }}</td>
                            <td>KES {{ number_format($repair->labor_cost, 2) }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('repairs.edit', [$service, $repair]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('repairs.destroy', [$service, $repair]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger confirm-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">No repairs recorded</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($service->repairs->isNotEmpty())
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="2" class="text-end fw-bold">Total Labor:</td>
                            <td colspan="2" class="fw-bold">KES {{ number_format($service->repairs->sum('labor_cost'), 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Parts -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Parts Replaced</span>
                <a href="{{ route('parts.create', $service) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-plus-lg"></i> Add
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Part Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($service->parts as $part)
                        <tr>
                            <td>{{ $part->part_name }}</td>
                            <td>{{ $part->quantity }}</td>
                            <td>KES {{ number_format($part->unit_price, 2) }}</td>
                            <td>KES {{ number_format($part->total_price, 2) }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('parts.edit', [$service, $part]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('parts.destroy', [$service, $part]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger confirm-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No parts recorded</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($service->parts->isNotEmpty())
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="3" class="text-end fw-bold">Total Parts:</td>
                            <td colspan="2" class="fw-bold">KES {{ number_format($service->parts->sum('total_price'), 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Payments -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-stack me-2"></i>Payments</span>
                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#addPaymentModal" {{ $service->balance <= 0 ? 'disabled' : '' }}>
                    <i class="bi bi-plus-lg"></i> Add Payment
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Recorded By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($service->payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $payment->payment_method == 'Cash' ? 'success' : 'info' }}">
                                    {{ $payment->payment_method }}
                                </span>
                                @if($payment->mpesa_transaction_code)
                                    <br><small class="text-muted">{{ $payment->mpesa_transaction_code }}</small>
                                @endif
                            </td>
                            <td>KES {{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->user->name }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('payments.edit', [$service, $payment]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('payments.destroy', [$service, $payment]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger confirm-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No payments recorded</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="2" class="text-end fw-bold">Total Paid:</td>
                            <td colspan="3" class="fw-bold">KES {{ number_format($service->total_paid, 2) }}</td>
                        </tr>
                        @if($service->balance > 0)
                        <tr class="table-danger">
                            <td colspan="2" class="text-end fw-bold">Balance:</td>
                            <td colspan="3" class="fw-bold">KES {{ number_format($service->balance, 2) }}</td>
                        </tr>
                        @endif
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('payments.store', $service) }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addPaymentModalLabel">Add Payment for Service #{{ $service->id }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="alert alert-info mb-3">
                <strong>Balance:</strong> <span class="text-danger">KES {{ number_format($service->balance, 2) }}</span>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                <select class="form-select @error('payment_method') is-invalid @enderror" 
                        id="payment_method" name="payment_method" required>
                    <option value="M-Pesa" {{ old('payment_method') == 'M-Pesa' || !old('payment_method') ? 'selected' : '' }}>M-Pesa (STK Push)</option>
                    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                </select>
                @error('payment_method')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3" id="mpesa-code-field">
                <label for="mpesa_phone_number" class="form-label">M-Pesa Phone Number <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('mpesa_phone_number') is-invalid @enderror" 
                       id="mpesa_phone_number" name="mpesa_phone_number" 
                       value="{{ old('mpesa_phone_number', $service->vehicle->customer->phone ?? '') }}"
                       placeholder="e.g., 254712345678 or 0712345678">
                <div class="form-text">Enter the number that will receive the STK push prompt.</div>
                @error('mpesa_phone_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount (KES) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                       id="amount" name="amount" value="{{ old('amount', $service->balance) }}" 
                       min="0.01" max="{{ $service->balance }}" required>
                <div class="form-text">Maximum allowed: KES {{ number_format($service->balance, 2) }}</div>
                @error('amount')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                          id="notes" name="notes" rows="2"
                          placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-send-fill me-1"></i>Send STK Push Request
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentMethodSelect = document.getElementById('payment_method');
        const mpesaField = document.getElementById('mpesa-code-field');
        const phoneInput = document.getElementById('mpesa_phone_number');
        const submitBtn = document.querySelector('#addPaymentModal button[type="submit"]');

        if (paymentMethodSelect) {
            paymentMethodSelect.addEventListener('change', function() {
                if (this.value === 'M-Pesa') {
                    mpesaField.style.display = 'block';
                    phoneInput.setAttribute('required', 'required');
                    submitBtn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Send STK Push Request';
                    submitBtn.classList.replace('btn-success', 'btn-primary');
                } else {
                    mpesaField.style.display = 'none';
                    phoneInput.removeAttribute('required');
                    submitBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Record Cash Payment';
                    submitBtn.classList.replace('btn-primary', 'btn-success');
                }
            });
            
            // Trigger on load
            paymentMethodSelect.dispatchEvent(new Event('change'));
        }
        
        // Show modal automatically if there are validation errors
        @if($errors->has('amount') || $errors->has('payment_method') || $errors->has('mpesa_phone_number') || $errors->has('notes'))
            var addPaymentModal = new bootstrap.Modal(document.getElementById('addPaymentModal'));
            addPaymentModal.show();
        @endif
    });
</script>
@endpush

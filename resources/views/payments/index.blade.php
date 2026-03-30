@extends('layouts.app')

@section('title', 'Payments for Service #{{ $service->id }} - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Payments</h2>
        <small class="text-muted">Service #{{ $service->id }} — {{ $service->vehicle->registration_number ?? '' }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Service
        </a>
        <a href="{{ route('payments.create', $service) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add Payment
        </a>
    </div>
</div>

{{-- Summary Card --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Total Cost</div>
                <div class="fs-4 fw-bold">KSh {{ number_format($service->total_cost, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="text-muted small">Total Paid</div>
                <div class="fs-4 fw-bold text-success">KSh {{ number_format($service->total_paid, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card {{ $service->balance > 0 ? 'danger' : 'success' }}">
            <div class="card-body">
                <div class="text-muted small">Balance</div>
                <div class="fs-4 fw-bold {{ $service->balance > 0 ? 'text-danger' : 'text-success' }}">
                    KSh {{ number_format($service->balance, 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-receipt me-2"></i>Payment History</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th>M-Pesa Code</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Recorded By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($service->payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <span class="badge {{ $payment->payment_method === 'Cash' ? 'bg-success' : 'bg-info text-dark' }}">
                            {{ $payment->payment_method }}
                        </span>
                    </td>
                    <td>{{ $payment->mpesa_transaction_code ?? '—' }}</td>
                    <td class="fw-bold">KSh {{ number_format($payment->amount, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status === 'Paid' ? 'payment-paid' : ($payment->status === 'Partial' ? 'payment-partial' : 'payment-unpaid') }}">
                            {{ $payment->status }}
                        </span>
                    </td>
                    <td>{{ $payment->user->name ?? '—' }}</td>
                    <td>
                        <a href="{{ route('payments.edit', [$service, $payment]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('payments.destroy', [$service, $payment]) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger confirm-delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No payments recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

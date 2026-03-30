@extends('layouts.app')

@section('title', 'All Payments - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-cash-stack me-2"></i>All Payments</h2>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('payments.all') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select">
                    <option value="">All Methods</option>
                    @foreach($paymentMethods as $method)
                        <option value="{{ $method }}" {{ request('payment_method') == $method ? 'selected' : '' }}>{{ $method }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('payments.all') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2"></i>Payment Records</span>
        <span class="badge bg-primary">{{ $payments->total() }} total</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Service / Vehicle</th>
                    <th>Customer</th>
                    <th>Method</th>
                    <th>M-Pesa Code</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Recorded By</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('services.show', $payment->service) }}">
                            Service #{{ $payment->service_id }}
                        </a>
                        @if($payment->service->vehicle)
                            <br><small class="text-muted">{{ $payment->service->vehicle->registration_number }}</small>
                        @endif
                    </td>
                    <td>
                        @if($payment->service->vehicle && $payment->service->vehicle->customer)
                            {{ $payment->service->vehicle->customer->full_name }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $payment->payment_method === 'Cash' ? 'bg-success' : 'bg-info text-dark' }}">
                            {{ $payment->payment_method }}
                        </span>
                    </td>
                    <td>{{ $payment->mpesa_transaction_code ?? '—' }}</td>
                    <td class="fw-bold">KSh {{ number_format($payment->amount, 2) }}</td>
                    <td>
                        <span class="badge
                            {{ $payment->status === 'Paid' ? 'payment-paid' : ($payment->status === 'Partial' ? 'payment-partial' : 'payment-unpaid') }}">
                            {{ $payment->status }}
                        </span>
                    </td>
                    <td>{{ $payment->user->name ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">No payments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div class="card-footer d-flex justify-content-center">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection

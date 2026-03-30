@extends('layouts.app')

@section('title', 'Payment #{{ $payment->id }} - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Payment Details</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Service
        </a>
        <a href="{{ route('payments.edit', [$service, $payment]) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Payment Information</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted w-40">Payment ID</th>
                        <td>#{{ $payment->id }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Date</th>
                        <td>{{ $payment->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Method</th>
                        <td>
                            <span class="badge {{ $payment->payment_method === 'Cash' ? 'bg-success' : 'bg-info text-dark' }}">
                                {{ $payment->payment_method }}
                            </span>
                        </td>
                    </tr>
                    @if($payment->mpesa_transaction_code)
                    <tr>
                        <th class="text-muted">M-Pesa Code</th>
                        <td><code>{{ $payment->mpesa_transaction_code }}</code></td>
                    </tr>
                    @endif
                    <tr>
                        <th class="text-muted">Amount</th>
                        <td><strong class="text-success fs-5">KSh {{ number_format($payment->amount, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>
                            <span class="badge {{ $payment->status === 'Paid' ? 'payment-paid' : ($payment->status === 'Partial' ? 'payment-partial' : 'payment-unpaid') }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                    </tr>
                    @if($payment->notes)
                    <tr>
                        <th class="text-muted">Notes</th>
                        <td>{{ $payment->notes }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th class="text-muted">Recorded By</th>
                        <td>{{ $payment->user->name ?? '—' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-wrench me-2"></i>Service Information</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-muted w-40">Service</th>
                        <td><a href="{{ route('services.show', $service) }}">Service #{{ $service->id }}</a></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Vehicle</th>
                        <td>{{ $service->vehicle->registration_number ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Customer</th>
                        <td>{{ $service->vehicle->customer->full_name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Cost</th>
                        <td>KSh {{ number_format($service->total_cost, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Paid</th>
                        <td>KSh {{ number_format($service->total_paid, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Balance</th>
                        <td class="{{ $service->balance > 0 ? 'text-danger' : 'text-success' }} fw-bold">
                            KSh {{ number_format($service->balance, 2) }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

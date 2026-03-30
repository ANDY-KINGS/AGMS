@extends('layouts.app')

@section('title', 'Revenue Report - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Revenue Report</h2>
        @if(request('from_date') && request('to_date'))
            <small class="text-muted">{{ \Carbon\Carbon::parse(request('from_date'))->format('d M Y') }} — {{ \Carbon\Carbon::parse(request('to_date'))->format('d M Y') }}</small>
        @endif
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <button onclick="window.print()" class="btn btn-outline-primary no-print"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card success text-center p-3"><div class="text-muted small">Total Revenue</div><div class="fs-4 fw-bold">KSh {{ number_format($stats['total_revenue'], 2) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card text-center p-3"><div class="text-muted small">Cash</div><div class="fs-4 fw-bold">KSh {{ number_format($stats['cash_payments'], 2) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card info text-center p-3"><div class="text-muted small">M-Pesa</div><div class="fs-4 fw-bold">KSh {{ number_format($stats['mpesa_payments'], 2) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card warning text-center p-3"><div class="text-muted small">Transactions</div><div class="fs-4 fw-bold">{{ $stats['total_transactions'] }}</div></div></div>
</div>

{{-- Daily Breakdown --}}
@if($dailyRevenue->count())
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-calendar3 me-2"></i>Daily Breakdown</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr><th>Date</th><th>Transactions</th><th>Cash</th><th>M-Pesa</th><th>Total</th></tr>
            </thead>
            <tbody>
                @foreach($dailyRevenue as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}</td>
                    <td>{{ $day['count'] }}</td>
                    <td>KSh {{ number_format($day['cash'], 2) }}</td>
                    <td>KSh {{ number_format($day['mpesa'], 2) }}</td>
                    <td class="fw-bold">KSh {{ number_format($day['total'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><i class="bi bi-list-ul me-2"></i>Payment Transactions ({{ $payments->count() }})</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr><th>Date</th><th>Service</th><th>Customer</th><th>Method</th><th>M-Pesa Code</th><th>Amount</th><th>By</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                    <td><a href="{{ route('services.show', $payment->service) }}">#{{ $payment->service_id }}</a></td>
                    <td>{{ $payment->service->vehicle->customer->full_name ?? '—' }}</td>
                    <td><span class="badge {{ $payment->payment_method === 'Cash' ? 'bg-success' : 'bg-info text-dark' }}">{{ $payment->payment_method }}</span></td>
                    <td><code>{{ $payment->mpesa_transaction_code ?? '—' }}</code></td>
                    <td class="fw-bold">KSh {{ number_format($payment->amount, 2) }}</td>
                    <td>{{ $payment->user->name ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No payments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

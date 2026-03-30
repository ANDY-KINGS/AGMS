@extends('layouts.app')

@section('title', 'Services Report - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Services Report</h2>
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
    <div class="col-md-2"><div class="card stat-card text-center p-3"><div class="text-muted small">Total</div><div class="fs-4 fw-bold">{{ $stats['total_services'] }}</div></div></div>
    <div class="col-md-2"><div class="card stat-card info text-center p-3"><div class="text-muted small">Regular</div><div class="fs-4 fw-bold">{{ $stats['regular_services'] }}</div></div></div>
    <div class="col-md-2"><div class="card stat-card warning text-center p-3"><div class="text-muted small">Full</div><div class="fs-4 fw-bold">{{ $stats['full_services'] }}</div></div></div>
    <div class="col-md-2"><div class="card stat-card success text-center p-3"><div class="text-muted small">Revenue</div><div class="fs-5 fw-bold">KSh {{ number_format($stats['total_revenue'], 0) }}</div></div></div>
    <div class="col-md-2"><div class="card stat-card text-center p-3"><div class="text-muted small">Paid</div><div class="fs-5 fw-bold">KSh {{ number_format($stats['total_paid'], 0) }}</div></div></div>
    <div class="col-md-2"><div class="card stat-card danger text-center p-3"><div class="text-muted small">Balance</div><div class="fs-5 fw-bold">KSh {{ number_format($stats['total_balance'], 0) }}</div></div></div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-table me-2"></i>Services ({{ $services->count() }})</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Date</th><th>Vehicle</th><th>Customer</th><th>Type</th>
                    <th>Status</th><th>Cost</th><th>Paid</th><th>Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->created_at->format('d M Y') }}</td>
                    <td>{{ $service->vehicle->registration_number ?? '—' }}</td>
                    <td>{{ $service->vehicle->customer->full_name ?? '—' }}</td>
                    <td><span class="badge bg-secondary">{{ $service->service_type }}</span></td>
                    <td><span class="badge status-{{ strtolower(str_replace(' ', '-', $service->status)) }}">{{ $service->status }}</span></td>
                    <td>KSh {{ number_format($service->total_cost, 2) }}</td>
                    <td>KSh {{ number_format($service->total_paid, 2) }}</td>
                    <td class="{{ $service->balance > 0 ? 'text-danger' : 'text-success' }}">KSh {{ number_format($service->balance, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No services found for the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

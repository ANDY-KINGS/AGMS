<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Report - Service #{{ $service->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        .header { border-bottom: 2px solid #333; margin-bottom: 20px; padding-bottom: 10px; }
        .section-title { background: #f0f0f0; padding: 6px 12px; font-weight: bold; margin: 16px 0 8px 0; border-left: 4px solid #333; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">

<div class="no-print mb-3">
    <button onclick="window.print()" class="btn btn-primary btn-sm me-2">Print</button>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary btn-sm">Back to Service</a>
</div>

<div class="header">
    <div class="row">
        <div class="col-6">
            <h4 class="mb-1">AUTO GARAGE MANAGEMENT SYSTEM</h4>
            <h5 class="mb-0">Service Report</h5>
        </div>
        <div class="col-6 text-end">
            <strong>Service #{{ $service->id }}</strong><br>
            Date: {{ $service->created_at->format('d M Y') }}<br>
            Status: <strong>{{ $service->status }}</strong>
        </div>
    </div>
</div>

{{-- Vehicle & Customer Info --}}
<div class="row mb-3">
    <div class="col-6">
        <div class="section-title">Vehicle Information</div>
        <table class="table table-borderless table-sm mb-0">
            <tr><td class="text-muted" width="40%">Reg. No.</td><td><strong>{{ $service->vehicle->registration_number ?? '—' }}</strong></td></tr>
            <tr><td class="text-muted">Make/Model</td><td>{{ $service->vehicle->make ?? '' }} {{ $service->vehicle->model ?? '' }}</td></tr>
            <tr><td class="text-muted">Year</td><td>{{ $service->vehicle->year ?? '—' }}</td></tr>
            <tr><td class="text-muted">Color</td><td>{{ $service->vehicle->color ?? '—' }}</td></tr>
            <tr><td class="text-muted">Mileage</td><td>{{ number_format($service->current_mileage) }} km</td></tr>
            <tr><td class="text-muted">Next Service</td><td>{{ $service->next_service_date ? $service->next_service_date->format('d M Y') : '—' }} / {{ number_format($service->next_service_mileage) }} km</td></tr>
        </table>
    </div>
    <div class="col-6">
        <div class="section-title">Customer & Service Info</div>
        <table class="table table-borderless table-sm mb-0">
            <tr><td class="text-muted" width="40%">Customer</td><td>{{ $service->vehicle->customer->full_name ?? '—' }}</td></tr>
            <tr><td class="text-muted">Phone</td><td>{{ $service->vehicle->customer->phone ?? '—' }}</td></tr>
            <tr><td class="text-muted">Driver</td><td>{{ $service->driver_name ?? '—' }}</td></tr>
            <tr><td class="text-muted">Service Type</td><td>{{ $service->service_type }}</td></tr>
            <tr><td class="text-muted">Bay</td><td>{{ $service->service_bay_number ?? 'N/A' }}</td></tr>
            <tr><td class="text-muted">Handled By</td><td>{{ $service->user->name ?? '—' }}</td></tr>
        </table>
    </div>
</div>

{{-- Repairs --}}
@if($service->repairs->count())
<div class="section-title">Repairs / Diagnostics</div>
<table class="table table-sm table-bordered mb-3">
    <thead class="table-light">
        <tr><th>#</th><th>Description</th><th>Diagnosis</th><th>Action Taken</th><th>Labor Cost</th></tr>
    </thead>
    <tbody>
        @foreach($service->repairs as $i => $repair)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $repair->description }}</td>
            <td>{{ $repair->diagnosis ?? '—' }}</td>
            <td>{{ $repair->action_taken ?? '—' }}</td>
            <td>KSh {{ number_format($repair->labor_cost, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- Parts --}}
@if($service->parts->count())
<div class="section-title">Parts Used</div>
<table class="table table-sm table-bordered mb-3">
    <thead class="table-light">
        <tr><th>#</th><th>Part Name</th><th>Part No.</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr>
    </thead>
    <tbody>
        @foreach($service->parts as $i => $part)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $part->part_name }}</td>
            <td>{{ $part->part_number ?? '—' }}</td>
            <td>{{ $part->quantity }}</td>
            <td>KSh {{ number_format($part->unit_price, 2) }}</td>
            <td>KSh {{ number_format($part->total_price, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- Payments --}}
@if($service->payments->count())
<div class="section-title">Payments</div>
<table class="table table-sm table-bordered mb-3">
    <thead class="table-light">
        <tr><th>Date</th><th>Method</th><th>M-Pesa Code</th><th>Amount</th></tr>
    </thead>
    <tbody>
        @foreach($service->payments as $payment)
        <tr>
            <td>{{ $payment->created_at->format('d M Y') }}</td>
            <td>{{ $payment->payment_method }}</td>
            <td>{{ $payment->mpesa_transaction_code ?? '—' }}</td>
            <td>KSh {{ number_format($payment->amount, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- Cost Summary --}}
<div class="section-title">Cost Summary</div>
<table class="table table-sm table-bordered w-50 ms-auto">
    <tr><td>Parts Cost</td><td class="text-end">KSh {{ number_format($service->parts->sum('total_price'), 2) }}</td></tr>
    <tr><td>Labor Cost</td><td class="text-end">KSh {{ number_format($service->repairs->sum('labor_cost'), 2) }}</td></tr>
    <tr class="table-light fw-bold"><td>Total Cost</td><td class="text-end">KSh {{ number_format($service->total_cost, 2) }}</td></tr>
    <tr><td>Total Paid</td><td class="text-end text-success">KSh {{ number_format($service->total_paid, 2) }}</td></tr>
    <tr class="fw-bold {{ $service->balance > 0 ? 'table-danger' : 'table-success' }}">
        <td>Balance</td>
        <td class="text-end">KSh {{ number_format($service->balance, 2) }}</td>
    </tr>
</table>

@if($service->service_notes)
<div class="section-title">Service Notes</div>
<p>{{ $service->service_notes }}</p>
@endif

@if($service->closed_at)
<p class="text-muted mt-3 text-end"><small>Service Closed: {{ $service->closed_at->format('d M Y H:i') }}</small></p>
@endif

</body>
</html>

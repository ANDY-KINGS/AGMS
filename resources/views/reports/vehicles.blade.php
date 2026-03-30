@extends('layouts.app')

@section('title', 'Vehicles Report - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Vehicles Report</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <button onclick="window.print()" class="btn btn-outline-primary no-print"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card text-center p-3"><div class="text-muted small">Total Vehicles</div><div class="fs-4 fw-bold">{{ $stats['total_vehicles'] }}</div></div></div>
    <div class="col-md-4"><div class="card stat-card info text-center p-3"><div class="text-muted small">Total Services</div><div class="fs-4 fw-bold">{{ $stats['total_services'] }}</div></div></div>
    <div class="col-md-4"><div class="card stat-card success text-center p-3"><div class="text-muted small">Total Revenue</div><div class="fs-4 fw-bold">KSh {{ number_format($stats['total_revenue'], 0) }}</div></div></div>
</div>

@if($byCategory->count())
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-bar-chart me-2"></i>By Category</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Category</th><th>Vehicles</th><th>Services</th></tr></thead>
            <tbody>
                @foreach($byCategory as $cat => $data)
                <tr>
                    <td>{{ $cat }}</td>
                    <td>{{ $data['count'] }}</td>
                    <td>{{ $data['services'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><i class="bi bi-car-front me-2"></i>Vehicle List ({{ $vehicles->count() }})</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr><th>Reg. No.</th><th>Make / Model</th><th>Category</th><th>Customer</th><th>Services</th><th>Total Revenue</th></tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                <tr>
                    <td><a href="{{ route('vehicles.show', $vehicle) }}">{{ $vehicle->registration_number }}</a></td>
                    <td>{{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->year }})</td>
                    <td>{{ $vehicle->category }}</td>
                    <td>{{ $vehicle->customer->full_name ?? '—' }}</td>
                    <td>{{ $vehicle->services->count() }}</td>
                    <td>KSh {{ number_format($vehicle->services->sum('total_cost'), 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No vehicles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

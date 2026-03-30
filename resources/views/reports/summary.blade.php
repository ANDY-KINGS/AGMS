@extends('layouts.app')

@section('title', 'Summary Report - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Summary Report</h2>
        <small class="text-muted">{{ $fromDate->format('d M Y') }} — {{ $toDate->format('d M Y') }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <button onclick="window.print()" class="btn btn-outline-primary no-print"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<div class="row g-4">
    {{-- Services Summary --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-wrench me-2"></i>Services Summary</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td>Total Services</td><td class="fw-bold text-end">{{ $servicesSummary['total'] }}</td></tr>
                    <tr><td>Open</td><td class="text-end"><span class="badge status-open">{{ $servicesSummary['open'] }}</span></td></tr>
                    <tr><td>In Progress</td><td class="text-end"><span class="badge status-in-progress">{{ $servicesSummary['in_progress'] }}</span></td></tr>
                    <tr><td>Completed</td><td class="text-end"><span class="badge status-completed">{{ $servicesSummary['completed'] }}</span></td></tr>
                    <tr><td>Closed</td><td class="text-end"><span class="badge status-closed">{{ $servicesSummary['closed'] }}</span></td></tr>
                    <tr class="table-light"><td>Regular Services</td><td class="text-end">{{ $servicesSummary['regular'] }}</td></tr>
                    <tr class="table-light"><td>Full Services</td><td class="text-end">{{ $servicesSummary['full'] }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Revenue Summary --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-cash-stack me-2"></i>Revenue Summary</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td>Total Revenue</td><td class="fw-bold text-end text-success">KSh {{ number_format($revenueSummary['total'], 2) }}</td></tr>
                    <tr><td>Cash Payments</td><td class="text-end">KSh {{ number_format($revenueSummary['cash'], 2) }}</td></tr>
                    <tr><td>M-Pesa Payments</td><td class="text-end">KSh {{ number_format($revenueSummary['mpesa'], 2) }}</td></tr>
                    <tr><td>Transactions</td><td class="text-end">{{ $revenueSummary['transactions'] }}</td></tr>
                    <tr class="table-light"><td>Total Cost (Services)</td><td class="text-end">KSh {{ number_format($serviceCosts['total_cost'], 2) }}</td></tr>
                    <tr class="table-light"><td>Total Paid</td><td class="text-end">KSh {{ number_format($serviceCosts['total_paid'], 2) }}</td></tr>
                    <tr class="table-light"><td>Outstanding Balance</td><td class="fw-bold text-end text-danger">KSh {{ number_format($serviceCosts['outstanding'], 2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Customers --}}
    @if($topCustomers->count())
    <div class="col-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-trophy me-2"></i>Top Customers</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Rank</th><th>Customer</th><th>Phone</th><th>Services</th><th>Total Spent</th></tr></thead>
                    <tbody>
                        @foreach($topCustomers as $i => $data)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $data['customer']->full_name ?? 'Unknown' }}</td>
                            <td>{{ $data['customer']->phone ?? '—' }}</td>
                            <td>{{ $data['services_count'] }}</td>
                            <td class="fw-bold">KSh {{ number_format($data['total_spent'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

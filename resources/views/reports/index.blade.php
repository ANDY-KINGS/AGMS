@extends('layouts.app')

@section('title', 'Reports - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Reports</h2>
</div>

<div class="row g-4">
    <!-- Services Report -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-wrench me-2"></i>Services Report
            </div>
            <div class="card-body">
                <p class="text-muted">Generate reports for services by date range, type, vehicle category, and status.</p>
                <form action="{{ route('reports.services') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Type</label>
                        <select name="service_type" class="form-select">
                            <option value="">All Types</option>
                            @foreach($serviceTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vehicle Category</label>
                        <select name="vehicle_category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($vehicleCategories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-file-earmark-text me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Revenue Report -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-cash-stack me-2"></i>Revenue Report
            </div>
            <div class="card-body">
                <p class="text-muted">Generate revenue reports by date range and payment method.</p>
                <form action="{{ route('reports.revenue') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">All Methods</option>
                            <option value="Cash">Cash</option>
                            <option value="M-Pesa">M-Pesa</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-file-earmark-text me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Summary Report -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-graph-up me-2"></i>Summary Report
            </div>
            <div class="card-body">
                <p class="text-muted">Generate a comprehensive summary of services, revenue, and key metrics.</p>
                <form action="{{ route('reports.summary') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-file-earmark-text me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

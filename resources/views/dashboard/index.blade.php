@extends('layouts.app')

@section('title', 'Dashboard - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Dashboard</h2>
    <div class="text-muted">{{ now()->format('l, F j, Y') }}</div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Customers</h6>
                    <h3 class="mb-0">{{ number_format($stats['total_customers']) }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card success h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-car-front"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Vehicles</h6>
                    <h3 class="mb-0">{{ number_format($stats['total_vehicles']) }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card info h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-wrench"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Services Today</h6>
                    <h3 class="mb-0">{{ number_format($stats['services_today']) }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card warning h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Pending Services</h6>
                    <h3 class="mb-0">{{ number_format($stats['pending_services']) }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue and Overdue Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-stack me-2"></i>Revenue Summary</span>
                <a href="{{ route('reports.revenue') }}" class="btn btn-sm btn-outline-primary">View Details</a>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-sm-6 col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted mb-2">Today</h6>
                            <h4 class="text-primary">KES {{ number_format($revenue['today'], 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted mb-2">This Week</h6>
                            <h4 class="text-success">KES {{ number_format($revenue['this_week'], 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted mb-2">This Month</h6>
                            <h4 class="text-info">KES {{ number_format($revenue['this_month'], 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-center">
                            <h6 class="text-muted mb-2">Total Revenue</h6>
                            <h4 class="text-dark">KES {{ number_format($revenue['total'], 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card danger h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Overdue Services</h6>
                    <h3 class="mb-0">{{ number_format($stats['overdue_services']) }}</h3>
                    <a href="{{ route('services.index', ['status' => 'Open']) }}" class="small text-danger">View overdue →</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity and Upcoming Services -->
<div class="row g-4">
    <!-- Recent Services -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity me-2"></i>Recent Services</span>
                <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vehicle</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentServices as $service)
                        <tr>
                            <td>#{{ $service->id }}</td>
                            <td>{{ $service->vehicle->registration_number }}</td>
                            <td>{{ $service->vehicle->customer->full_name }}</td>
                            <td>
                                <span class="badge bg-{{ $service->service_type == 'Full' ? 'info' : 'secondary' }}">
                                    {{ $service->service_type }}
                                </span>
                            </td>
                            <td>
                                <span class="badge status-{{ str_replace(' ', '-', strtolower($service->status)) }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td>KES {{ number_format($service->total_cost, 2) }}</td>
                            <td>{{ $service->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No recent services</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Upcoming Services -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar-event me-2"></i>Upcoming Services (Next 7 Days)
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($upcomingServices as $service)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $service->vehicle->registration_number }}</h6>
                                <p class="mb-0 text-muted small">{{ $service->vehicle->customer->full_name }}</p>
                            </div>
                            <span class="badge bg-info">{{ $service->next_service_date->format('M d') }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted py-4">
                        No upcoming services in the next 7 days
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="card mt-4">
            <div class="card-header">
                <i class="bi bi-cash me-2"></i>Recent Payments
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentPayments as $payment)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">KES {{ number_format($payment->amount, 2) }}</h6>
                                <p class="mb-0 text-muted small">
                                    {{ $payment->service->vehicle->registration_number }} 
                                    • {{ $payment->payment_method }}
                                </p>
                            </div>
                            <small class="text-muted">{{ $payment->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted py-4">
                        No recent payments
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

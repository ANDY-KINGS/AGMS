<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Service;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Statistics
        $stats = [
            'total_customers' => Customer::count(),
            'total_vehicles' => Vehicle::count(),
            'services_today' => Service::today()->count(),
            'pending_services' => Service::pending()->count(),
            'overdue_services' => Service::overdue()->count(),
            'completed_services' => Service::byStatus(Service::STATUS_COMPLETED)->count(),
        ];

        // Revenue summary
        $revenue = [
            'today' => Payment::whereDate('created_at', Carbon::today())->sum('amount'),
            'this_week' => Payment::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('amount'),
            'this_month' => Payment::whereMonth('created_at', Carbon::now()->month)->sum('amount'),
            'total' => Payment::sum('amount'),
        ];

        // Recent activity
        $recentServices = Service::with(['vehicle.customer', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Services by status for chart
        $servicesByStatus = Service::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Recent payments
        $recentPayments = Payment::with(['service.vehicle', 'user'])
            ->latest()
            ->take(5)
            ->get();

        // Upcoming services (next 7 days)
        $upcomingServices = Service::with('vehicle.customer')
            ->whereBetween('next_service_date', [Carbon::today(), Carbon::today()->addDays(7)])
            ->where('status', '!=', Service::STATUS_CLOSED)
            ->orderBy('next_service_date')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'revenue',
            'recentServices',
            'servicesByStatus',
            'recentPayments',
            'upcomingServices'
        ));
    }
}

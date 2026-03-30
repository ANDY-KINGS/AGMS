<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Payment;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display the reports index.
     */
    public function index()
    {
        $serviceTypes = [Service::TYPE_REGULAR, Service::TYPE_FULL];
        $vehicleCategories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];
        $statuses = [Service::STATUS_OPEN, Service::STATUS_IN_PROGRESS, Service::STATUS_COMPLETED, Service::STATUS_CLOSED];

        return view('reports.index', compact('serviceTypes', 'vehicleCategories', 'statuses'));
    }

    /**
     * Generate services report.
     */
    public function services(Request $request)
    {
        $query = Service::with(['vehicle.customer', 'user']);

        // Apply filters
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->byDateRange($request->from_date, $request->to_date);
        }

        if ($request->filled('service_type')) {
            $query->byType($request->service_type);
        }

        if ($request->filled('vehicle_category')) {
            $query->byVehicleCategory($request->vehicle_category);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $services = $query->latest()->get();

        // Calculate statistics
        $stats = [
            'total_services' => $services->count(),
            'total_revenue' => $services->sum('total_cost'),
            'total_paid' => $services->sum('total_paid'),
            'total_balance' => $services->sum('balance'),
            'regular_services' => $services->where('service_type', Service::TYPE_REGULAR)->count(),
            'full_services' => $services->where('service_type', Service::TYPE_FULL)->count(),
        ];

        return view('reports.services', compact('services', 'stats', 'request'));
    }

    /**
     * Generate revenue report.
     */
    public function revenue(Request $request)
    {
        $query = Payment::with(['service.vehicle.customer', 'user']);

        // Apply filters
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('payment_method')) {
            $query->byMethod($request->payment_method);
        }

        $payments = $query->latest()->get();

        // Calculate statistics
        $stats = [
            'total_revenue' => $payments->sum('amount'),
            'cash_payments' => $payments->where('payment_method', Payment::METHOD_CASH)->sum('amount'),
            'mpesa_payments' => $payments->where('payment_method', Payment::METHOD_MPESA)->sum('amount'),
            'total_transactions' => $payments->count(),
        ];

        // Daily breakdown
        $dailyRevenue = $payments->groupBy(function ($payment) {
            return $payment->created_at->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->created_at->format('Y-m-d'),
                'total' => $group->sum('amount'),
                'cash' => $group->where('payment_method', Payment::METHOD_CASH)->sum('amount'),
                'mpesa' => $group->where('payment_method', Payment::METHOD_MPESA)->sum('amount'),
                'count' => $group->count(),
            ];
        });

        return view('reports.revenue', compact('payments', 'stats', 'dailyRevenue', 'request'));
    }

    /**
     * Generate vehicle report.
     */
    public function vehicles(Request $request)
    {
        $query = Vehicle::with(['customer', 'services']);

        // Apply filters
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('make')) {
            $query->where('make', 'like', "%{$request->make}%");
        }

        $vehicles = $query->latest()->get();

        // Calculate statistics
        $stats = [
            'total_vehicles' => $vehicles->count(),
            'total_services' => $vehicles->sum(function ($vehicle) {
                return $vehicle->services->count();
            }),
            'total_revenue' => $vehicles->sum(function ($vehicle) {
                return $vehicle->services->sum('total_cost');
            }),
        ];

        // By category
        $byCategory = $vehicles->groupBy('category')->map(function ($group) {
            return [
                'count' => $group->count(),
                'services' => $group->sum(function ($vehicle) {
                    return $vehicle->services->count();
                }),
            ];
        });

        return view('reports.vehicles', compact('vehicles', 'stats', 'byCategory', 'request'));
    }

    /**
     * Generate summary report.
     */
    public function summary(Request $request)
    {
        $fromDate = $request->filled('from_date') ? Carbon::parse($request->from_date) : Carbon::now()->startOfMonth();
        $toDate = $request->filled('to_date') ? Carbon::parse($request->to_date) : Carbon::now()->endOfMonth();

        // Services summary
        $servicesSummary = [
            'total' => Service::byDateRange($fromDate, $toDate)->count(),
            'open' => Service::byDateRange($fromDate, $toDate)->byStatus(Service::STATUS_OPEN)->count(),
            'in_progress' => Service::byDateRange($fromDate, $toDate)->byStatus(Service::STATUS_IN_PROGRESS)->count(),
            'completed' => Service::byDateRange($fromDate, $toDate)->byStatus(Service::STATUS_COMPLETED)->count(),
            'closed' => Service::byDateRange($fromDate, $toDate)->byStatus(Service::STATUS_CLOSED)->count(),
            'regular' => Service::byDateRange($fromDate, $toDate)->byType(Service::TYPE_REGULAR)->count(),
            'full' => Service::byDateRange($fromDate, $toDate)->byType(Service::TYPE_FULL)->count(),
        ];

        // Revenue summary
        $revenueSummary = [
            'total' => Payment::whereBetween('created_at', [$fromDate, $toDate])->sum('amount'),
            'cash' => Payment::whereBetween('created_at', [$fromDate, $toDate])->byMethod(Payment::METHOD_CASH)->sum('amount'),
            'mpesa' => Payment::whereBetween('created_at', [$fromDate, $toDate])->byMethod(Payment::METHOD_MPESA)->sum('amount'),
            'transactions' => Payment::whereBetween('created_at', [$fromDate, $toDate])->count(),
        ];

        // Service costs
        $serviceCosts = [
            'total_cost' => Service::byDateRange($fromDate, $toDate)->sum('total_cost'),
            'total_paid' => Service::byDateRange($fromDate, $toDate)->sum('total_paid'),
            'outstanding' => Service::byDateRange($fromDate, $toDate)->get()->sum('balance'),
        ];

        // Top customers
        $topCustomers = Service::byDateRange($fromDate, $toDate)
            ->with('vehicle.customer')
            ->get()
            ->groupBy('vehicle.customer_id')
            ->map(function ($group) {
                return [
                    'customer' => $group->first()->vehicle->customer,
                    'services_count' => $group->count(),
                    'total_spent' => $group->sum('total_cost'),
                ];
            })
            ->sortByDesc('total_spent')
            ->take(10);

        return view('reports.summary', compact(
            'servicesSummary',
            'revenueSummary',
            'serviceCosts',
            'topCustomers',
            'fromDate',
            'toDate',
            'request'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Service::with(['vehicle.customer', 'user']);

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter by service type
        if ($request->filled('service_type')) {
            $query->byType($request->service_type);
        }

        // Filter by vehicle
        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // Filter by date range
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->byDateRange($request->from_date, $request->to_date);
        }

        // Search by registration number
        if ($request->filled('search')) {
            $query->whereHas('vehicle', function ($q) use ($request) {
                $q->searchByRegistration($request->search);
            });
        }

        $services = $query->latest()->paginate(15)->withQueryString();
        $statuses = [Service::STATUS_OPEN, Service::STATUS_IN_PROGRESS, Service::STATUS_COMPLETED, Service::STATUS_CLOSED];
        $serviceTypes = [Service::TYPE_REGULAR, Service::TYPE_FULL];

        return view('services.index', compact('services', 'statuses', 'serviceTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $vehicles = Vehicle::with('customer')->get();
        $preselectedVehicle = $request->vehicle_id;
        $serviceTypes = [Service::TYPE_REGULAR, Service::TYPE_FULL];

        return view('services.create', compact('vehicles', 'preselectedVehicle', 'serviceTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $service = Service::create($data);

        // Create empty checklist
        $service->checklist()->create([]);

        // Update vehicle mileage
        $service->vehicle->update(['current_mileage' => $service->current_mileage]);

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        $service->load([
            'vehicle.customer',
            'user',
            'checklist',
            'repairs',
            'parts',
            'payments.user'
        ]);

        return view('services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $service->load('vehicle.customer');
        $serviceTypes = [Service::TYPE_REGULAR, Service::TYPE_FULL];
        $statuses = [Service::STATUS_OPEN, Service::STATUS_IN_PROGRESS, Service::STATUS_COMPLETED, Service::STATUS_CLOSED];

        return view('services.edit', compact('service', 'serviceTypes', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, Service $service)
    {
        $oldMileage = $service->current_mileage;
        $service->update($request->validated());

        // Update vehicle mileage if changed
        if ($service->current_mileage != $oldMileage) {
            $service->vehicle->update(['current_mileage' => $service->current_mileage]);
        }

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        try {
            $service->delete();
            return redirect()
                ->route('services.index')
                ->with('success', 'Service deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('services.index')
                ->with('error', 'Cannot delete service. It may have associated records.');
        }
    }

    /**
     * Close the service
     */
    public function close(Service $service)
    {
        if (!$service->canBeClosed()) {
            return redirect()
                ->route('services.show', $service)
                ->with('error', 'This service cannot be closed. It must be in progress or completed.');
        }

        $service->close();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Service closed successfully.');
    }

    /**
     * Print service checklist
     */
    public function printChecklist(Service $service)
    {
        $service->load(['vehicle.customer', 'checklist', 'user']);

        return view('services.print-checklist', compact('service'));
    }

    /**
     * Print service report
     */
    public function printReport(Service $service)
    {
        $service->load([
            'vehicle.customer',
            'user',
            'checklist',
            'repairs',
            'parts',
            'payments'
        ]);

        return view('services.print-report', compact('service'));
    }

    /**
     * Get service details via AJAX
     */
    public function getDetails(Service $service)
    {
        $service->load(['vehicle.customer', 'checklist', 'repairs', 'parts', 'payments']);
        
        return response()->json($service);
    }

    /**
     * New service for returning customer
     */
    public function returningCustomer()
    {
        $customers = Customer::with('vehicles')->has('vehicles')->get();

        return view('services.returning-customer', compact('customers'));
    }
}

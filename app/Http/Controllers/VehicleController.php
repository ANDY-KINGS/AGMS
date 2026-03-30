<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use Illuminate\Http\Request;

class VehicleController extends Controller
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
        $query = Vehicle::with('customer');

        // Search by registration number
        if ($request->filled('search')) {
            $query->searchByRegistration($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $vehicles = $query->latest()->paginate(15)->withQueryString();
        $customers = Customer::pluck('full_name', 'id');
        $categories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];

        return view('vehicles.index', compact('vehicles', 'customers', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $customers = Customer::pluck('full_name', 'id');
        $preselectedCustomer = $request->customer_id;
        $categories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];

        return view('vehicles.create', compact('customers', 'preselectedCustomer', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleRequest $request)
    {
        $vehicle = Vehicle::create($request->validated());

        return redirect()
            ->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle registered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'services' => function ($query) {
            $query->latest();
        }]);

        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::pluck('full_name', 'id');
        $categories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];

        return view('vehicles.edit', compact('vehicle', 'customers', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        $vehicle->update($request->validated());

        return redirect()
            ->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        try {
            $vehicle->delete();
            return redirect()
                ->route('vehicles.index')
                ->with('success', 'Vehicle deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('vehicles.index')
                ->with('error', 'Cannot delete vehicle. It may have associated service records.');
        }
    }

    /**
     * Search vehicles via AJAX
     */
    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $vehicles = Vehicle::with('customer')
            ->searchByRegistration($search)
            ->limit(10)
            ->get();

        return response()->json($vehicles);
    }

    /**
     * Get vehicle service history
     */
    public function serviceHistory(Vehicle $vehicle)
    {
        $services = $vehicle->serviceHistory()->paginate(10);
        
        return view('vehicles.service-history', compact('vehicle', 'services'));
    }
}

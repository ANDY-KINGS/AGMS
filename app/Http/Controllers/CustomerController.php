<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use Illuminate\Http\Request;

class CustomerController extends Controller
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
        $query = Customer::withCount('vehicles');

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter returning customers
        if ($request->boolean('returning')) {
            $query->returning();
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::create($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load(['vehicles.services' => function ($query) {
            $query->latest()->limit(5);
        }]);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            return redirect()
                ->route('customers.index')
                ->with('success', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Cannot delete customer. They may have associated records.');
        }
    }

    /**
     * Search customers via AJAX
     */
    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $customers = Customer::search($search)
            ->limit(10)
            ->get(['id', 'full_name', 'phone', 'national_id']);

        return response()->json($customers);
    }

    /**
     * Get customer with vehicles via AJAX
     */
    public function getCustomerWithVehicles(Request $request, $id)
    {
        $customer = Customer::with('vehicles')->findOrFail($id);
        
        return response()->json([
            'customer' => $customer,
            'vehicles' => $customer->vehicles
        ]);
    }
}

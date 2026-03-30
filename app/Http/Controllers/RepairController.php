<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Service;
use App\Http\Requests\StoreRepairRequest;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display a listing of repairs for a service.
     */
    public function index(Service $service)
    {
        $service->load(['repairs', 'vehicle.customer']);

        return view('repairs.index', compact('service'));
    }

    /**
     * Show the form for creating a new repair.
     */
    public function create(Service $service)
    {
        $service->load('vehicle.customer');

        return view('repairs.create', compact('service'));
    }

    /**
     * Store a newly created repair.
     */
    public function store(StoreRepairRequest $request, Service $service)
    {
        $repair = $service->repairs()->create($request->validated());

        // Update service total cost
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Repair/Diagnosis added successfully.');
    }

    /**
     * Display the specified repair.
     */
    public function show(Service $service, Repair $repair)
    {
        $service->load('vehicle.customer');

        return view('repairs.show', compact('service', 'repair'));
    }

    /**
     * Show the form for editing the repair.
     */
    public function edit(Service $service, Repair $repair)
    {
        $service->load('vehicle.customer');

        return view('repairs.edit', compact('service', 'repair'));
    }

    /**
     * Update the repair.
     */
    public function update(StoreRepairRequest $request, Service $service, Repair $repair)
    {
        $repair->update($request->validated());

        // Update service total cost
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Repair/Diagnosis updated successfully.');
    }

    /**
     * Remove the repair.
     */
    public function destroy(Service $service, Repair $repair)
    {
        $repair->delete();

        // Update service total cost
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Repair/Diagnosis deleted successfully.');
    }
}

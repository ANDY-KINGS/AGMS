<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Service;
use App\Http\Requests\StorePartRequest;
use Illuminate\Http\Request;

class PartController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display a listing of parts for a service.
     */
    public function index(Service $service)
    {
        $service->load(['parts', 'vehicle.customer']);

        return view('parts.index', compact('service'));
    }

    /**
     * Show the form for creating a new part.
     */
    public function create(Service $service)
    {
        $service->load('vehicle.customer');

        return view('parts.create', compact('service'));
    }

    /**
     * Store a newly created part.
     */
    public function store(StorePartRequest $request, Service $service)
    {
        $part = $service->parts()->create($request->validated());

        // Update service total cost
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Part added successfully.');
    }

    /**
     * Display the specified part.
     */
    public function show(Service $service, Part $part)
    {
        $service->load('vehicle.customer');

        return view('parts.show', compact('service', 'part'));
    }

    /**
     * Show the form for editing the part.
     */
    public function edit(Service $service, Part $part)
    {
        $service->load('vehicle.customer');

        return view('parts.edit', compact('service', 'part'));
    }

    /**
     * Update the part.
     */
    public function update(StorePartRequest $request, Service $service, Part $part)
    {
        $part->update($request->validated());

        // Recalculate total price
        $part->calculateTotalPrice();
        $part->save();

        // Update service total cost
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Part updated successfully.');
    }

    /**
     * Remove the part.
     */
    public function destroy(Service $service, Part $part)
    {
        $part->delete();

        // Update service total cost
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Part deleted successfully.');
    }

    /**
     * Get parts summary for a service via AJAX.
     */
    public function summary(Service $service)
    {
        $summary = [
            'parts_count' => $service->parts()->count(),
            'parts_total' => $service->parts()->sum('total_price'),
        ];

        return response()->json($summary);
    }
}

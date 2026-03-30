<?php

namespace App\Http\Controllers;

use App\Models\ServiceChecklist;
use App\Models\Service;
use App\Http\Requests\StoreServiceChecklistRequest;
use Illuminate\Http\Request;

class ServiceChecklistController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Auth is handled in routes/web.php
    }

    /**
     * Display the checklist for a service.
     */
    public function show(Service $service)
    {
        $service->load(['checklist', 'vehicle.customer']);
        
        // Create checklist if it doesn't exist
        if (!$service->checklist) {
            $service->checklist()->create([]);
            $service->load('checklist');
        }

        return view('checklists.show', compact('service'));
    }

    /**
     * Show the form for editing the checklist.
     */
    public function edit(Service $service)
    {
        $service->load(['checklist', 'vehicle.customer']);
        
        // Create checklist if it doesn't exist
        if (!$service->checklist) {
            $service->checklist()->create([]);
            $service->load('checklist');
        }

        return view('checklists.edit', compact('service'));
    }

    /**
     * Update the checklist.
     */
    public function update(StoreServiceChecklistRequest $request, Service $service)
    {
        $checklist = $service->checklist;
        
        // Get the validated data
        $data = $request->validated();
        
        // Inject fixed prices from the catalog for all 17 items
        $prices = ServiceChecklist::getDefaultPrices();
        foreach ($prices as $item => $cost) {
            $data[$item . '_cost'] = $cost;
        }
        
        if (!$checklist) {
            $checklist = $service->checklist()->create($data);
        } else {
            $checklist->update($data);
        }

        // Recalculate service total cost from checklist items + parts + labor
        $service->load('checklist');
        $service->updateTotalCost();

        return redirect()
            ->route('services.show', $service)
            ->with('success', 'Service checklist updated successfully.');
    }

    /**
     * Print the checklist.
     */
    public function print(Service $service)
    {
        $service->load(['checklist', 'vehicle.customer', 'user']);
        
        if (!$service->checklist) {
            $service->checklist()->create([]);
            $service->load('checklist');
        }

        return view('checklists.print', compact('service'));
    }

    /**
     * Get checklist completion status via AJAX.
     */
    public function getStatus(Service $service)
    {
        $checklist = $service->checklist;
        
        if (!$checklist) {
            return response()->json([
                'exists' => false,
                'completion_percentage' => 0,
            ]);
        }

        return response()->json([
            'exists' => true,
            'completion_percentage' => $checklist->getCompletionPercentage(),
            'is_regular_complete' => $checklist->isRegularComplete(),
            'is_full_complete' => $checklist->isFullComplete(),
        ]);
    }
}

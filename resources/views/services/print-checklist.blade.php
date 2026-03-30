<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Checklist - Service #{{ $service->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        .header { border-bottom: 2px solid #333; margin-bottom: 20px; padding-bottom: 10px; }
        .check-item { border: 1px solid #ddd; padding: 8px 12px; margin-bottom: 6px; border-radius: 4px; }
        .check-box { width: 16px; height: 16px; border: 1px solid #333; display: inline-block; margin-right: 8px; vertical-align: middle; }
        .check-box.checked { background: #333; }
        .notes-line { border-bottom: 1px solid #ccc; margin-top: 4px; min-height: 16px; color: #555; font-style: italic; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">

<div class="no-print mb-3">
    <button onclick="window.print()" class="btn btn-primary btn-sm me-2">Print</button>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary btn-sm">Back to Service</a>
</div>

<div class="header">
    <div class="row">
        <div class="col-6">
            <h4 class="mb-1">AUTO GARAGE MANAGEMENT SYSTEM</h4>
            <h5 class="mb-0">Service Inspection Checklist</h5>
        </div>
        <div class="col-6 text-end">
            <strong>Service #{{ $service->id }}</strong><br>
            Date: {{ $service->created_at->format('d M Y') }}<br>
            Bay: {{ $service->service_bay_number ?? 'N/A' }}
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-6">
        <strong>Vehicle:</strong> {{ $service->vehicle->registration_number ?? '—' }}<br>
        <strong>Make/Model:</strong> {{ $service->vehicle->make ?? '' }} {{ $service->vehicle->model ?? '' }} ({{ $service->vehicle->year ?? '' }})<br>
        <strong>Mileage:</strong> {{ number_format($service->current_mileage) }} km
    </div>
    <div class="col-6">
        <strong>Customer:</strong> {{ $service->vehicle->customer->full_name ?? '—' }}<br>
        <strong>Driver:</strong> {{ $service->driver_name ?? '—' }}<br>
        <strong>Service Type:</strong> {{ $service->service_type }}
    </div>
</div>

@php
$regularItems = [
    'change_oil_filter'   => 'Change Oil & Filter',
    'check_fluids'        => 'Check All Fluids',
    'check_tires'         => 'Check Tires (Pressure & Condition)',
    'belts_hoses'         => 'Check All Belts & Hoses',
    'lubricate_chassis'   => 'Lubricate Chassis',
    'brakes_bearings'     => 'Check Brakes & Wheel Bearings',
    'battery'             => 'Check Battery',
    'exhaust'             => 'Check Exhaust',
    'cooling_system'      => 'Inspect Cooling System',
    'transmission_fluid'  => 'Check Transmission Fluid',
    'lights'              => 'Check Lights',
    'wipers'              => 'Check Wiper Blades',
    'washer_fluid'        => 'Check Washer Fluid',
    'shock_absorbers'     => 'Check Shock Absorbers',
];
$fullItems = [
    'replace_plugs'       => 'Replace Spark Plugs',
    'change_air_filter'   => 'Change Air Filter',
    'check_brake_fluid'   => 'Check/Replace Brake Fluid',
];
$checklist = $service->checklist;
@endphp

<div class="row">
    <div class="col-6">
        <h6 class="fw-bold border-bottom pb-1 mb-2">Regular Service Items</h6>
        @foreach($regularItems as $field => $label)
        <div class="check-item">
            <span class="check-box {{ $checklist && $checklist->$field ? 'checked' : '' }}"></span>
            <strong>{{ $label }}</strong>
            @if($checklist && !empty($checklist->{$field . '_notes'}))
                <div class="notes-line">{{ $checklist->{$field . '_notes'} }}</div>
            @else
                <div class="notes-line">&nbsp;</div>
            @endif
        </div>
        @endforeach
    </div>
    <div class="col-6">
        <h6 class="fw-bold border-bottom pb-1 mb-2">Full Service Items</h6>
        @foreach($fullItems as $field => $label)
        <div class="check-item">
            <span class="check-box {{ $checklist && $checklist->$field ? 'checked' : '' }}"></span>
            <strong>{{ $label }}</strong>
            @if($checklist && !empty($checklist->{$field . '_notes'}))
                <div class="notes-line">{{ $checklist->{$field . '_notes'} }}</div>
            @else
                <div class="notes-line">&nbsp;</div>
            @endif
        </div>
        @endforeach

        <h6 class="fw-bold border-bottom pb-1 mb-2 mt-3">Additional Notes</h6>
        <div style="min-height: 80px; border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
            {{ $checklist->additional_notes ?? '' }}
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-6">
        <div style="border-top: 1px solid #333; width: 200px; margin-top: 30px; padding-top: 4px;">Technician Signature</div>
    </div>
    <div class="col-6">
        <div style="border-top: 1px solid #333; width: 200px; margin-top: 30px; padding-top: 4px;">Customer Signature</div>
    </div>
</div>

</body>
</html>

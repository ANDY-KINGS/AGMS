@extends('layouts.app')

@section('title', 'Service Checklist - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Service Checklist</h2>
    <a href="{{ route('services.show', $service) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Service
    </a>
</div>

<div class="card">
    <div class="card-header border-bottom-0 pb-0">
        <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Service #{{ $service->id }} - {{ $service->vehicle->registration_number }}</h5>
        <p class="text-muted small mt-1 mb-0">Select the items performed. The fixed cost for each item will be automatically appended to the service total.</p>
    </div>
    <div class="card-body mt-3">
        <form method="POST" action="{{ route('checklists.update', $service) }}">
            @csrf
            @method('PUT')

            @php
                $prices = \App\Models\ServiceChecklist::getDefaultPrices();
            @endphp

            <div class="row">
                <!-- Regular Service Items -->
                <div class="col-md-6">
                    <h5 class="mb-3 text-primary border-bottom pb-2">Regular Service Items</h5>

                    @php
                        $regularItems = [
                            'change_oil_filter'     => 'Change Oil & Filter',
                            'check_fluids'          => 'Check All Fluids',
                            'check_tires'           => 'Check Tires (Pressure & Condition)',
                            'belts_hoses'           => 'Check All Belts & Hoses',
                            'lubricate_chassis'     => 'Lubricate Chassis',
                            'brakes_bearings'       => 'Check Brakes & Wheel Bearings',
                            'battery'               => 'Check Battery',
                            'exhaust'               => 'Check Exhaust',
                            'cooling_system'        => 'Inspect Cooling System',
                            'transmission_fluid'    => 'Check Transmission Fluid',
                            'lights'                => 'Check Lights',
                            'wipers'                => 'Check Wiper Blades',
                            'washer_fluid'          => 'Check Washer Fluid',
                            'shock_absorbers'       => 'Check Shock Absorbers',
                        ];
                    @endphp

                    @foreach($regularItems as $field => $label)
                    @php 
                        $isChecked = old($field, $service->checklist?->$field);
                        $itemCost = $prices[$field];
                    @endphp
                    <div class="card mb-3 checklist-item {{ $isChecked ? 'border-primary shadow-sm' : 'border-light' }} transition-all rounded-3" id="card-{{ $field }}">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="form-check mb-0 flex-grow-1">
                                    <input class="form-check-input checklist-checkbox fs-5" type="checkbox"
                                           name="{{ $field }}" id="{{ $field }}"
                                           value="1"
                                           data-cost="{{ $itemCost }}"
                                           {{ $isChecked ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold ms-1" for="{{ $field }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                <div class="badge {{ $isChecked ? 'bg-primary' : 'bg-secondary bg-opacity-50 text-dark' }} fs-6 rounded-pill px-3 py-2 price-badge" id="badge-{{ $field }}">
                                    KES {{ number_format($itemCost, 2) }}
                                </div>
                            </div>
                            <input type="text" class="form-control form-control-sm mt-2 border-0 bg-light rounded"
                                   name="{{ $field }}_notes"
                                   placeholder="Add notes for this item..."
                                   value="{{ old($field . '_notes', $service->checklist?->{$field . '_notes'}) }}">
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Full Service Items -->
                <div class="col-md-6">
                    <h5 class="mb-3 text-info border-bottom pb-2">Full Service Items</h5>

                    @php
                        $fullItems = [
                            'replace_plugs'     => 'Replace Plugs',
                            'change_air_filter' => 'Change Air Filter',
                            'check_brake_fluid' => 'Check Brake Fluid',
                        ];
                    @endphp

                    @foreach($fullItems as $field => $label)
                    @php 
                        $isChecked = old($field, $service->checklist?->$field);
                        $itemCost = $prices[$field];
                    @endphp
                    <div class="card mb-3 checklist-item {{ $isChecked ? 'border-info shadow-sm' : 'border-light' }} transition-all rounded-3" id="card-{{ $field }}">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="form-check mb-0 flex-grow-1">
                                    <input class="form-check-input checklist-checkbox fs-5" type="checkbox"
                                           name="{{ $field }}" id="{{ $field }}"
                                           value="1"
                                           data-cost="{{ $itemCost }}"
                                           data-type="full"
                                           {{ $isChecked ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold ms-1" for="{{ $field }}">
                                        {{ $label }}
                                    </label>
                                </div>
                                <div class="badge {{ $isChecked ? 'bg-info text-dark' : 'bg-secondary bg-opacity-50 text-dark' }} fs-6 rounded-pill px-3 py-2 price-badge" id="badge-{{ $field }}">
                                    KES {{ number_format($itemCost, 2) }}
                                </div>
                            </div>
                            <input type="text" class="form-control form-control-sm mt-2 border-0 bg-light rounded"
                                   name="{{ $field }}_notes"
                                   placeholder="Add notes for this item..."
                                   value="{{ old($field . '_notes', $service->checklist?->{$field . '_notes'}) }}">
                        </div>
                    </div>
                    @endforeach

                    <div class="mt-4">
                        <label for="additional_notes" class="form-label fw-bold text-dark">Additional Observations</label>
                        <textarea class="form-control border-light shadow-sm" name="additional_notes" id="additional_notes" rows="6"
                                  placeholder="Enter any additional notes, warnings, or detailed observations here...">{{ old('additional_notes', $service->checklist?->additional_notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Live Cost Summary -->
            <div class="card mt-4 border-0 shadow-sm bg-primary bg-opacity-10 rounded-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="text-primary fw-bold mb-1"><i class="bi bi-calculator me-2"></i>Checklist Services Cost</h5>
                            <p class="mb-0 text-muted">Running total for all fixed-price items selected above. Final sum is applied instantly upon saving.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="bg-white px-4 py-3 rounded-3 d-inline-block shadow-sm">
                                <span class="text-muted fw-bold me-2 fs-5">KES</span>
                                <span class="text-primary fw-black fs-2" id="live-total">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-end mt-4 mb-2">
                <a href="{{ route('services.show', $service) }}" class="btn btn-light btn-lg px-4 fw-semibold text-secondary">Discard Changes</a>
                <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold shadow">
                    <i class="bi bi-check2-circle me-2"></i>Save & Apply Charges
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .transition-all { transition: all 0.2s ease-in-out; }
    .checklist-checkbox { cursor: pointer; }
    .form-check-label { cursor: pointer; user-select: none; }
    .fw-black { font-weight: 900; }
</style>
@endsection

@push('scripts')
<script>
    function recalcTotal() {
        let total = 0;
        document.querySelectorAll('.checklist-checkbox').forEach(function(checkbox) {
            const cost = parseFloat(checkbox.getAttribute('data-cost')) || 0;
            const card = document.getElementById('card-' + checkbox.id);
            const badge = document.getElementById('badge-' + checkbox.id);
            const isFull = checkbox.getAttribute('data-type') === 'full';
            
            if (checkbox.checked) {
                total += cost;
                card.classList.remove('border-light');
                card.classList.add('shadow-sm');
                badge.classList.remove('bg-secondary', 'bg-opacity-50', 'text-dark');
                
                if (isFull) {
                    card.classList.add('border-info');
                    badge.classList.add('bg-info', 'text-dark');
                } else {
                    card.classList.add('border-primary');
                    badge.classList.add('bg-primary', 'text-white');
                }
            } else {
                card.classList.add('border-light');
                card.classList.remove('border-primary', 'border-info', 'shadow-sm');
                
                badge.classList.remove('bg-primary', 'bg-info', 'text-white');
                badge.classList.add('bg-secondary', 'bg-opacity-50', 'text-dark');
            }
        });
        document.getElementById('live-total').textContent = total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    // Recalc when checkbox toggled
    document.querySelectorAll('.checklist-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', recalcTotal);
    });

    // Initial calculation on page load
    recalcTotal();
</script>
@endpush

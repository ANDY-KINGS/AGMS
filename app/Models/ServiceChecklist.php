<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceChecklist extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'service_checklists';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service_id',
        'change_oil_filter',
        'change_oil_filter_notes',
        'change_oil_filter_cost',
        'check_fluids',
        'check_fluids_notes',
        'check_fluids_cost',
        'check_tires',
        'check_tires_notes',
        'check_tires_cost',
        'belts_hoses',
        'belts_hoses_notes',
        'belts_hoses_cost',
        'lubricate_chassis',
        'lubricate_chassis_notes',
        'lubricate_chassis_cost',
        'brakes_bearings',
        'brakes_bearings_notes',
        'brakes_bearings_cost',
        'battery',
        'battery_notes',
        'battery_cost',
        'exhaust',
        'exhaust_notes',
        'exhaust_cost',
        'cooling_system',
        'cooling_system_notes',
        'cooling_system_cost',
        'transmission_fluid',
        'transmission_fluid_notes',
        'transmission_fluid_cost',
        'lights',
        'lights_notes',
        'lights_cost',
        'wipers',
        'wipers_notes',
        'wipers_cost',
        'washer_fluid',
        'washer_fluid_notes',
        'washer_fluid_cost',
        'shock_absorbers',
        'shock_absorbers_notes',
        'shock_absorbers_cost',
        'replace_plugs',
        'replace_plugs_notes',
        'replace_plugs_cost',
        'change_air_filter',
        'change_air_filter_notes',
        'change_air_filter_cost',
        'check_brake_fluid',
        'check_brake_fluid_notes',
        'check_brake_fluid_cost',
        'additional_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'change_oil_filter' => 'boolean',
        'check_fluids' => 'boolean',
        'check_tires' => 'boolean',
        'belts_hoses' => 'boolean',
        'lubricate_chassis' => 'boolean',
        'brakes_bearings' => 'boolean',
        'battery' => 'boolean',
        'exhaust' => 'boolean',
        'cooling_system' => 'boolean',
        'transmission_fluid' => 'boolean',
        'lights' => 'boolean',
        'wipers' => 'boolean',
        'washer_fluid' => 'boolean',
        'shock_absorbers' => 'boolean',
        'replace_plugs' => 'boolean',
        'change_air_filter' => 'boolean',
        'check_brake_fluid' => 'boolean',
        'change_oil_filter_cost' => 'decimal:2',
        'check_fluids_cost' => 'decimal:2',
        'check_tires_cost' => 'decimal:2',
        'belts_hoses_cost' => 'decimal:2',
        'lubricate_chassis_cost' => 'decimal:2',
        'brakes_bearings_cost' => 'decimal:2',
        'battery_cost' => 'decimal:2',
        'exhaust_cost' => 'decimal:2',
        'cooling_system_cost' => 'decimal:2',
        'transmission_fluid_cost' => 'decimal:2',
        'lights_cost' => 'decimal:2',
        'wipers_cost' => 'decimal:2',
        'washer_fluid_cost' => 'decimal:2',
        'shock_absorbers_cost' => 'decimal:2',
        'replace_plugs_cost' => 'decimal:2',
        'change_air_filter_cost' => 'decimal:2',
        'check_brake_fluid_cost' => 'decimal:2',
    ];

    /**
     * Get the service that owns this checklist
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Fixed price catalog for all checklist service items (KES)
     * Prices are set here centrally — like products in a store.
     */
    public static function getDefaultPrices(): array
    {
        return [
            'change_oil_filter'  => 1500.00,
            'check_fluids'       => 500.00,
            'check_tires'        => 400.00,
            'belts_hoses'        => 600.00,
            'lubricate_chassis'  => 350.00,
            'brakes_bearings'    => 1200.00,
            'battery'            => 500.00,
            'exhaust'            => 800.00,
            'cooling_system'     => 700.00,
            'transmission_fluid' => 900.00,
            'lights'             => 300.00,
            'wipers'             => 400.00,
            'washer_fluid'       => 200.00,
            'shock_absorbers'    => 1000.00,
            'replace_plugs'      => 1500.00,
            'change_air_filter'  => 800.00,
            'check_brake_fluid'  => 600.00,
        ];
    }

    /**
     * Get checklist items as array for display
     */
    public function getChecklistItems(): array
    {
        $prices = self::getDefaultPrices();
        return [
            'change_oil_filter'  => ['label' => 'Change Oil & Filter',                'checked' => $this->change_oil_filter,  'notes' => $this->change_oil_filter_notes,  'cost' => $prices['change_oil_filter']],
            'check_fluids'       => ['label' => 'Check All Fluids',                   'checked' => $this->check_fluids,       'notes' => $this->check_fluids_notes,       'cost' => $prices['check_fluids']],
            'check_tires'        => ['label' => 'Check Tires (Pressure & Condition)', 'checked' => $this->check_tires,        'notes' => $this->check_tires_notes,        'cost' => $prices['check_tires']],
            'belts_hoses'        => ['label' => 'Check All Belts & Hoses',            'checked' => $this->belts_hoses,        'notes' => $this->belts_hoses_notes,        'cost' => $prices['belts_hoses']],
            'lubricate_chassis'  => ['label' => 'Lubricate Chassis',                  'checked' => $this->lubricate_chassis,  'notes' => $this->lubricate_chassis_notes,  'cost' => $prices['lubricate_chassis']],
            'brakes_bearings'    => ['label' => 'Check Brakes & Wheel Bearings',      'checked' => $this->brakes_bearings,    'notes' => $this->brakes_bearings_notes,    'cost' => $prices['brakes_bearings']],
            'battery'            => ['label' => 'Check Battery',                      'checked' => $this->battery,            'notes' => $this->battery_notes,            'cost' => $prices['battery']],
            'exhaust'            => ['label' => 'Check Exhaust',                      'checked' => $this->exhaust,            'notes' => $this->exhaust_notes,            'cost' => $prices['exhaust']],
            'cooling_system'     => ['label' => 'Inspect Cooling System',             'checked' => $this->cooling_system,     'notes' => $this->cooling_system_notes,     'cost' => $prices['cooling_system']],
            'transmission_fluid' => ['label' => 'Check Transmission Fluid',           'checked' => $this->transmission_fluid, 'notes' => $this->transmission_fluid_notes, 'cost' => $prices['transmission_fluid']],
            'lights'             => ['label' => 'Check Lights',                       'checked' => $this->lights,             'notes' => $this->lights_notes,             'cost' => $prices['lights']],
            'wipers'             => ['label' => 'Check Wiper Blades',                 'checked' => $this->wipers,             'notes' => $this->wipers_notes,             'cost' => $prices['wipers']],
            'washer_fluid'       => ['label' => 'Check Washer Fluid',                 'checked' => $this->washer_fluid,       'notes' => $this->washer_fluid_notes,       'cost' => $prices['washer_fluid']],
            'shock_absorbers'    => ['label' => 'Check Shock Absorbers',              'checked' => $this->shock_absorbers,    'notes' => $this->shock_absorbers_notes,    'cost' => $prices['shock_absorbers']],
            'replace_plugs'      => ['label' => 'Replace Plugs (Full Service)',       'checked' => $this->replace_plugs,      'notes' => $this->replace_plugs_notes,      'cost' => $prices['replace_plugs']],
            'change_air_filter'  => ['label' => 'Change Air Filter (Full Service)',   'checked' => $this->change_air_filter,  'notes' => $this->change_air_filter_notes,  'cost' => $prices['change_air_filter']],
            'check_brake_fluid'  => ['label' => 'Check Brake Fluid (Full Service)',   'checked' => $this->check_brake_fluid,  'notes' => $this->check_brake_fluid_notes,  'cost' => $prices['check_brake_fluid']],
        ];
    }

    /**
     * Calculate total cost of all checked items
     */
    public function calculateCheckedCost(): float
    {
        $total = 0.0;
        foreach ($this->getChecklistItems() as $item) {
            if ($item['checked']) {
                $total += $item['cost'];
            }
        }
        return $total;
    }

    /**
     * Get completion percentage
     */
    public function getCompletionPercentage(): int
    {
        $items = $this->getChecklistItems();
        $total = count($items);
        $checked = collect($items)->where('checked', true)->count();
        
        return $total > 0 ? round(($checked / $total) * 100) : 0;
    }

    /**
     * Check if all regular items are completed
     */
    public function isRegularComplete(): bool
    {
        return $this->change_oil_filter && 
               $this->check_fluids && 
               $this->check_tires && 
               $this->belts_hoses && 
               $this->lubricate_chassis && 
               $this->brakes_bearings && 
               $this->battery && 
               $this->exhaust && 
               $this->cooling_system && 
               $this->transmission_fluid && 
               $this->lights && 
               $this->wipers && 
               $this->washer_fluid && 
               $this->shock_absorbers;
    }

    /**
     * Check if all full service items are completed
     */
    public function isFullComplete(): bool
    {
        return $this->isRegularComplete() && 
               $this->replace_plugs && 
               $this->change_air_filter && 
               $this->check_brake_fluid;
    }
}

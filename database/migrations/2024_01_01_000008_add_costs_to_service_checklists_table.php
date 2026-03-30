<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_checklists', function (Blueprint $table) {
            // Regular service item costs
            $table->decimal('change_oil_filter_cost', 10, 2)->default(0)->after('change_oil_filter_notes');
            $table->decimal('check_fluids_cost', 10, 2)->default(0)->after('check_fluids_notes');
            $table->decimal('check_tires_cost', 10, 2)->default(0)->after('check_tires_notes');
            $table->decimal('belts_hoses_cost', 10, 2)->default(0)->after('belts_hoses_notes');
            $table->decimal('lubricate_chassis_cost', 10, 2)->default(0)->after('lubricate_chassis_notes');
            $table->decimal('brakes_bearings_cost', 10, 2)->default(0)->after('brakes_bearings_notes');
            $table->decimal('battery_cost', 10, 2)->default(0)->after('battery_notes');
            $table->decimal('exhaust_cost', 10, 2)->default(0)->after('exhaust_notes');
            $table->decimal('cooling_system_cost', 10, 2)->default(0)->after('cooling_system_notes');
            $table->decimal('transmission_fluid_cost', 10, 2)->default(0)->after('transmission_fluid_notes');
            $table->decimal('lights_cost', 10, 2)->default(0)->after('lights_notes');
            $table->decimal('wipers_cost', 10, 2)->default(0)->after('wipers_notes');
            $table->decimal('washer_fluid_cost', 10, 2)->default(0)->after('washer_fluid_notes');
            $table->decimal('shock_absorbers_cost', 10, 2)->default(0)->after('shock_absorbers_notes');
            // Full service only item costs
            $table->decimal('replace_plugs_cost', 10, 2)->default(0)->after('replace_plugs_notes');
            $table->decimal('change_air_filter_cost', 10, 2)->default(0)->after('change_air_filter_notes');
            $table->decimal('check_brake_fluid_cost', 10, 2)->default(0)->after('check_brake_fluid_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_checklists', function (Blueprint $table) {
            $table->dropColumn([
                'change_oil_filter_cost',
                'check_fluids_cost',
                'check_tires_cost',
                'belts_hoses_cost',
                'lubricate_chassis_cost',
                'brakes_bearings_cost',
                'battery_cost',
                'exhaust_cost',
                'cooling_system_cost',
                'transmission_fluid_cost',
                'lights_cost',
                'wipers_cost',
                'washer_fluid_cost',
                'shock_absorbers_cost',
                'replace_plugs_cost',
                'change_air_filter_cost',
                'check_brake_fluid_cost',
            ]);
        });
    }
};

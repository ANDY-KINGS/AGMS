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
        Schema::create('service_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            
            // Checklist items (boolean status + notes)
            $table->boolean('change_oil_filter')->default(false);
            $table->text('change_oil_filter_notes')->nullable();
            
            $table->boolean('check_fluids')->default(false);
            $table->text('check_fluids_notes')->nullable();
            
            $table->boolean('check_tires')->default(false);
            $table->text('check_tires_notes')->nullable();
            
            $table->boolean('belts_hoses')->default(false);
            $table->text('belts_hoses_notes')->nullable();
            
            $table->boolean('lubricate_chassis')->default(false);
            $table->text('lubricate_chassis_notes')->nullable();
            
            $table->boolean('brakes_bearings')->default(false);
            $table->text('brakes_bearings_notes')->nullable();
            
            $table->boolean('battery')->default(false);
            $table->text('battery_notes')->nullable();
            
            $table->boolean('exhaust')->default(false);
            $table->text('exhaust_notes')->nullable();
            
            $table->boolean('cooling_system')->default(false);
            $table->text('cooling_system_notes')->nullable();
            
            $table->boolean('transmission_fluid')->default(false);
            $table->text('transmission_fluid_notes')->nullable();
            
            $table->boolean('lights')->default(false);
            $table->text('lights_notes')->nullable();
            
            $table->boolean('wipers')->default(false);
            $table->text('wipers_notes')->nullable();
            
            $table->boolean('washer_fluid')->default(false);
            $table->text('washer_fluid_notes')->nullable();
            
            $table->boolean('shock_absorbers')->default(false);
            $table->text('shock_absorbers_notes')->nullable();
            
            // Full service only items
            $table->boolean('replace_plugs')->default(false);
            $table->text('replace_plugs_notes')->nullable();
            
            $table->boolean('change_air_filter')->default(false);
            $table->text('change_air_filter_notes')->nullable();
            
            $table->boolean('check_brake_fluid')->default(false);
            $table->text('check_brake_fluid_notes')->nullable();
            
            $table->text('additional_notes')->nullable();
            
            $table->timestamps();

            // Index
            $table->index('service_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_checklists');
    }
};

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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->comment('Staff who created the service');
            $table->enum('service_type', ['Regular', 'Full']);
            $table->string('driver_name');
            $table->string('driver_phone');
            $table->string('driver_email')->nullable();
            $table->integer('current_mileage');
            $table->date('next_service_date');
            $table->integer('next_service_mileage');
            $table->enum('status', ['Open', 'In Progress', 'Completed', 'Closed'])->default('Open');
            $table->integer('service_bay_number')->nullable();
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->decimal('total_paid', 12, 2)->default(0);
            $table->text('service_notes')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index('vehicle_id');
            $table->index('user_id');
            $table->index('service_type');
            $table->index('status');
            $table->index('next_service_date');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('registration_number')->unique();
            $table->string('make');
            $table->string('model');
            $table->enum('category', ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer']);
            $table->string('chassis_number')->nullable();
            $table->integer('current_mileage')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Indexes for search performance
            $table->index('registration_number');
            $table->index('make');
            $table->index('model');
            $table->index('category');
            $table->index('customer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

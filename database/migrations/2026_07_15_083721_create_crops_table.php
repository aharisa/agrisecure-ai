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
        Schema::create('crops', function (Blueprint $table) {

            $table->id();

            // Relationship
            $table->foreignId('farm_id')
                ->constrained()
                ->cascadeOnDelete();

            // Crop Details
            $table->string('crop_name');
            $table->string('variety')->nullable();

            // Dates
            $table->date('planting_date');
            $table->date('expected_harvest_date')->nullable();
            $table->date('actual_harvest_date')->nullable();

            // Growth
            $table->enum('growth_stage', [
                'Seed',
                'Germination',
                'Vegetative',
                'Flowering',
                'Fruiting',
                'Harvest'
            ])->default('Seed');

            // Health
            $table->enum('health_status', [
                'Excellent',
                'Good',
                'Fair',
                'Poor'
            ])->default('Good');

            // Yield
            $table->decimal('expected_yield', 10, 2)->nullable();
            $table->decimal('actual_yield', 10, 2)->nullable();

            // AI
            $table->boolean('ai_monitoring')->default(true);

            // Status
            $table->enum('status', [
                'active',
                'completed',
                'failed'
            ])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
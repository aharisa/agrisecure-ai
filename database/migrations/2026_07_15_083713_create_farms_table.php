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
        Schema::create('farms', function (Blueprint $table) {

            $table->id();

            // Owner
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Farm Information
            $table->string('farm_name');
            $table->string('farm_code')->unique();

            // Location
            $table->string('country')->default('Nigeria');
            $table->string('state');
            $table->string('lga')->nullable();
            $table->string('ward')->nullable();
            $table->text('address')->nullable();

            // GPS Coordinates
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Farm Details
            $table->decimal('farm_size', 10, 2);

            $table->enum('size_unit', [
                'hectare',
                'acre'
            ])->default('hectare');

            $table->enum('soil_type', [
                'Sandy',
                'Clay',
                'Loamy',
                'Silty',
                'Peaty',
                'Chalky',
                'Unknown'
            ])->default('Unknown');

            $table->boolean('irrigation')->default(false);

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};
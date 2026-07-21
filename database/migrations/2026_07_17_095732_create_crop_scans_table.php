<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_scans', function (Blueprint $table) {

            $table->id();

            // User
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Farm
            $table->foreignId('farm_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Crop
            $table->string('crop_name');
            $table->string('crop_type')->nullable();

            // AI Diagnosis
            $table->boolean('healthy')->default(true);

            $table->string('disease')->nullable();

            $table->integer('confidence')->nullable();

            $table->enum('severity', [
    'Unknown',
    'Low',
    'Medium',
    'High',
    'Critical'
])->default('Unknown');
            // AI Analysis
            $table->longText('symptoms')->nullable();

            $table->longText('treatment')->nullable();

            $table->longText('prevention')->nullable();

            $table->longText('fertilizer')->nullable();

            $table->text('irrigation')->nullable();

            $table->longText('notes')->nullable();

            // Weather
            $table->string('weather')->nullable();

            $table->decimal('temperature', 5, 2)->nullable();

            $table->integer('humidity')->nullable();

            // AI Metadata
            $table->string('ai_model')->default('gpt-5.6');

            $table->integer('tokens_used')->nullable();

            $table->decimal('response_time', 6, 2)->nullable();

            // Image
            $table->string('image_path')->nullable();

            // Location
            $table->string('country')->nullable();

            $table->string('state')->nullable();

            // Raw AI JSON
            $table->longText('raw_response')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_scans');
    }
};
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
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            // Personal Information
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();

            // Profile
            $table->string('avatar')->nullable();

            // Location
            $table->string('country')->default('Nigeria');
            $table->string('state')->nullable();

            // User Preferences
            $table->enum('language', ['English', 'Hausa'])
                ->default('English');

            $table->enum('preferred_units', ['metric', 'imperial'])
                ->default('metric');

            // Access Control
            $table->enum('role', ['admin', 'farmer'])
                ->default('farmer');

            // Authentication
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {

            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();

        });

        Schema::create('sessions', function (Blueprint $table) {

            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
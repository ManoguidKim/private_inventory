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
        Schema::create('supply_categories', function (Blueprint $table) {
            // Primary key for internal relations.
            $table->id();

            // Publicly referenced unique identifier for categories.
            $table->uuid('uuid')->unique();

            // Human-readable category name.
            $table->string('name');

            // URL-friendly unique slug for the category.
            $table->string('slug')->unique();

            // Category type for filtering and classification.
            $table->enum('type', [
                'ammunition',
                'cleaning_supply',
                'accessory',
                'consumable',
                'other',
            ])->default('ammunition');

            // Optional category description.
            $table->text('description')->nullable();

            // Enable or disable categories without deleting them.
            $table->boolean('is_active')->default(true);

            // Timestamps for created_at and updated_at.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply_categories');
    }
};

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
        Schema::create('suppliers', function (Blueprint $table) {
            // Primary key for internal relations.
            $table->id();

            // Publicly referenced unique identifier for suppliers.
            $table->uuid('uuid')->unique();

            // Supplier name and optional contact details.
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // Mailing or billing address for the supplier.
            $table->text('address')->nullable();

            // Active status to soft-disable supplier records without deletion.
            $table->boolean('is_active')->default(true);

            // Additional notes or remarks about the supplier.
            $table->text('remarks')->nullable();

            // Timestamps for created_at and updated_at.
            $table->timestamps();

            // Soft deletes support for reversible removal.
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};

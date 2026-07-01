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
        Schema::create('stock_return_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('stock_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supply_item_id')->constrained()->restrictOnDelete();
            $table->integer('quantity_returned');
            $table->enum('condition', [
                'serviceable',
                'unserviceable',
            ])->default('serviceable');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_return_items');
    }
};

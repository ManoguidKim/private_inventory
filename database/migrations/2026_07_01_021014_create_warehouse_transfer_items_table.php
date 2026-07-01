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
        Schema::create('warehouse_transfer_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('warehouse_transfer_id')
                ->constrained('warehouse_transfers')
                ->cascadeOnDelete();

            $table->foreignId('supply_item_id')
                ->constrained('supply_items')
                ->restrictOnDelete();

            $table->integer('quantity')->default(1);

            $table->timestamps();

            $table->index('warehouse_transfer_id');
            $table->index('supply_item_id');
            $table->index('quantity');

            // Prevent duplicate same item inside one transfer request
            $table->unique([
                'warehouse_transfer_id',
                'supply_item_id',
            ], 'transfer_item_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_transfer_items');
    }
};

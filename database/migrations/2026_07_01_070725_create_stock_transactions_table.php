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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignId('supply_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('performed_by')->constrained('users')->restrictOnDelete();
            $table->enum('transaction_type', [
                'receipt',          // stock in from supplier/donation
                'issuance',         // stock out to personnel/unit
                'return',           // returned to warehouse
                'transfer_in',      // received from another warehouse
                'transfer_out',     // sent to another warehouse
                'adjustment_in',    // manual positive correction
                'adjustment_out',   // manual negative correction
                'write_off',        // condemned/destroyed stock
            ]);
            $table->integer('quantity');                             // positive = in, negative = out
            $table->integer('balance_before');
            $table->integer('balance_after');
            $table->nullableMorphs('reference');                    // links to receipt/issuance/return/transfer
            $table->text('remarks')->nullable();
            $table->timestamp('transacted_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};

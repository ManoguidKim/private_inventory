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
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('adjustment_no')->unique();              // ADJ-2025-00001
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignId('supply_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('type', [
                'add',                                              // miscount — stock is more than recorded
                'deduct',                                           // miscount — stock is less than recorded
            ]);

            $table->integer('quantity');                            // always positive; type determines direction
            $table->integer('quantity_before');                     // snapshot of stock before adjustment
            $table->integer('quantity_after');                      // snapshot of stock after adjustment

            $table->enum('reason', [
                'miscount',                                         // physical count mismatch
                'damage',                                           // item found damaged
                'expired',                                          // item expired
                'found',                                            // unrecorded stock found
                'theft_loss',                                       // missing/stolen
                'system_error',                                     // data entry correction
                'other',
            ])->default('miscount');

            $table->text('remarks')->nullable();                    // free-text explanation

            $table->enum('status', [
                'draft',
                'pending',      // submitted, awaiting approval
                'approved',     // approved — stock updated
                'rejected',     // rejected by approver
            ])->default('draft');

            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['warehouse_id', 'supply_item_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};

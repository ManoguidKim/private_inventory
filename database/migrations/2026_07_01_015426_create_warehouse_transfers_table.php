<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_transfers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Example: TRF-2026-00001
            $table->string('transfer_no')->unique();

            // Source warehouse
            $table->foreignId('from_warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            // Destination warehouse
            $table->foreignId('to_warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            // User who requested the transfer
            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            // User who approved/rejected the transfer
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('transfer_date');

            // pending = waiting approval
            // approved = approved and stock moved
            // rejected = request denied
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');

            $table->timestamp('approved_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('transfer_no');
            $table->index('status');
            $table->index('transfer_date');
            $table->index('from_warehouse_id');
            $table->index('to_warehouse_id');
            $table->index('requested_by');
            $table->index('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_transfers');
    }
};

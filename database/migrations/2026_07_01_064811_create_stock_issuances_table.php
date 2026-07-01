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
        Schema::create('stock_issuances', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('issuance_no')->unique();                 // ISS-2025-00001
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('released_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('issuance_date');
            $table->string('issued_to');                             // unit/office/personnel name
            $table->string('designation')->nullable();               // rank / position
            $table->string('purpose')->nullable();                   // patrol, operation, training
            $table->enum('status', [
                'draft',
                'pending',
                'approved',
                'released',
                'cancelled',
            ])->default('draft');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['warehouse_id', 'issuance_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_issuances');
    }
};

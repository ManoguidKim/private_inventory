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
        Schema::create('supply_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('category_id')->constrained('supply_categories')->restrictOnDelete();
            $table->string('item_code')->unique();                   // e.g. AMMO-9MM-FMJ
            $table->string('name');                                  // 9mm FMJ 115gr
            $table->string('brand')->nullable();                     // Winchester, Federal
            $table->string('caliber')->nullable();                   // 9mm, .45 ACP, 5.56mm
            $table->string('bullet_type')->nullable();               // FMJ, HP, AP, tracer
            $table->integer('grain')->nullable();                    // bullet weight in grains
            $table->string('unit_of_measure');                       // round, box, can, bottle, piece
            $table->integer('rounds_per_unit')->nullable();          // rounds per box/can (ammo only)
            $table->integer('reorder_level')->default(0);
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply_items');
    }
};

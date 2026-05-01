<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->enum('category', ['Gloves', 'Syringes', 'Masks', 'Testing Kits', 'Bandages', 'Medications', 'Equipment', 'Other']);
            $table->integer('quantity_in_stock')->default(0);
            $table->integer('minimum_stock_level')->default(10);
            $table->string('unit')->default('pcs');
            $table->decimal('unit_cost', 10, 2)->default(0.00);
            $table->date('expiry_date')->nullable();
            $table->string('supplier')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('inventories'); }
};

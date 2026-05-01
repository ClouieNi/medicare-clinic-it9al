<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['Consultation', 'Dental', 'Laboratory', 'Procedure', 'Emergency']);
            $table->enum('status', ['Available', 'Occupied', 'Maintenance'])->default('Available');
            $table->text('description')->nullable();
            $table->integer('capacity')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('rooms'); }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('specialization', [
                'General Physician', 'Dentist', 'Pediatrician',
                'Dermatologist', 'Cardiologist', 'Orthopedic', 'OB-GYN', 'ENT Specialist'
            ]);
            $table->string('license_number')->unique();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->decimal('regular_rate', 10, 2)->default(500.00);
            $table->decimal('specialized_rate', 10, 2)->default(1000.00);
            $table->json('clinic_schedule')->nullable();
            $table->enum('availability_status', ['Available', 'On Leave', 'Fully Booked'])->default('Available');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('doctors'); }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('set null');
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('consultation_type', ['Regular Checkup', 'Specialized Consultation'])->default('Regular Checkup');
            $table->decimal('base_fee', 10, 2);
            $table->decimal('additional_charges', 10, 2)->default(0.00);
            $table->decimal('total_fee', 10, 2);
            $table->enum('status', ['Pending', 'Confirmed', 'Ongoing', 'Completed', 'Cancelled'])->default('Pending');
            $table->text('chief_complaint')->nullable();
            $table->text('notes')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('appointments'); }
};

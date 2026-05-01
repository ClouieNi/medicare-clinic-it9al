<?php
// ============================================================
// FILE: database/migrations/2024_01_01_000001_create_patients_table.php
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->enum('category', ['Regular', 'Senior Citizen', 'PWD', 'Pediatric', 'Emergency'])->default('Regular');
            $table->text('allergies')->nullable();
            $table->text('medical_notes')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('patients'); }
};

// ============================================================
// FILE: database/migrations/2024_01_01_000002_create_doctors_table.php
// ============================================================
// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration {
//     public function up(): void
//     {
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
            $table->json('clinic_schedule')->nullable(); // e.g. {"Mon":"08:00-17:00","Wed":"08:00-17:00"}
            $table->enum('availability_status', ['Available', 'On Leave', 'Fully Booked'])->default('Available');
            $table->timestamps();
            $table->softDeletes();
        });
//     }

//     public function down(): void { Schema::dropIfExists('doctors'); }
// };

// ============================================================
// FILE: database/migrations/2024_01_01_000003_create_rooms_table.php
// ============================================================
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. Consultation Room 1
            $table->enum('type', ['Consultation', 'Dental', 'Laboratory', 'Procedure', 'Emergency']);
            $table->enum('status', ['Available', 'Occupied', 'Maintenance'])->default('Available');
            $table->text('description')->nullable();
            $table->integer('capacity')->default(1);
            $table->timestamps();
        });

// ============================================================
// FILE: database/migrations/2024_01_01_000004_create_inventories_table.php
// ============================================================
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->enum('category', ['Gloves', 'Syringes', 'Masks', 'Testing Kits', 'Bandages', 'Medications', 'Equipment', 'Other']);
            $table->integer('quantity_in_stock')->default(0);
            $table->integer('minimum_stock_level')->default(10);
            $table->string('unit')->default('pcs'); // pcs, box, bottle, etc.
            $table->decimal('unit_cost', 10, 2)->default(0.00);
            $table->date('expiry_date')->nullable();
            $table->string('supplier')->nullable();
            $table->timestamps();
        });

// ============================================================
// FILE: database/migrations/2024_01_01_000005_create_appointments_table.php
// ============================================================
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

// ============================================================
// FILE: database/migrations/2024_01_01_000006_create_appointment_inventory_table.php
// ============================================================
        Schema::create('appointment_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('inventory_id')->constrained()->onDelete('cascade');
            $table->integer('quantity_used')->default(1);
            $table->timestamps();
        });

// ============================================================
// FILE: database/migrations/2024_01_01_000007_create_transactions_table.php
// ============================================================
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->string('receipt_number')->unique();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->string('discount_type')->nullable(); // Senior, PWD, Insurance
            $table->decimal('tax', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0.00);
            $table->decimal('change_given', 10, 2)->default(0.00);
            $table->enum('payment_method', ['Cash', 'GCash', 'Credit Card', 'Insurance', 'HMO'])->default('Cash');
            $table->enum('payment_status', ['Unpaid', 'Partial', 'Paid'])->default('Unpaid');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

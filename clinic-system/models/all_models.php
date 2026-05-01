<?php
// ============================================================
// FILE: app/Models/Patient.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name', 'last_name', 'date_of_birth', 'gender', 'phone',
        'email', 'address', 'category', 'allergies', 'medical_notes',
        'emergency_contact_name', 'emergency_contact_phone',
    ];

    protected $casts = ['date_of_birth' => 'date'];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}

// ============================================================
// FILE: app/Models/Doctor.php
// ============================================================
// namespace App\Models;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name', 'last_name', 'specialization', 'license_number',
        'phone', 'email', 'regular_rate', 'specialized_rate',
        'clinic_schedule', 'availability_status',
    ];

    protected $casts = [
        'clinic_schedule' => 'array',
        'regular_rate'    => 'decimal:2',
        'specialized_rate'=> 'decimal:2',
    ];

    public function getFullNameAttribute(): string
    {
        return "Dr. {$this->first_name} {$this->last_name}";
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Check if doctor is booked for a given date/time range (excluding a specific appointment).
     */
    public function isDoubleBooked(string $date, string $startTime, string $endTime, ?int $excludeAppointmentId = null): bool
    {
        $query = $this->appointments()
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['Cancelled'])
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where(function ($q2) use ($startTime, $endTime) {
                    $q2->where('start_time', '<', $endTime)
                       ->where('end_time', '>', $startTime);
                });
            });

        if ($excludeAppointmentId) {
            $query->where('id', '!=', $excludeAppointmentId);
        }

        return $query->exists();
    }

    public function getConsultationRate(string $type): float
    {
        return $type === 'Specialized Consultation'
            ? (float) $this->specialized_rate
            : (float) $this->regular_rate;
    }
}

// ============================================================
// FILE: app/Models/Room.php
// ============================================================
class Room extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'status', 'description', 'capacity'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function isAvailableAt(string $date, string $startTime, string $endTime, ?int $excludeId = null): bool
    {
        $query = $this->appointments()
            ->where('appointment_date', $date)
            ->whereNotIn('status', ['Cancelled', 'Completed'])
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where('start_time', '<', $endTime)
                  ->where('end_time', '>', $startTime);
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }
}

// ============================================================
// FILE: app/Models/Inventory.php
// ============================================================
class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name', 'category', 'quantity_in_stock',
        'minimum_stock_level', 'unit', 'unit_cost', 'expiry_date', 'supplier',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'unit_cost'   => 'decimal:2',
    ];

    public function appointments()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_inventory')
                    ->withPivot('quantity_used')
                    ->withTimestamps();
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->quantity_in_stock <= $this->minimum_stock_level;
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->lte(now()->addDays(30));
    }

    public function deductStock(int $quantity): bool
    {
        if ($this->quantity_in_stock < $quantity) {
            return false;
        }
        $this->decrement('quantity_in_stock', $quantity);
        return true;
    }
}

// ============================================================
// FILE: app/Models/Appointment.php
// ============================================================
class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'doctor_id', 'room_id', 'appointment_date',
        'start_time', 'end_time', 'consultation_type', 'base_fee',
        'additional_charges', 'total_fee', 'status',
        'chief_complaint', 'notes', 'cancellation_reason',
    ];

    protected $casts = [
        'appointment_date'   => 'date',
        'base_fee'           => 'decimal:2',
        'additional_charges' => 'decimal:2',
        'total_fee'          => 'decimal:2',
    ];

    public function patient()   { return $this->belongsTo(Patient::class); }
    public function doctor()    { return $this->belongsTo(Doctor::class); }
    public function room()      { return $this->belongsTo(Room::class); }
    public function transaction(){ return $this->hasOne(Transaction::class); }

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class, 'appointment_inventory')
                    ->withPivot('quantity_used')
                    ->withTimestamps();
    }

    public function calculateTotalFee(): void
    {
        $this->total_fee = $this->base_fee + $this->additional_charges;
        $this->save();
    }

    public function scopeToday($query)
    {
        return $query->whereDate('appointment_date', today());
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('appointment_date', '>=', today())
                     ->whereIn('status', ['Pending', 'Confirmed']);
    }
}

// ============================================================
// FILE: app/Models/Transaction.php
// ============================================================
class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id', 'patient_id', 'receipt_number',
        'subtotal', 'discount', 'discount_type', 'tax', 'total_amount',
        'amount_paid', 'change_given', 'payment_method', 'payment_status', 'notes',
    ];

    protected $casts = [
        'subtotal'      => 'decimal:2',
        'discount'      => 'decimal:2',
        'tax'           => 'decimal:2',
        'total_amount'  => 'decimal:2',
        'amount_paid'   => 'decimal:2',
        'change_given'  => 'decimal:2',
    ];

    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function patient()     { return $this->belongsTo(Patient::class); }

    public static function generateReceiptNumber(): string
    {
        $prefix = 'RX-' . now()->format('Ymd') . '-';
        $last = static::where('receipt_number', 'like', $prefix . '%')
                       ->latest()->value('receipt_number');
        $seq = $last ? (int) substr($last, -4) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}

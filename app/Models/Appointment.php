<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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

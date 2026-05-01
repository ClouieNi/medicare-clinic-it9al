<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

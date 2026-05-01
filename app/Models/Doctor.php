<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

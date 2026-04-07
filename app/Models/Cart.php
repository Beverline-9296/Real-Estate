<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
        'order_type',
        'start_date',
        'end_date',
        'lease_duration',
        'total_amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_amount' => 'decimal:8',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function calculateTotal(): float
    {
        switch ($this->order_type) {
            case 'booking':
                $days = $this->start_date->diffInDays($this->end_date);
                return $this->property->booking_price * $days;
            
            case 'rental':
                return $this->property->rental_price * $this->lease_duration;
            
            case 'purchase':
                return $this->property->purchase_price;
            
            default:
                return 0;
        }
    }
} 
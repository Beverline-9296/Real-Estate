<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'transaction_hash',
        'amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Scopes
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeEscrow(Builder $query): Builder
    {
        return $query->where('type', 'escrow');
    }

    public function scopeReleased(Builder $query): Builder
    {
        return $query->where('type', 'released');
    }

    public function scopeRefunded(Builder $query): Builder
    {
        return $query->where('type', 'refunded');
    }

    // Helpers
    public function isEscrow(): bool
    {
        return $this->type === 'escrow';
    }

    public function isReleased(): bool
    {
        return $this->type === 'released';
    }

    public function isRefunded(): bool
    {
        return $this->type === 'refunded';
    }

    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2) . ' ETH';
    }
}
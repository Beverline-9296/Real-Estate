<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'property_id', 'order_type', 'start_date', 'end_date',
        'lease_duration', 'status', 'total_amount', 'document',
        'customer_signed', 'admin_signed', 'wallet_address'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_amount' => 'decimal:8',
        'customer_signed' => 'boolean',
        'admin_signed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('order_type', $type);
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['approved', 'paid', 'completed']);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFullySigned(): bool
    {
        return $this->customer_signed && $this->admin_signed;
    }

    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total_amount, 8) . ' ETH';
    }

    public function getDurationAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return $this->lease_duration ?? 0;
        }
        return $this->start_date->diffInDays($this->end_date);
    }
}
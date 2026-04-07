<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'subject',
        'content',
        'is_admin_reply',
        'is_read'
    ];

    protected $casts = [
        'is_admin_reply' => 'boolean',
        'is_read' => 'boolean',
    ];

    // Relationships
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Scopes
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    public function scopeFromAdmin(Builder $query): Builder
    {
        return $query->where('is_admin_reply', true);
    }

    public function scopeFromCustomer(Builder $query): Builder
    {
        return $query->where('is_admin_reply', false);
    }

    public function scopeForOrder(Builder $query, int $orderId): Builder
    {
        return $query->where('order_id', $orderId);
    }

    // Helpers
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    public function isFromAdmin(): bool
    {
        return $this->is_admin_reply;
    }

    public function isRead(): bool
    {
        return $this->is_read;
    }
}
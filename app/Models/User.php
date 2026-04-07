<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address', 'role', 'blocked', 'kyc_verified', 'wallet_address',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_blocked' => 'boolean',
    ];

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'favorite_properties')
            ->withTimestamps();
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id')
            ->orWhere('sender_id', $this->id);
    }

    public function cart(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    // Scopes
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('role', 'admin');
    }

    public function scopeCustomers(Builder $query): Builder
    {
        return $query->where('role', 'customer');
    }

    public function scopeBlocked(Builder $query): Builder
    {
        return $query->where('blocked', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('blocked', false);
    }

    public function scopeKycVerified(Builder $query): Builder
    {
        return $query->where('kyc_verified', true);
    }

    // Role checks
    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->is_admin;
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isBlocked(): bool
    {
        return $this->blocked;
    }

    public function isKycVerified(): bool
    {
        return $this->kyc_verified;
    }

    // Helpers
    public function block(): void
    {
        $this->update(['blocked' => true]);
    }

    public function unblock(): void
    {
        $this->update(['blocked' => false]);
    }

    public function verifyKyc(): void
    {
        $this->update(['kyc_verified' => true]);
    }

    public function getUnreadMessagesCount(): int
    {
        return $this->receivedMessages()
            ->where('is_read', false)
            ->when(!$this->isAdmin(), function($query) {
                $query->where('is_admin_reply', true);
            })
            ->count();
    }

    public function hasProperty(int $propertyId): bool
    {
        return $this->favorites()->where('properties.id', $propertyId)->exists();
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            // Delete related records
            $user->orders()->delete();
            $user->transactions()->delete();
            $user->favorites()->detach();
            $user->sentMessages()->delete();
            $user->receivedMessages()->delete();
            $user->cart()->delete();

            // Delete any properties owned by the user
            $user->properties()->get()->each(function ($property) {
                $property->images()->delete(); // Delete property images
                $property->delete(); // Delete the property
            });
        });
    }
}

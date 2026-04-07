<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location',
        'type',
        'listing_type',
        'status',
        'booking_price',
        'rental_price',
        'purchase_price',
        'bedrooms',
        'bathrooms',
        'area',
        'parking'
    ];

    protected $casts = [
        'booking_price' => 'decimal:2',
        'rental_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'area' => 'decimal:2',
    ];

    protected $appends = [
        'formatted_booking_price',
        'formatted_rental_price',
        'formatted_purchase_price',
        'formatted_area',
        'primary_image_url'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)
            ->where('is_primary', true)
            ->whereNull('deleted_at');
    }

    public function secondaryImages(): HasMany
    {
        return $this->hasMany(PropertyImage::class)
            ->where('is_primary', false)
            ->whereNull('deleted_at');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_properties')
            ->withTimestamps();
    }

    public function transactions(): HasManyThrough
    {
        return $this->hasManyThrough(Transaction::class, Order::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(PropertyView::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByPriceRange(Builder $query, float $min, float $max, string $priceType = 'purchase_price'): Builder
    {
        return $query->whereBetween($priceType, [$min, $max]);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%")
              ->orWhere('location', 'like', "%{$term}%")
              ->orWhere('type', 'like', "%{$term}%");
        });
    }

    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeByListingType(Builder $query, string $listingType): Builder
    {
        return $query->where('listing_type', $listingType);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getFormattedBookingPriceAttribute(): string
    {
        return number_format($this->booking_price ?? 0, 2) . ' ETH';
    }

    public function getFormattedRentalPriceAttribute(): string
    {
        return number_format($this->rental_price ?? 0, 2) . ' ETH';
    }

    public function getFormattedPurchasePriceAttribute(): string
    {
        return number_format($this->purchase_price ?? 0, 2) . ' ETH';
    }

    public function getFormattedAreaAttribute(): ?string
    {
        return $this->area ? number_format($this->area, 2) . ' sq ft' : null;
    }

    public function getPrimaryImage(): ?string
    {
        return $this->primaryImage?->image_path;
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $path = $this->getPrimaryImage();
        return $path ? Storage::disk('public')->url($path) : asset('images/placeholder.svg');
    }

    public function getSecondaryImagesAttribute(): array
    {
        return $this->secondaryImages()
            ->get()
            ->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => $image->image_path,
                    'url' => Storage::disk('public')->url($image->image_path)
                ];
            })->toArray();
    }
}
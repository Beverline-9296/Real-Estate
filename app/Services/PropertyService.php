<?php

namespace App\Services;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PropertyService
{
    public function create(array $data, $userId)
    {
        try {
            DB::beginTransaction();

            $property = Property::create([
                'user_id' => $userId,
                'title' => $data['title'],
                'description' => $data['description'],
                'location' => $data['location'],
                'type' => $data['type'],
                'listing_type' => $data['listing_type'],
                'status' => $data['status'],
                'booking_price' => $data['booking_price'] ?? null,
                'rental_price' => $data['rental_price'] ?? null,
                'purchase_price' => $data['purchase_price'] ?? null,
                'bedrooms' => $data['bedrooms'],
                'bathrooms' => $data['bathrooms'],
                'area' => $data['area'],
                'parking' => $data['parking']
            ]);

            // Handle primary image
            if (isset($data['primary_image'])) {
                $path = $data['primary_image']->store('properties', 'public');
                $property->images()->create([
                    'image_path' => $path,
                    'is_primary' => true
                ]);
            }

            // Handle secondary images
            if (isset($data['secondary_images'])) {
                foreach ($data['secondary_images'] as $image) {
                    $path = $image->store('properties', 'public');
                    $property->images()->create([
                        'image_path' => $path,
                        'is_primary' => false
                    ]);
                }
            }

            DB::commit();
            $this->clearPropertyCache();
            
            return $property;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Property $property, array $data)
    {
        try {
            DB::beginTransaction();

            $property->update([
                'title' => $data['title'],
                'description' => $data['description'],
                'location' => $data['location'],
                'type' => $data['type'],
                'listing_type' => $data['listing_type'],
                'status' => $data['status'],
                'booking_price' => $data['booking_price'] ?? null,
                'rental_price' => $data['rental_price'] ?? null,
                'purchase_price' => $data['purchase_price'] ?? null,
                'bedrooms' => $data['bedrooms'],
                'bathrooms' => $data['bathrooms'],
                'area' => $data['area'],
                'parking' => $data['parking']
            ]);

            // Handle primary image update
            if (isset($data['primary_image'])) {
                // Soft delete existing primary image
                $property->primaryImage?->update(['is_primary' => false]);
                
                $path = $data['primary_image']->store('properties', 'public');
                $property->images()->create([
                    'image_path' => $path,
                    'is_primary' => true
                ]);
            }

            // Handle secondary images
            if (isset($data['secondary_images'])) {
                foreach ($data['secondary_images'] as $image) {
                    $path = $image->store('properties', 'public');
                    $property->images()->create([
                        'image_path' => $path,
                        'is_primary' => false
                    ]);
                }
            }

            DB::commit();
            $this->clearPropertyCache();
            
            return $property;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteImage(PropertyImage $image, int $adminId)
    {
        try {
            DB::beginTransaction();

            // Soft delete the image record
            $image->update(['deleted_by' => $adminId]);
            $image->delete();

            // If it was a primary image, make the next available image primary
            if ($image->is_primary) {
                $nextImage = $image->property->images()
                    ->whereNull('deleted_at')
                    ->where('is_primary', false)
                    ->first();

                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getAllProperties($filters = [])
    {
        $cacheKey = 'properties.all.' . md5(serialize($filters));
        
        return Cache::remember($cacheKey, 3600, function () use ($filters) {
            $query = Property::with(['images', 'user'])
                           ->withCount('favoritedBy');

            if (isset($filters['type'])) {
                $query->where('type', $filters['type']);
            }

            if (isset($filters['listing_type'])) {
                $query->where('listing_type', $filters['listing_type']);
            }

            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            if (isset($filters['min_price'])) {
                $query->where('purchase_price', '>=', $filters['min_price']);
            }

            if (isset($filters['max_price'])) {
                $query->where('purchase_price', '<=', $filters['max_price']);
            }

            if (isset($filters['bedrooms'])) {
                $query->where('bedrooms', '>=', $filters['bedrooms']);
            }

            if (isset($filters['bathrooms'])) {
                $query->where('bathrooms', '>=', $filters['bathrooms']);
            }

            return $query->latest()->paginate(12);
        });
    }

    public function getProperty($id)
    {
        return Cache::remember('property.' . $id, 3600, function () use ($id) {
            return Property::with([
                'images',
                'user:id,name,email',
                'favoritedBy' => function($query) {
                    if (auth()->check()) {
                        $query->where('user_id', auth()->id());
                    }
                },
                'transactions' => function($query) {
                    $query->with(['order.user'])->latest();
                }
            ])->findOrFail($id);
        });
    }

    public function delete(Property $property)
    {
        try {
            DB::beginTransaction();

            // Delete all associated records first
            $property->views()->delete();
            $property->favorites()->delete();
            $property->transactions()->delete();
            
            // Delete associated images from storage and database
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->forceDelete();
            }

            // Force delete the property
            $property->forceDelete();

            DB::commit();
            Cache::forget('properties.all');
            Cache::forget('property.' . $property->id);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function clearPropertyCache()
    {
        Cache::forget('properties.all');
    }
}
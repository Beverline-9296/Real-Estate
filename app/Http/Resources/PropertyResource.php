<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'type' => $this->type,
            'listing_type' => $this->listing_type,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'area' => $this->area,
            'parking' => $this->parking,
            'status' => $this->status,
            'purchase_price' => $this->purchase_price,
            'rental_price' => $this->rental_price,
            'booking_price' => $this->booking_price,
            'images' => ImageResource::collection($this->whenLoaded('images')),
            'favorited' => $this->whenLoaded('favoritedBy', function () {
                return $this->favoritedBy->contains(auth()->id());
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
} 
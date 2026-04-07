<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|string|in:house,apartment,condo,land',
            'listing_type' => 'required|string|in:sale,rent,booking',
            'status' => 'required|string|in:available,pending,sold',
            'purchase_price' => 'required_if:listing_type,sale|numeric|min:0',
            'rental_price' => 'required_if:listing_type,rent|numeric|min:0',
            'booking_price' => 'required_if:listing_type,booking|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area' => 'nullable|numeric|min:0',
            'parking' => 'nullable|integer|min:0',
            'primary_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'secondary_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_images.*' => 'exists:property_images,id'
        ];
    }
} 
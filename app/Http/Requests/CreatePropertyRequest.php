<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePropertyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:house,apartment,land,commercial',
            'listing_type' => 'required|in:purchase,rental,booking',
            'status' => 'required|in:available,rented,sold,maintenance',
            'purchase_price' => 'required_if:listing_type,purchase|numeric|min:0',
            'rental_price' => 'required_if:listing_type,rental|numeric|min:0',
            'booking_price' => 'required_if:listing_type,booking|numeric|min:0',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area' => 'required|numeric|min:0',
            'parking' => 'required|integer|min:0',
            'secondary_images.*' => 'nullable|file|max:2048'
        ];

        // Only require primary image for new properties
        if (!$this->route('property')) {
            $rules['primary_image'] = 'required|file|max:2048';
        } else {
            $rules['primary_image'] = 'nullable|file|max:2048';
            $rules['delete_images.*'] = 'nullable|exists:property_images,id';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'A property title is required.',
            'description.required' => 'A property description is required.',
            'location.required' => 'A property location is required.',
            'type.required' => 'A property type is required.',
            'type.in' => 'Invalid property type selected.',
            'listing_type.required' => 'A listing type is required.',
            'listing_type.in' => 'Invalid listing type selected.',
            'bedrooms.required' => 'Number of bedrooms is required.',
            'bathrooms.required' => 'Number of bathrooms is required.',
            'area.required' => 'Property area is required.',
            'parking.required' => 'Number of parking spaces is required.',
            'purchase_price.required_if' => 'Purchase price is required for purchase listings.',
            'rental_price.required_if' => 'Rental price is required for rental listings.',
            'booking_price.required_if' => 'Booking price is required for booking listings.',
            'primary_image.required' => 'A primary image is required for new properties.',
            'primary_image.file' => 'The primary image must be a valid file.',
            'primary_image.max' => 'The primary image must not be larger than 2MB.',
            'secondary_images.*.file' => 'Each additional image must be a valid file.',
            'secondary_images.*.max' => 'Each additional image must not be larger than 2MB.'
        ];
    }
} 
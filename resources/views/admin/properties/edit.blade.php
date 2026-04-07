@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">Edit Property</h1>
            <a href="{{ route('admin.properties.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                Back to Properties
            </a>
        </div>

        @if ($errors->any())
        <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-white">Basic Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $property->title) }}" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-300">Location</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $property->location) }}" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-300">Description</label>
                    <textarea name="description" id="description" rows="4" required
                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $property->description) }}</textarea>
                </div>
            </div>

            <!-- Property Details -->
            <div class="bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-white">Property Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-300">Property Type</label>
                        <select name="type" id="type" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Type</option>
                            <option value="house" {{ old('type', $property->type) === 'house' ? 'selected' : '' }}>House</option>
                            <option value="apartment" {{ old('type', $property->type) === 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="land" {{ old('type', $property->type) === 'land' ? 'selected' : '' }}>Land</option>
                            <option value="commercial" {{ old('type', $property->type) === 'commercial' ? 'selected' : '' }}>Commercial</option>
                        </select>
                    </div>

                    <div>
                        <label for="listing_type" class="block text-sm font-medium text-gray-300">Listing Type</label>
                        <select name="listing_type" id="listing_type" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Listing Type</option>
                            <option value="purchase" {{ old('listing_type', $property->listing_type) === 'purchase' ? 'selected' : '' }}>For Purchase</option>
                            <option value="rental" {{ old('listing_type', $property->listing_type) === 'rental' ? 'selected' : '' }}>For Rent</option>
                            <option value="booking" {{ old('listing_type', $property->listing_type) === 'booking' ? 'selected' : '' }}>For Booking</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-300">Status</label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Status</option>
                            <option value="available" {{ old('status', $property->status) === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="rented" {{ old('status', $property->status) === 'rented' ? 'selected' : '' }}>Rented</option>
                            <option value="sold" {{ old('status', $property->status) === 'sold' ? 'selected' : '' }}>Sold</option>
                            <option value="maintenance" {{ old('status', $property->status) === 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
                    <div>
                        <label for="bedrooms" class="block text-sm font-medium text-gray-300">Bedrooms</label>
                        <input type="number" name="bedrooms" id="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="bathrooms" class="block text-sm font-medium text-gray-300">Bathrooms</label>
                        <input type="number" name="bathrooms" id="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="area" class="block text-sm font-medium text-gray-300">Area (sq ft)</label>
                        <input type="number" name="area" id="area" value="{{ old('area', $property->area) }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="parking" class="block text-sm font-medium text-gray-300">Parking Spots</label>
                        <input type="number" name="parking" id="parking" value="{{ old('parking', $property->parking) }}" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-white">Pricing (ETH)</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="booking_price" class="block text-sm font-medium text-gray-300">Booking Price</label>
                        <input type="number" name="booking_price" id="booking_price" value="{{ old('booking_price', $property->booking_price) }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="rental_price" class="block text-sm font-medium text-gray-300">Rental Price</label>
                        <input type="number" name="rental_price" id="rental_price" value="{{ old('rental_price', $property->rental_price) }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="purchase_price" class="block text-sm font-medium text-gray-300">Purchase Price</label>
                        <input type="number" name="purchase_price" id="purchase_price" value="{{ old('purchase_price', $property->purchase_price) }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-white">Images</h2>
                
                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-300 mb-4">Images</h3>

                    <!-- Primary Image -->
                    <div class="mb-4">
                        <label for="primary_image" class="block text-sm font-medium text-gray-300">Primary Image</label>
                        <input type="file" name="primary_image" id="primary_image"
                            class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-500 file:text-white hover:file:bg-emerald-600">
                        @if($property->primaryImage)
                            <div class="mt-2">
                                <img src="{{ Storage::url($property->primaryImage->image_path) }}" alt="Primary Image" class="w-32 h-32 object-cover rounded-lg">
                            </div>
                        @endif
                    </div>

                    <!-- Secondary Images -->
                    <div>
                        <label for="secondary_images" class="block text-sm font-medium text-gray-300">Additional Images</label>
                        <input type="file" name="secondary_images[]" id="secondary_images" multiple
                            class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-500 file:text-white hover:file:bg-emerald-600">
                    </div>

                    <!-- Current Images Grid -->
                    @if($property->images->count() > 0)
                        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($property->images->where('is_primary', false) as $image)
                                <div class="relative group">
                                    <img src="{{ Storage::url($image->image_path) }}" alt="Property Image" class="w-full h-32 object-cover rounded-lg">
                                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="form-checkbox h-5 w-5 text-red-500">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-2 text-sm text-gray-400">Check images to delete them</p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Update Property
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Custom file input styling */
    input[type="file"]::file-selector-button {
        @apply bg-indigo-600 text-white px-4 py-2 rounded-full border-0 text-sm font-semibold hover:bg-indigo-700 mr-4;
    }
</style>
@endsection
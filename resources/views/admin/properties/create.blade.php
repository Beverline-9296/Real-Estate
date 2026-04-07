@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">Create New Property</h1>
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

        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Basic Information -->
            <div class="bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-white">Basic Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-300">Location</label>
                        <input type="text" name="location" id="location" value="{{ old('location') }}" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-300">Description</label>
                    <textarea name="description" id="description" rows="4" required
                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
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
                            <option value="house" {{ old('type') == 'house' ? 'selected' : '' }}>House</option>
                            <option value="apartment" {{ old('type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="land" {{ old('type') == 'land' ? 'selected' : '' }}>Land</option>
                            <option value="commercial" {{ old('type') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                        </select>
                    </div>

                    <div>
                        <label for="listing_type" class="block text-sm font-medium text-gray-300">Listing Type</label>
                        <select name="listing_type" id="listing_type" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Listing Type</option>
                            <option value="booking" {{ old('listing_type') == 'booking' ? 'selected' : '' }}>Booking</option>
                            <option value="rental" {{ old('listing_type') == 'rental' ? 'selected' : '' }}>Rental</option>
                            <option value="purchase" {{ old('listing_type') == 'purchase' ? 'selected' : '' }}>Purchase</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-300">Status</label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select Status</option>
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="rented" {{ old('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                            <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
                    <div>
                        <label for="bedrooms" class="block text-sm font-medium text-gray-300">Bedrooms</label>
                        <input type="number" name="bedrooms" id="bedrooms" value="{{ old('bedrooms') }}" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="bathrooms" class="block text-sm font-medium text-gray-300">Bathrooms</label>
                        <input type="number" name="bathrooms" id="bathrooms" value="{{ old('bathrooms') }}" required min="0"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="area" class="block text-sm font-medium text-gray-300">Area (sq ft)</label>
                        <input type="number" name="area" id="area" value="{{ old('area') }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="parking" class="block text-sm font-medium text-gray-300">Parking Spots</label>
                        <input type="number" name="parking" id="parking" value="{{ old('parking') }}" required min="0"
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
                        <input type="number" name="booking_price" id="booking_price" value="{{ old('booking_price') }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="rental_price" class="block text-sm font-medium text-gray-300">Rental Price</label>
                        <input type="number" name="rental_price" id="rental_price" value="{{ old('rental_price') }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="purchase_price" class="block text-sm font-medium text-gray-300">Purchase Price</label>
                        <input type="number" name="purchase_price" id="purchase_price" value="{{ old('purchase_price') }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-white">Property Images</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="primary_image" class="block text-sm font-medium text-gray-300">Primary Image <span class="text-red-500">*</span></label>
                        <input type="file" name="primary_image" id="primary_image" accept="image/*" required
                            class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700
                            @error('primary_image') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-400">This will be the main image displayed for your property.</p>
                        @error('primary_image')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="secondary_images" class="block text-sm font-medium text-gray-300">Additional Images</label>
                        <input type="file" name="secondary_images[]" id="secondary_images" accept="image/*" multiple
                            class="mt-1 block w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700
                            @error('secondary_images.*') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-400">You can select multiple images. These will be shown in the property gallery.</p>
                        @error('secondary_images.*')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Create Property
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
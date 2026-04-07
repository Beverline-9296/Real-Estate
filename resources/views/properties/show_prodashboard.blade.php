@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-gray-900 to-gray-800 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('properties.prodashboard') }}" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Properties
            </a>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl overflow-hidden border border-gray-700">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
                <!-- Image Gallery -->
                <div class="space-y-4">
                    <div class="relative group">
                        <img id="mainImage" src="{{ Storage::url($property->getPrimaryImage()) }}" 
                             alt="{{ $property->title }}" 
                             class="w-full h-96 object-cover rounded-xl">
                        
                        <!-- Fullscreen Button -->
                        <button onclick="openFullscreen('{{ Storage::url($property->getPrimaryImage()) }}')"
                                class="absolute top-4 right-4 bg-black/50 hover:bg-black/70 p-2 rounded-lg text-white opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>

                    <!-- Thumbnails -->
                    <div class="grid grid-cols-5 gap-2">
                        <div class="cursor-pointer">
                            <img src="{{ Storage::url($property->getPrimaryImage()) }}" 
                                 alt="{{ $property->title }}"
                                 class="w-full h-20 object-cover rounded-lg active-thumbnail"
                                 onclick="changeMainImage('{{ Storage::url($property->getPrimaryImage()) }}')">
                        </div>
                        @foreach($property->images->where('is_primary', false) as $image)
                            <div class="cursor-pointer">
                                <img src="{{ Storage::url($image->image_path) }}" 
                                     alt="{{ $property->title }}"
                                     class="w-full h-20 object-cover rounded-lg"
                                     onclick="changeMainImage('{{ Storage::url($image->image_path) }}')">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Property Details -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ $property->title }}</h1>
                        <p class="text-gray-400 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-emerald-400"></i>
                            {{ $property->location }}
                        </p>
                    </div>

                    <!-- Price and Status -->
                    <div class="bg-gray-700/50 rounded-xl p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Status</span>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                {{ $property->status === 'available' ? 'bg-emerald-500/20 text-emerald-400' : 
                                   ($property->status === 'pending' ? 'bg-yellow-500/20 text-yellow-400' : 
                                   'bg-red-500/20 text-red-400') }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>
                        @if($property->purchase_price)
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Purchase Price</span>
                            <span class="text-2xl font-bold text-emerald-400">{{ $property->formatted_purchase_price }}</span>
                        </div>
                        @endif
                        @if($property->rental_price)
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Rental Price</span>
                            <span class="text-2xl font-bold text-emerald-400">{{ $property->formatted_rental_price }}</span>
                        </div>
                        @endif
                        @if($property->booking_price)
                        <div class="flex items-center justify-between">
                            <span class="text-gray-300">Booking Price</span>
                            <span class="text-2xl font-bold text-emerald-400">{{ $property->formatted_booking_price }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Property Features -->
                    <div class="grid grid-cols-2 gap-4">
                        @if($property->bedrooms)
                        <div class="bg-gray-700/50 p-4 rounded-xl">
                            <div class="flex items-center text-gray-300">
                                <i class="fas fa-bed mr-2 text-emerald-400"></i>
                                <span>{{ $property->bedrooms }} Bedrooms</span>
                            </div>
                        </div>
                        @endif
                        
                        @if($property->bathrooms)
                        <div class="bg-gray-700/50 p-4 rounded-xl">
                            <div class="flex items-center text-gray-300">
                                <i class="fas fa-bath mr-2 text-emerald-400"></i>
                                <span>{{ $property->bathrooms }} Bathrooms</span>
                            </div>
                        </div>
                        @endif
                        
                        @if($property->area)
                        <div class="bg-gray-700/50 p-4 rounded-xl">
                            <div class="flex items-center text-gray-300">
                                <i class="fas fa-ruler-combined mr-2 text-emerald-400"></i>
                                <span>{{ $property->formatted_area }}</span>
                            </div>
                        </div>
                        @endif
                        
                        @if($property->parking)
                        <div class="bg-gray-700/50 p-4 rounded-xl">
                            <div class="flex items-center text-gray-300">
                                <i class="fas fa-parking mr-2 text-emerald-400"></i>
                                <span>{{ $property->parking }} Parking</span>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="bg-gray-700/50 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Description</h3>
                        <p class="text-gray-300">{{ $property->description }}</p>
                    </div>

                    <!-- Statistics -->
                    <div class="flex items-center space-x-4 text-sm text-gray-400">
                        <span class="flex items-center">
                            <i class="fas fa-eye mr-1"></i>
                            {{ $propertyStats['total_views'] }} views
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-heart mr-1"></i>
                            {{ $propertyStats['favorite_count'] }} favorites
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-4">
                        @auth
                            @if($property->status === 'available')
                                <a href="{{ route('orders.create', ['property' => $property, 'type' => $property->listing_type]) }}" 
                                   class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-xl font-medium text-sm inline-flex items-center justify-center transition-colors">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Create Order
                                </a>
                            @endif
                            <form action="{{ route('properties.favorite', $property) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" 
                                        class="w-full bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-400 px-6 py-3 rounded-xl font-medium text-sm inline-flex items-center justify-center transition-colors border border-yellow-500/30">
                                    <i class="fas fa-heart mr-2"></i>
                                    {{ auth()->user()->favorites()->where('properties.id', $property->id)->exists() ? 'Remove from Favorites' : 'Add to Favorites' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" 
                               class="flex-1 bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-medium text-sm inline-flex items-center justify-center transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login to Place Order
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Property History -->
            @if($property->transactions->isNotEmpty())
            <div class="border-t border-gray-700 p-8">
                <h3 class="text-xl font-semibold text-white mb-6">Property History</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach($property->transactions()->latest()->get() as $transaction)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        {{ $transaction->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        {{ ucfirst($transaction->order->type) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $transaction->status === 'completed' ? 'bg-emerald-500/20 text-emerald-400' : 
                                               ($transaction->status === 'pending' ? 'bg-yellow-500/20 text-yellow-400' : 
                                               'bg-red-500/20 text-red-400') }}">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-400">
                                        {{ number_format($transaction->amount, 2) }} ETH
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Fullscreen Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 hidden">
    <button type="button" onclick="closeFullscreen()" class="absolute top-4 right-4 text-white hover:text-gray-300">
        <i class="fas fa-times text-2xl"></i>
    </button>
    <img id="fullscreenImage" src="" alt="Fullscreen view" class="max-h-screen max-w-full p-4">
</div>

@push('styles')
<style>
    .active-thumbnail {
        border: 2px solid #10B981;
    }
</style>
@endpush

@push('scripts')
<script>
    function changeMainImage(src) {
        document.getElementById('mainImage').src = src;
        
        // Update active thumbnail
        const thumbnails = document.querySelectorAll('.grid-cols-5 img');
        thumbnails.forEach(thumb => {
            if (thumb.src === src) {
                thumb.classList.add('active-thumbnail');
            } else {
                thumb.classList.remove('active-thumbnail');
            }
        });
    }

    function openFullscreen(src) {
        document.getElementById('fullscreenImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
    }

    function closeFullscreen() {
        document.getElementById('imageModal').classList.add('hidden');
    }
</script>
@endpush
@endsection 
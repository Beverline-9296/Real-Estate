@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-gray-900 to-gray-800 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ session('property_view_source') === 'properties.show_prodashboard' ? route('properties.prodashboard') : route('welcome') }}" 
               class="inline-flex items-center text-emerald-400 hover:text-emerald-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to {{ session('property_view_source') === 'properties.show_prodashboard' ? 'Properties' : 'Home' }}
            </a>
        </div>

        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl overflow-hidden border border-gray-700">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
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
                            {{ $propertyStats['total_views'] ?? 0 }} views
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-heart mr-1"></i>
                            {{ $propertyStats['favorite_count'] ?? 0 }} favorites
                        </span>
                    </div>

                    <!-- Property Images Grid -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($property->images as $image)
                            <div class="relative group aspect-[4/3] overflow-hidden rounded-xl">
                                <img src="{{ Storage::url($image->image_path) }}" 
                                     alt="{{ $property->title }}"
                                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300"
                                     onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button onclick="openFullscreen('{{ Storage::url($image->image_path) }}')"
                                            class="absolute top-4 right-4 bg-black/50 hover:bg-black/70 p-2 rounded-lg text-white">
                                        <i class="fas fa-expand"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full flex items-center justify-center p-8 bg-gray-800/50 rounded-xl">
                                <div class="text-center text-gray-400">
                                    <i class="fas fa-image text-4xl mb-2"></i>
                                    <p>No images available</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-4">
                        @auth
                            @if(!auth()->user()->is_admin)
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
                            @endif
                        @else
                            <a href="{{ route('login') }}" 
                               class="flex-1 bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-medium text-sm inline-flex items-center justify-center transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login to Place Order
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Fullscreen Modal -->
                <div id="imageModal" class="fixed inset-0 bg-black/90 hidden z-50 flex items-center justify-center" onclick="closeFullscreen()">
                    <img id="modalImage" class="max-w-[90vw] max-h-[90vh] object-contain" src="" alt="Fullscreen image">
                    <button onclick="closeFullscreen()" class="absolute top-4 right-4 text-white bg-black/50 hover:bg-black/70 p-2 rounded-lg">
                        <i class="fas fa-times"></i>
                    </button>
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

    @push('scripts')
    <script>
        function openFullscreen(imageUrl) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageUrl;
            modal.classList.remove('hidden');
        }

        function closeFullscreen() {
            const modal = document.getElementById('imageModal');
            modal.classList.add('hidden');
        }

        // Close modal when clicking outside the image
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeFullscreen();
            }
        });

        // Handle keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFullscreen();
            }
        });
    </script>
    @endpush
@endsection 
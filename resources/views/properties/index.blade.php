@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <!-- Dashboard Header -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 sm:gap-8 mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-100 text-center sm:text-left">Properties Dashboard</h1>
        @auth
            <a href="{{ route('properties.create') }}" class="w-full sm:w-auto bg-emerald-500 hover:bg-emerald-600 px-6 py-2 rounded-lg font-medium text-center">
                <i class="fas fa-plus mr-2"></i>List New Property
            </a>
        @else
            <a href="{{ route('login') }}" class="w-full sm:w-auto bg-emerald-500 hover:bg-emerald-600 px-6 py-2 rounded-lg font-medium text-center">
                <i class="fas fa-sign-in-alt mr-2"></i>Login to List Property
            </a>
        @endauth
    </div>

    <!-- Property Type Filter Buttons -->
    <div class="mb-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 justify-center">
                <a href="{{ route('properties.index', ['type' => 'rental']) }}" 
                   class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                    <i class="fas fa-home mr-2"></i>
                    Rental Properties
                </a>
                <a href="{{ route('properties.index', ['type' => 'purchase']) }}" 
                   class="w-full sm:w-auto px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                    <i class="fas fa-key mr-2"></i>
                    Properties for Purchase
                </a>
                <a href="{{ route('properties.index', ['type' => 'short-term']) }}" 
                   class="w-full sm:w-auto px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition flex items-center justify-center">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Short-term Rentals
                </a>
                <a href="{{ route('properties.index') }}" 
                   class="w-full sm:w-auto px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition flex items-center justify-center">
                    <i class="fas fa-list mr-2"></i>
                    All Properties
                </a>
            </div>
        </div>
    </div>

    <!-- Active Filters -->
    @if(request()->hasAny(['listing_type', 'type', 'status']))
        <div class="bg-gray-700/50 rounded-lg p-4 mb-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <h3 class="text-lg font-semibold text-gray-300">Active Filters</h3>
                <a href="{{ route('properties.index') }}" class="text-emerald-400 hover:text-emerald-300 text-sm">
                    Clear All
                </a>
            </div>
            <div class="flex flex-wrap gap-2 mt-4 justify-center sm:justify-start">
                @if(request('listing_type'))
                    <span class="px-3 py-1 bg-gray-600 rounded-full text-sm text-gray-300">
                        {{ ucfirst(request('listing_type')) }}
                    </span>
                @endif
                @if(request('type'))
                    <span class="px-3 py-1 bg-gray-600 rounded-full text-sm text-gray-300">
                        {{ ucfirst(request('type')) }}
                    </span>
                @endif
                @if(request('status'))
                    <span class="px-3 py-1 bg-gray-600 rounded-full text-sm text-gray-300">
                        {{ ucfirst(request('status')) }}
                    </span>
                @endif
            </div>
        </div>
    @endif

    <!-- Properties Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @forelse ($properties as $property)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-transform hover:-translate-y-1">
                <!-- Image Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1 p-1">
                    <!-- Primary Image -->
                    <div class="relative group col-span-2 row-span-2 aspect-[4/3]">
                        <img src="{{ $property->primary_image }}" 
                             alt="{{ $property->title }}" 
                             class="w-full h-full object-cover rounded-lg">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-lg"></div>
                    </div>

                    <!-- Secondary Images -->
                    @foreach($property->secondary_images as $index => $image)
                        @if($index < 2) {{-- Show only first 2 secondary images on mobile --}}
                            <div class="relative group aspect-square hidden sm:block">
                                <img src="{{ $image }}" 
                                     alt="{{ $property->title }} - Image {{ $index + 2 }}"
                                     class="w-full h-full object-cover rounded-lg">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-lg"></div>
                            </div>
                        @endif
                    @endforeach

                    @if(count($property->secondary_images) > 2)
                        <div class="relative group aspect-square hidden sm:flex items-center justify-center bg-gray-700/50 rounded-lg">
                            <span class="text-white text-sm">+{{ count($property->secondary_images) - 2 }} more</span>
                        </div>
                    @endif
                </div>

                <!-- Property Details -->
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-100 mb-2">{{ $property->title }}</h3>
                    <p class="text-gray-400 mb-4 text-sm sm:text-base line-clamp-2">{{ $property->description }}</p>
                    
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-0 mb-4">
                        <div class="flex items-center text-gray-400 text-sm">
                            <i class="fas fa-map-marker-alt text-emerald-400 mr-2"></i>
                            {{ $property->location }}
                        </div>
                        <span class="text-emerald-400 font-semibold">{{ $property->formatted_purchase_price }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-4 text-sm text-gray-400">
                        <div class="flex items-center">
                            <i class="fas fa-bed text-emerald-400 mr-2"></i>
                            {{ $property->bedrooms }} Beds
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-bath text-emerald-400 mr-2"></i>
                            {{ $property->bathrooms }} Baths
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-ruler-combined text-emerald-400 mr-2"></i>
                            {{ $property->formatted_area }}
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-car text-emerald-400 mr-2"></i>
                            {{ $property->parking }} Parking
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs {{ $property->status === 'available' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                            {{ ucfirst($property->status) }}
                        </span>
                        <a href="{{ route('properties.show', $property) }}" 
                           class="w-full sm:w-auto text-center sm:text-left px-4 py-2 sm:px-0 sm:py-0 bg-emerald-500/10 sm:bg-transparent text-emerald-400 rounded-lg sm:rounded-none hover:bg-emerald-500/20 sm:hover:bg-transparent sm:hover:text-emerald-300 transition-colors">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-400">
                    <i class="fas fa-home text-4xl mb-4"></i>
                    <p class="text-lg">No properties found</p>
                </div>
            </div>
        @endforelse
    </div>

    @if($properties->hasPages())
        <div class="mt-8">
            {{ $properties->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize hover animations for larger screens only
    if (window.innerWidth >= 640) {
        const hoverElements = document.querySelectorAll('.hover-scale');
        hoverElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                el.style.transform = 'translateY(-5px) scale(1.02)';
                el.style.boxShadow = '0 25px 50px -12px rgba(0, 0, 0, 0.25)';
            });
            el.addEventListener('mouseleave', () => {
                el.style.transform = 'none';
                el.style.boxShadow = 'none';
            });
        });
    }
});
</script>
@endpush
@endsection

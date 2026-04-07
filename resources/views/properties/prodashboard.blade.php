@extends('layouts.app')

@section('content')
@php
use Illuminate\Support\Str;
@endphp

<style>
    .gradient-text {
        background: linear-gradient(45deg, #10B981, #3B82F6);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hover-scale {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .hover-scale:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .fade-in.active {
        opacity: 1;
        transform: translateY(0);
    }

    .property-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .property-card:hover {
        border-color: rgba(16, 185, 129, 0.5);
        box-shadow: 0 0 30px rgba(16, 185, 129, 0.1);
    }

    .filter-button {
        position: relative;
        overflow: hidden;
    }

    .filter-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transition: 0.5s;
    }

    .filter-button:hover::before {
        left: 100%;
    }
</style>

<div class="bg-gradient-to-b from-gray-900 to-gray-800 py-20">
    <div class="container mx-auto px-6">
        <h2 class="text-5xl font-bold mb-4 text-center fade-in">
            Discover Your <span class="gradient-text">Perfect Property</span>
        </h2>
        <p class="text-gray-400 text-center mb-16 max-w-2xl mx-auto fade-in">
            Explore our curated collection of properties, from luxurious rentals to premium purchases.
        </p>
        
        <!-- Property Type Filter Buttons -->
        <div class="flex flex-wrap gap-4 mb-8">
            <a href="{{ route('properties.prodashboard') }}" 
               class="px-6 py-2 rounded-full {{ !$type ? 'bg-emerald-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }} transition-colors duration-200">
                All Properties
            </a>
            <a href="{{ route('properties.prodashboard', ['type' => 'rental']) }}" 
               class="px-6 py-2 rounded-full {{ $type === 'rental' ? 'bg-emerald-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }} transition-colors duration-200">
                Rental Properties
            </a>
            <a href="{{ route('properties.prodashboard', ['type' => 'purchase']) }}" 
               class="px-6 py-2 rounded-full {{ $type === 'purchase' ? 'bg-emerald-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }} transition-colors duration-200">
                Properties for Sale
            </a>
            <a href="{{ route('properties.prodashboard', ['type' => 'short-term']) }}" 
               class="px-6 py-2 rounded-full {{ $type === 'short-term' ? 'bg-emerald-500 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }} transition-colors duration-200">
                Short-term Rentals
            </a>
        </div>

        @if($type)
            <div class="mb-8">
                <div class="flex items-center gap-2 text-gray-300">
                    <span>Showing:</span>
                    <span class="font-semibold">
                        @switch($type)
                            @case('rental')
                                Rental Properties
                                @break
                            @case('purchase')
                                Properties for Sale
                                @break
                            @case('short-term')
                                Short-term Rentals
                                @break
                        @endswitch
                    </span>
                </div>
            </div>
        @endif

        <!-- Active Filters -->
        @if(request()->has('type'))
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl p-6 mb-12 border border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-300">Active Filters</h3>
                    <a href="{{ route('properties.prodashboard') }}" 
                       class="text-emerald-400 hover:text-emerald-300 text-sm flex items-center">
                        <i class="fas fa-times-circle mr-2"></i>
                        Clear All
                    </a>
                </div>
                <div class="flex flex-wrap gap-3 mt-4">
                    <span class="px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-full text-sm border border-emerald-500/30">
                        {{ ucfirst(request('type')) }}
                    </span>
                </div>
            </div>
        @endif

        <!-- Properties Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($properties as $property)
                <div class="bg-gray-800 rounded-xl overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="relative">
                        <!-- Primary Image -->
                        <img src="{{ $property->primary_image_url }}" 
                             alt="{{ $property->title }}"
                             class="w-full h-64 object-cover">

                        <!-- Status Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-emerald-500 text-white px-3 py-1 rounded-full text-sm">
                                Available
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-white mb-2">{{ $property->title }}</h3>
                        <p class="text-gray-400 text-sm mb-4">{{ Str::limit($property->description, 100) }}</p>

                        <!-- Property Details -->
                        <div class="flex items-center gap-6 mb-4 text-gray-400">
                            <span class="flex items-center">
                                <i class="fas fa-bed mr-2"></i>
                                {{ $property->bedrooms }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-bath mr-2"></i>
                                {{ $property->bathrooms }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-ruler-combined mr-2"></i>
                                {{ number_format($property->area, 2) }} m²
                            </span>
                        </div>

                        <!-- Price and Action -->
                        <div class="flex items-center justify-between">
                            <div class="text-emerald-400 font-bold text-xl">
                                ETH {{ number_format($property->purchase_price, 2) }}
                            </div>
                            <a href="{{ route('properties.show', $property) }}" 
                               class="inline-flex items-center bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg transition-colors">
                                View Details
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16">
                    <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl p-8 border border-gray-700">
                        <i class="fas fa-search text-4xl text-gray-500 mb-4"></i>
                        <p class="text-xl text-gray-400 mb-2">No properties found</p>
                        <p class="text-gray-500">Try adjusting your search criteria</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($properties->hasPages())
            <div class="mt-16">
                {{ $properties->links() }}
            </div>
        @endif

        <!-- View All Properties Button -->
        <div class="text-center mt-12">
            <a href="{{ route('properties.prodashboard') }}" 
               class="inline-flex items-center bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-3 rounded-full text-lg font-medium transition-colors">
                View All Properties
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Add fade-in animation to elements
    document.addEventListener('DOMContentLoaded', function() {
        const fadeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        });

        fadeElements.forEach(element => observer.observe(element));
    });
</script>
@endpush
@endsection 
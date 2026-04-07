@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <!-- Dashboard Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-100">My Properties Dashboard</h1>
        <a href="{{ route('properties.create') }}" class="bg-emerald-500 hover:bg-emerald-600 px-6 py-2 rounded-lg font-medium">
            <i class="fas fa-plus mr-2"></i>List New Property
        </a>
    </div>

    <!-- Property Type Navigation -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <!-- Renting Properties -->
        <a href="{{ route('properties.dashboard', ['listing_type' => 'rental']) }}" 
           class="bg-gray-800 hover:bg-gray-700 p-6 rounded-xl transition-all duration-300 hover-scale group">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-emerald-400 group-hover:text-emerald-300">My Rental Properties</h3>
                <i class="fas fa-home text-2xl text-emerald-400 group-hover:text-emerald-300"></i>
            </div>
            <p class="text-gray-400 text-sm mb-4">Manage your rental properties and view rental history.</p>
            <div class="flex items-center text-emerald-400 text-sm">
                <span>View Rentals</span>
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </div>
        </a>

        <!-- Purchasing Properties -->
        <a href="{{ route('properties.dashboard', ['listing_type' => 'purchase']) }}" 
           class="bg-gray-800 hover:bg-gray-700 p-6 rounded-xl transition-all duration-300 hover-scale group">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-blue-400 group-hover:text-blue-300">My Properties for Sale</h3>
                <i class="fas fa-key text-2xl text-blue-400 group-hover:text-blue-300"></i>
            </div>
            <p class="text-gray-400 text-sm mb-4">Track your property sales and purchase transactions.</p>
            <div class="flex items-center text-blue-400 text-sm">
                <span>View Sales</span>
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </div>
        </a>

        <!-- Booking Properties -->
        <a href="{{ route('properties.dashboard', ['listing_type' => 'booking']) }}" 
           class="bg-gray-800 hover:bg-gray-700 p-6 rounded-xl transition-all duration-300 hover-scale group">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-purple-400 group-hover:text-purple-300">My Booking Properties</h3>
                <i class="fas fa-calendar-check text-2xl text-purple-400 group-hover:text-purple-300"></i>
            </div>
            <p class="text-gray-400 text-sm mb-4">Manage your short-term rental bookings and availability.</p>
            <div class="flex items-center text-purple-400 text-sm">
                <span>View Bookings</span>
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </div>
        </a>
    </div>

    <!-- Active Filters -->
    @if(request()->hasAny(['listing_type', 'type', 'status']))
        <div class="bg-gray-700/50 rounded-lg p-4 mb-8">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-300">Active Filters</h3>
                <a href="{{ route('properties.dashboard') }}" class="text-emerald-400 hover:text-emerald-300 text-sm">
                    Clear All
                </a>
            </div>
            <div class="flex flex-wrap gap-2 mt-4">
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
    <div class="grid md:grid-cols-3 gap-8">
        @forelse ($properties as $property)
            <div class="bg-gray-700/50 p-6 rounded-xl hover-scale">
                <img src="{{ Storage::url($property->image) }}" alt="{{ $property->title }}" 
                     class="w-full h-48 object-cover rounded-lg mb-4" loading="lazy">
                <h3 class="text-xl font-semibold mb-2">{{ $property->title }}</h3>
                <p class="text-gray-400 mb-2">{{ $property->location }}</p>
                <p class="text-emerald-400 mb-2">{{ $property->price }} ETH</p>
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                        {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                           ($property->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                           'bg-red-100 text-red-800') }}">
                        {{ ucfirst($property->status) }}
                    </span>
                    <span class="text-gray-400 text-sm">{{ $property->type ?? 'Sale' }}</span>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('properties.show', $property) }}" 
                       class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg font-medium text-sm inline-block">
                        View Details
                    </a>
                    <a href="{{ route('properties.edit', $property) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded-lg font-medium text-sm inline-block">
                        Edit Property
                    </a>
                    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg font-medium text-sm"
                                onclick="return confirm('Are you sure you want to delete this property?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center text-gray-400 py-12">
                <p class="text-xl mb-4">No properties found</p>
                <p class="text-sm">Try adjusting your filters or list a new property</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $properties->links() }}
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize hover animations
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
});
</script>
@endpush
@endsection 
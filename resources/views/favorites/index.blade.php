@extends('layouts.dashboard')

@section('content')
<div class="bg-gray-900">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-100">My Favorite Properties</h1>
    </div>

    @if($properties->isEmpty())
        <div class="bg-gray-800 p-8 rounded-xl text-center">
            <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <h2 class="text-xl font-semibold text-gray-400 mb-2">No favorites yet</h2>
            <p class="text-gray-500 mb-6">Browse properties and add some to your favorites.</p>
            <a href="{{ route('properties.prodashboard') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                Browse Properties
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
                <div class="bg-gray-800 rounded-xl overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="relative">
                        <img src="{{ Storage::url($property->primaryImage?->image_path ?? 'images/default-property.jpg') }}" alt="{{ $property->title }}" class="w-full h-48 object-cover">
                        <div class="absolute top-2 right-2">
                            <form action="{{ route('properties.unfavorite', $property) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-gray-100 mb-2">{{ $property->title }}</h3>
                        <p class="text-gray-400 mb-2">{{ $property->location }}</p>
                        <p class="text-emerald-400 font-bold mb-2">{{ $property->price }} ETH</p>
                        <p class="text-sm text-gray-500 mb-4">{{ ucfirst($property->type) }} • {{ ucfirst($property->listing_type) }}</p>
                        <div class="flex space-x-2">
                            <a href="{{ route('properties.show', $property) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                View Details
                            </a>
                            @if($property->status === 'available')
                                <a href="{{ route('orders.create', ['property' => $property, 'type' => $property->listing_type]) }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Order Now
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $properties->links() }}
        </div>
    @endif
</div>
@endsection 
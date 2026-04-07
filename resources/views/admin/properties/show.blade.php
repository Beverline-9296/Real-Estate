@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-100">Property Details</h1>
        <div class="flex space-x-4">
            <a href="{{ route('admin.properties.edit', $property) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                Edit Property
            </a>
            <a href="{{ route('admin.properties.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                Back to Properties
            </a>
        </div>
    </div>

    <div class="bg-gray-800 bg-opacity-80 rounded-xl p-6 shadow-lg backdrop-blur-md border border-gray-700/50">
        <!-- Property Images -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-emerald-400 border-b border-gray-700 pb-2 mb-4">Property Images</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($property->images as $image)
                    <div class="relative group">
                        <img src="{{ Storage::url($image->image_path) }}" 
                             alt="{{ $property->title }}" 
                             class="w-full h-48 object-cover rounded-lg">
                        <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button onclick="viewFullImage('{{ Storage::url($image->image_path) }}')"
                                    class="bg-white text-gray-800 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                                View Full Size
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Basic Information -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-emerald-400 border-b border-gray-700 pb-2 mb-4">Basic Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-400">Title</p>
                    <p class="text-gray-100 text-lg">{{ $property->title }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Location</p>
                    <p class="text-gray-100 text-lg">{{ $property->location }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Status</p>
                    <p class="text-gray-100 text-lg capitalize">{{ $property->status }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Price</p>
                    <p class="text-gray-100 text-lg">{{ $property->price }} ETH</p>
                </div>
            </div>
        </div>

        <!-- Property Features -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-emerald-400 border-b border-gray-700 pb-2 mb-4">Property Features</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-gray-700 p-4 rounded-lg">
                    <p class="text-gray-400">Bedrooms</p>
                    <p class="text-gray-100 text-lg">{{ $property->bedrooms }}</p>
                </div>
                <div class="bg-gray-700 p-4 rounded-lg">
                    <p class="text-gray-400">Bathrooms</p>
                    <p class="text-gray-100 text-lg">{{ $property->bathrooms }}</p>
                </div>
                <div class="bg-gray-700 p-4 rounded-lg">
                    <p class="text-gray-400">Area</p>
                    <p class="text-gray-100 text-lg">{{ $property->area }} sq ft</p>
                </div>
                <div class="bg-gray-700 p-4 rounded-lg">
                    <p class="text-gray-400">Parking</p>
                    <p class="text-gray-100 text-lg">{{ $property->parking }}</p>
                </div>
            </div>
        </div>

        <!-- Property Description -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-emerald-400 border-b border-gray-700 pb-2 mb-4">Description</h2>
            <p class="text-gray-300">{{ $property->description }}</p>
        </div>

        <!-- Property Statistics -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-emerald-400 border-b border-gray-700 pb-2 mb-4">Statistics</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-700 p-4 rounded-lg">
                    <p class="text-gray-400">Total Views</p>
                    <p class="text-gray-100 text-lg">{{ $propertyStats['total_views'] }}</p>
                </div>
                <div class="bg-gray-700 p-4 rounded-lg">
                    <p class="text-gray-400">Favorites</p>
                    <p class="text-gray-100 text-lg">{{ $propertyStats['favorite_count'] }}</p>
                </div>
            </div>
        </div>

        <!-- Property History -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-emerald-400 border-b border-gray-700 pb-2 mb-4">Property History</h2>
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
                        @foreach($property->transactions as $transaction)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    {{ $transaction->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300 capitalize">
                                    {{ $transaction->type }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300 capitalize">
                                    {{ $transaction->status }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                    {{ $transaction->amount }} ETH
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center">
    <div class="relative max-w-4xl w-full mx-4">
        <img id="modalImage" src="" alt="Full size image" class="w-full h-auto rounded-lg">
        <button onclick="closeFullImage()" 
                class="absolute top-4 right-4 text-white hover:text-gray-300">
            <i class="fas fa-times text-2xl"></i>
        </button>
    </div>
</div>

@push('scripts')
<script>
function viewFullImage(imageUrl) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    modalImage.src = imageUrl;
    modal.classList.remove('hidden');
}

function closeFullImage() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeFullImage();
    }
});
</script>
@endpush
@endsection 
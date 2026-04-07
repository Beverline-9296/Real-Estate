<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manage Properties') }}
            </h2>
            <a href="{{ route('admin.properties.create') }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Add New Property
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('success'))
                        <div x-data="{ show: true }" 
                             x-show="show" 
                             x-init="setTimeout(() => show = false, 5000)"
                             class="mb-6 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($properties as $property)
                            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-lg overflow-hidden">
                                <div class="relative h-48">
                                    <img src="{{ $property->primary_image_url }}" 
                                         alt="{{ $property->title }}"
                                         class="w-full h-full object-cover"
                                         loading="lazy"
                                         width="300"
                                         height="200"
                                         onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                    <div class="absolute top-2 right-2">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                                               ($property->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                               'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($property->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold mb-2">{{ $property->title }}</h3>
                                    <p class="text-gray-600 dark:text-gray-300 mb-2">
                                        <i class="fas fa-map-marker-alt mr-2"></i>{{ $property->location }}
                                    </p>
                                    <p class="text-gray-600 dark:text-gray-300 mb-4">
                                        <i class="fas fa-ethereum mr-2"></i>{{ number_format($property->price, 8) }} ETH
                                    </p>
                                    <div class="flex justify-between items-center">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.properties.show', $property) }}" 
                                               class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                                View Details
                                            </a>
                                            <a href="{{ route('admin.properties.edit', $property) }}" 
                                               class="px-3 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700 transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.properties.destroy', $property) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this property?');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 flex justify-center space-x-4">
                        @if($currentPage > 1)
                            <a href="{{ route('admin.properties.index', ['page' => $currentPage - 1]) }}" 
                               class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Previous
                            </a>
                        @endif

                        @if($nextProperty)
                            <a href="{{ route('admin.properties.index', ['page' => $currentPage + 1]) }}" 
                               class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                                Enter
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 
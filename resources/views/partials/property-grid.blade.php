<div class="grid md:grid-cols-3 gap-12">
    @forelse ($properties as $property)
        <div class="fade-in stagger-delay bg-gray-700/50 p-6 rounded-xl hover-scale">
            <div class="relative aspect-w-16 aspect-h-12 overflow-hidden rounded-lg">
                <img 
                    src="{{ Storage::url($property->image) }}" 
                    alt="{{ $property->title }}"
                    onerror="this.onerror=null; this.src='{{ asset('images/placeholder.svg') }}'"
                    class="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                    loading="lazy"
                >
            </div>
            <h3 class="text-xl font-semibold mb-2">{{ $property->title }}</h3>
            <p class="text-gray-400 mb-2">{{ $property->location }}</p>
            <p class="text-emerald-400 mb-2">{{ number_format($property->price, 8) }} ETH</p>
            <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-full text-sm font-semibold
                    {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                       ($property->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                       'bg-red-100 text-red-800') }}">
                    {{ ucfirst($property->status) }}
                </span>
                <span class="text-gray-400 text-sm">{{ $property->type ?? 'Sale' }}</span>
            </div>
            @auth
                <div class="flex items-center gap-2">
                    <form action="{{ route('properties.favorite', $property) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 px-4 py-2 rounded-lg font-medium text-sm">
                            {{ auth()->user()->favorites->contains($property) ? 'Unfavorite' : 'Favorite' }}
                        </button>
                    </form>
                    @if($property->status === 'available')
                        <a href="{{ route('orders.create', $property) }}" 
                           class="bg-emerald-500 hover:bg-emerald-600 px-4 py-2 rounded-lg font-medium text-sm inline-block">
                            Order Now
                        </a>
                    @endif
                </div>
            @else
                <a href="{{ route('login') }}" class="text-emerald-400 hover:text-emerald-500 text-sm">Login to place order</a>
            @endauth
        </div>
    @empty
        <div class="col-span-3 text-center text-gray-400 py-12">
            <p class="text-xl mb-4">No properties found</p>
            <p class="text-sm">Try adjusting your search criteria</p>
        </div>
    @endforelse
</div>

@if($properties->hasPages())
    <div class="col-span-3 mt-8">
        {{ $properties->links() }}
    </div>
@endif 
<div class="mt-12 text-center">{{ $properties->links() }}</div> 
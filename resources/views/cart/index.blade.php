@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Shopping Cart</h1>

    @if($cartItems->isEmpty())
        <div class="bg-gray-800 p-8 rounded-xl shadow-lg text-center">
            <p class="text-gray-400 mb-4">Your cart is empty.</p>
            <a href="{{ route('properties.index') }}" class="text-blue-400 hover:text-blue-300">Browse Properties</a>
        </div>
    @else
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
            <div class="space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-gray-700 p-4 rounded-lg flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <img src="{{ $item->property->image ? Storage::url($item->property->image) : asset('images/default-property.jpg') }}" 
                                 alt="{{ $item->property->title }}" 
                                 class="w-20 h-20 object-cover rounded-lg">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-100">{{ $item->property->title }}</h3>
                                <p class="text-gray-400">{{ $item->property->location }}</p>
                                <p class="text-sm text-gray-400">Type: {{ ucfirst($item->order_type) }}</p>
                                <p class="text-emerald-400">{{ number_format($item->total_amount, 8) }} ETH</p>
                            </div>
                        </div>
                        <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-between items-center">
                <div class="text-xl font-semibold text-gray-100">
                    Total: <span class="text-emerald-400">{{ number_format($total, 8) }} ETH</span>
                </div>
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg transition-colors">
                        Proceed to Checkout
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection 
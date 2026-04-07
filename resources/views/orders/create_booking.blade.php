@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Create Booking Order</h1>

    <div class="bg-gray-800 p-6 rounded-xl shadow-lg max-w-2xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-100 mb-2">{{ $property->title }}</h2>
            <p class="text-gray-400">{{ $property->location }}</p>
            <p class="text-emerald-400 text-lg mt-2">{{ number_format($property->price, 8) }} ETH</p>
        </div>

        <form action="{{ route('orders.store', $property) }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="type" value="booking">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-300 mb-2">Start Date</label>
                <input type="date" name="start_date" id="start_date" 
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-300 mb-2">End Date</label>
                <input type="date" name="end_date" id="end_date" 
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('properties.show', $property) }}" 
                   class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">
                    Create Booking
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
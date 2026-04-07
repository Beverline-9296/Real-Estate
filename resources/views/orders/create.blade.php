@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Create Booking for {{ $property->title }}</h1>

    <div class="bg-gray-800 bg-opacity-80 rounded-xl p-6 shadow-lg max-w-3xl mx-auto backdrop-blur-md border border-gray-700/50">
        <form action="{{ route('orders.store', $property) }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="booking">

            <div class="mb-6">
                <label for="start_date" class="block text-gray-300 font-medium mb-2">Start Date</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                       class="w-full p-3 bg-gray-700 rounded-lg border border-gray-600 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all"
                       required>
                @error('start_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="end_date" class="block text-gray-300 font-medium mb-2">End Date</label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}"
                       class="w-full p-3 bg-gray-700 rounded-lg border border-gray-600 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all"
                       required>
                @error('end_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-center gap-4">
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all hover:shadow-lg">
                    Submit Booking
                </button>
                <a href="{{ route('properties.show', $property) }}"
                   class="bg-transparent border border-gray-600 text-gray-300 px-6 py-3 rounded-lg hover:bg-gray-700 hover:text-gray-100 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
    .backdrop-blur-md {
        backdrop-filter: blur(10px);
    }
    input:focus {
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }
</style>
@endsection
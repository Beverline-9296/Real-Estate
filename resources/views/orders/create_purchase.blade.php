@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Submit Purchase Inquiry</h1>

    <div class="bg-gray-800 p-6 rounded-xl shadow-lg max-w-2xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-100 mb-2">{{ $property->title }}</h2>
            <p class="text-gray-400">{{ $property->location }}</p>
            <p class="text-emerald-400 text-lg mt-2">{{ number_format($property->purchase_price, 8) }} ETH</p>
        </div>

        <form action="{{ route('properties.inquiry.store', $property) }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Your Inquiry Message</label>
                <textarea name="message" id="message" rows="4" 
                          class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                          placeholder="Please provide details about your interest in this property, including any specific questions or requirements."></textarea>
                @error('message')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-gray-700 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-100 mb-2">Purchase Process</h3>
                <ol class="list-decimal list-inside text-gray-300 space-y-2">
                    <li>Submit your inquiry with details about your interest</li>
                    <li>Admin will review your inquiry and respond</li>
                    <li>If approved, you'll be able to proceed with the purchase</li>
                    <li>Complete the purchase using your wallet</li>
                </ol>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('properties.show', $property) }}" 
                   class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">
                    Submit Inquiry
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
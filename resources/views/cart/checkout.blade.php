<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="space-y-6">
                        <!-- Order Summary -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                            @foreach($cartItems as $item)
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg mb-4">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ Storage::url($item->property->image) }}" alt="{{ $item->property->title }}" class="w-20 h-20 object-cover rounded">
                                        <div>
                                            <h4 class="text-lg font-semibold">{{ $item->property->title }}</h4>
                                            <p class="text-gray-600 dark:text-gray-300">{{ $item->property->location }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                Type: {{ ucfirst($item->type) }}
                                                @if($item->type === 'booking')
                                                    <br>From: {{ $item->start_date->format('M d, Y') }}
                                                    <br>To: {{ $item->end_date->format('M d, Y') }}
                                                @elseif($item->type === 'rental')
                                                    <br>Duration: {{ $item->lease_duration }} months
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <p class="text-lg font-bold text-blue-600 dark:text-blue-400">
                                        {{ number_format($item->total_amount, 8) }} ETH
                                    </p>
                                </div>
                            @endforeach

                            <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-700">
                                <h4 class="text-xl font-semibold">Total Amount</h4>
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                    {{ number_format($total, 8) }} ETH
                                </p>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold mb-2">Terms and Conditions</h4>
                            <div class="prose dark:prose-invert max-w-none">
                                <p>By proceeding with this order, you agree to:</p>
                                <ul>
                                    <li>Pay the specified amount in ETH through our escrow system</li>
                                    <li>Review and sign all required documents provided by the admin</li>
                                    <li>Comply with the property's rules and regulations</li>
                                    <li>Accept that funds will be held in escrow until all conditions are met</li>
                                    <li>Understand that funds will be released to the admin only after both parties sign the agreement</li>
                                    <li>Acknowledge that funds will be refunded if the agreement is not met</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Checkout Form -->
                        <form action="{{ route('cart.process') }}" method="POST">
                            @csrf
                            <div class="flex justify-end space-x-4">
                                <a href="{{ route('cart.index') }}" 
                                   class="px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">
                                    Back to Cart
                                </a>
                                <button type="submit" 
                                        class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700">
                                    Place Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 
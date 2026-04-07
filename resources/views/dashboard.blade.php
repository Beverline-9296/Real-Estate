@extends('layouts.dashboard')

@section('content')
<div class="bg-gray-900">
    <!-- Dashboard Header -->
    <h1 class="text-3xl font-bold mb-8 text-gray-100">Welcome, {{ auth()->user()->name }}</h1>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Active Orders -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900">
                    <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-100">Active Orders</h3>
                    <p class="text-2xl font-bold text-blue-400">{{ $latestOrders->where('status', '!=', 'canceled')->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                    <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-100">Cart Items</h3>
                    <p class="text-2xl font-bold text-green-400">{{ $cartItemsCount }}</p>
                </div>
            </div>
        </div>

        <!-- Unread Messages -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900">
                    <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-100">Unread Messages</h3>
                    <p class="text-2xl font-bold text-purple-400">{{ $unreadMessagesCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Overview Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <!-- Recent Orders -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-semibold text-gray-100 mb-4">Recent Orders</h2>
            @forelse ($latestOrders as $order)
                <div class="bg-gray-700 p-4 rounded-lg mb-4">
                    <p class="text-gray-300">Property: {{ $order->property->title }}</p>
                    <p class="text-gray-400">Type: {{ ucfirst($order->order_type) }}</p>
                    <p class="text-emerald-400">Amount: {{ number_format($order->total_amount, 8) }} ETH</p>
                    <p class="text-gray-500">Status: {{ ucfirst($order->status) }}</p>
                    <div class="w-full bg-gray-600 rounded-full h-2.5 mt-2">
                        <div class="bg-emerald-500 h-2.5 rounded-full" 
                             style="width: {{ $order->status === 'payment_released' ? 100 : ($order->status === 'canceled' ? 0 : ($order->admin_signed ? 80 : ($order->customer_signed ? 60 : ($order->document ? 40 : 20)))) }}%">
                        </div>
                    </div>
                    @if ($order->status === 'pending')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="inline mt-2">
                            @csrf
                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Cancel</button>
                        </form>
                    @elseif ($order->status === 'document_sent' && !$order->customer_signed)
                        <form action="{{ route('orders.sign', $order) }}" method="POST" class="inline mt-2">
                            @csrf
                            <button type="submit" class="text-emerald-400 hover:text-emerald-300 text-sm">Sign Agreement</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-gray-400">No recent orders.</p>
            @endforelse
            <a href="{{ route('orders.index') }}" class="mt-4 inline-block text-blue-400 hover:text-blue-300">View All Orders</a>
        </div>

        <!-- Favorite Properties -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-semibold text-gray-100 mb-4">Favorite Properties</h2>
            @forelse ($favoriteProperties as $property)
                <div class="bg-gray-700 p-4 rounded-lg mb-4 flex items-center">
                    <img src="{{ Storage::url($property->image) }}" alt="{{ $property->title }}" class="w-20 h-20 object-cover rounded-lg mr-4">
                    <div>
                        <p class="text-gray-300">{{ $property->title }}</p>
                        <p class="text-emerald-400">{{ number_format($property->price, 8) }} ETH</p>
                        <p class="text-gray-500">{{ $property->location }}</p>
                        <form action="{{ route('properties.unfavorite', $property) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Remove</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-400">No favorite properties yet.</p>
            @endforelse
            <a href="{{ route('properties.index') }}" class="mt-4 inline-block text-blue-400 hover:text-blue-300">Browse Properties</a>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg mb-12">
        <h2 class="text-2xl font-semibold text-gray-100 mb-4">Recent Transactions</h2>
        @forelse ($recentTransactions as $transaction)
            <div class="bg-gray-700 p-4 rounded-lg mb-4">
                <p class="text-gray-300">Amount: {{ number_format($transaction->amount, 8) }} ETH</p>
                <p class="text-gray-400">Type: {{ ucfirst($transaction->type) }}</p>
                <p class="text-gray-500">Date: {{ $transaction->created_at->format('M d, Y H:i') }}</p>
                <p class="text-sm text-gray-400">Transaction Hash: {{ Str::limit($transaction->tx_hash, 20) }}</p>
            </div>
        @empty
            <p class="text-gray-400">No recent transactions.</p>
        @endforelse
        <a href="{{ route('transactions.index') }}" class="mt-4 inline-block text-blue-400 hover:text-blue-300">View All Transactions</a>
    </div>
</div>
@endsection
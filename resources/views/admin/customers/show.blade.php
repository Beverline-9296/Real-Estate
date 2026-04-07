@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Customer Details</h1>

    <div class="bg-gray-800 p-6 rounded-xl shadow-lg max-w-3xl mx-auto">
        <!-- Customer Information -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold text-emerald-400">Customer Information</h2>
                <div class="flex space-x-4">
                    @if ($user->is_blocked)
                        <form action="{{ route('admin.customers.unblock', $user) }}" method="POST" class="inline" onsubmit="return confirm('Unblock this user?');">
                            @csrf
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition-all">
                                Unblock Customer
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.customers.block', $user) }}" method="POST" class="inline" onsubmit="return confirm('Block this user?');">
                            @csrf
                            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg font-semibold transition-all">
                                Block Customer
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.customers.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition-all">
                            Delete Customer
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-400">Name</p>
                    <p class="text-lg font-medium text-gray-100">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Email</p>
                    <p class="text-lg font-medium text-gray-100">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Joined</p>
                    <p class="text-lg font-medium text-gray-100">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Status</p>
                    <p class="text-lg font-medium">
                        @if ($user->is_blocked)
                            <span class="text-red-500">Blocked</span>
                        @else
                            <span class="text-emerald-500">Active</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div>
            <h2 class="text-2xl font-semibold text-emerald-400 mb-6">Recent Orders</h2>
            @if ($user->orders->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Property</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($user->orders as $order)
                                <tr class="hover:bg-gray-750 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-100">{{ $order->property->title }}</div>
                                        <div class="text-sm text-gray-400">{{ $order->property->location }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-600 text-white">
                                            {{ ucfirst($order->order_type ?? $order->type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if ($order->status === 'pending') bg-yellow-600 text-white
                                            @elseif ($order->status === 'completed') bg-emerald-600 text-white
                                            @else bg-red-600 text-white @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">
                                        {{ number_format($order->total_amount, 8) }} ETH
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-400 text-center py-4">No orders found for this customer.</p>
            @endif
        </div>

        <!-- Navigation -->
        <div class="mt-8 flex justify-center">
            <a href="{{ route('admin.customers.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-gray-100 px-6 py-3 rounded-lg font-semibold transition-all">
                Back to Customers
            </a>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-100">Manage Orders</h1>
        <a href="{{ route('admin.dashboard') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-gray-100 px-6 py-3 rounded-lg font-semibold transition-all">
            Back to Dashboard
        </a>
    </div>

    <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Property</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-750 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">
                                #{{ $order->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-100">{{ $order->user->name }}</div>
                                <div class="text-sm text-gray-400">{{ $order->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-100">{{ $order->property->title }}</div>
                                <div class="text-sm text-gray-400">{{ $order->property->location }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-600 text-white">
                                    {{ ucfirst($order->order_type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-400">
                                {{ number_format($order->total_amount, 8) }} ETH
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if ($order->status === 'pending') bg-yellow-600 text-white
                                    @elseif ($order->status === 'approved') bg-blue-600 text-white
                                    @elseif ($order->status === 'customer_signed') bg-purple-600 text-white
                                    @elseif ($order->status === 'paid') bg-green-600 text-white
                                    @elseif ($order->status === 'payment_released') bg-emerald-600 text-white
                                    @else bg-red-600 text-white @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                {{ $order->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if ($order->status === 'pending')
                                    <div class="flex space-x-2">
                                        <form action="{{ route('admin.orders.approve', $order) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 px-3 py-1 rounded text-white text-sm">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.orders.reject', $order) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-white text-sm">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($order->status === 'approved' && $order->order_type === 'purchase' && !$order->document)
                                    <form action="{{ route('admin.orders.document', $order) }}" method="POST" enctype="multipart/form-data" class="inline">
                                        @csrf
                                        <div class="flex items-center space-x-2">
                                            <input type="file" name="document" accept=".pdf" class="text-sm text-gray-400">
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded text-white text-sm">
                                                Upload
                                            </button>
                                        </div>
                                    </form>
                                @elseif ($order->status === 'paid' && $order->customer_signed)
                                    <form action="{{ route('admin.orders.sign', $order) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 px-3 py-1 rounded text-white text-sm">
                                            Sign & Finalize
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-400">
                                No orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-6">Manage Orders</h1>
    <div class="bg-gray-800 rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Property</th>
                    <th class="p-4">Type</th>
                    <th class="p-4">Amount (ETH)</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t border-gray-700">
                        <td class="p-4">{{ $order->id }}</td>
                        <td class="p-4">{{ $order->user->name }}</td>
                        <td class="p-4">{{ $order->property->title }}</td>
                        <td class="p-4">{{ ucfirst($order->order_type) }}</td>
                        <td class="p-4">{{ $order->total_amount }}</td>
                        <td class="p-4">{{ ucfirst($order->status) }}</td>
                        <td class="p-4">
                            @if ($order->status === 'pending')
                                <div class="flex space-x-2 mb-2">
                                    <form action="{{ route('admin.orders.approve', $order) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-white">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.orders.reject', $order) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white">Reject</button>
                                    </form>
                                </div>
                                <form action="{{ route('admin.orders.document', $order) }}" method="POST" enctype="multipart/form-data" class="inline">
                                    @csrf
                                    <input type="file" name="document" class="bg-gray-700 p-2 rounded mr-2" required>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded">Upload</button>
                                </form>
                            @elseif ($order->status === 'customer_signed' && !$order->admin_signed)
                                <form action="{{ route('admin.orders.sign', $order) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 px-3 py-1 rounded">Sign Agreement</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-400">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection

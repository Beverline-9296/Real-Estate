@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Your Orders</h1>
    
    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif
    
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
        <table class="w-full text-gray-100">
            <thead>
                <tr class="border-b border-gray-700">
                    <th class="py-3 px-4 text-left">Property</th>
                    <th class="py-3 px-4 text-left">Type</th>
                    <th class="py-3 px-4 text-left">Amount (ETH)</th>
                    <th class="py-3 px-4 text-left">Status</th>
                    <th class="py-3 px-4 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b border-gray-700">
                        <td class="py-4 px-4">{{ $order->property->title }}</td>
                        <td class="py-4 px-4">{{ ucfirst($order->order_type) }}</td>
                        <td class="py-4 px-4">{{ number_format($order->total_amount, 8) }}</td>
                        <td class="py-4 px-4">{{ ucfirst($order->status) }}</td>
                        <td class="py-4 px-4">
                            @if ($order->status === 'approved' && $order->order_type === 'purchase' && $order->document)
                                <div class="flex space-x-2">
                                    <a href="{{ Storage::url($order->document) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white">View Document</a>
                                    <form action="{{ route('orders.sign', $order) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-white">Sign</button>
                                    </form>
                                </div>
                            @elseif ($order->status === 'approved')
                                <form id="payment-form-{{ $order->id }}" action="{{ route('orders.pay', $order) }}" method="POST">
                                    @csrf
                                    <button type="button" 
                                            class="pay-now-btn bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded text-white flex items-center"
                                            data-order-id="{{ $order->id }}"
                                            data-amount="{{ $order->total_amount }}"
                                            data-admin-address="{{ config('blockchain.admin_address') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                                            <path d="M12 4c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm4 10.5h-2.5V15h-3v-2.5H8v-3h2.5V7h3v2.5H16v3z"/>
                                        </svg>
                                        Pay with MetaMask
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@vite(['resources/js/payment.js'])
@endsection
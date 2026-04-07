
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-6">Transactions</h1>
    <div class="bg-gray-800 rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Order ID</th>
                    <th class="p-4">Transaction Hash</th>
                    <th class="p-4">Amount (ETH)</th>
                    <th class="p-4">Type</th>
                    <th class="p-4">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr class="border-t border-gray-700">
                        <td class="p-4">{{ $transaction->id }}</td>
                        <td class="p-4">{{ $transaction->order_id }}</td>
                        <td class="p-4">
                            <a href="https://sepolia.etherscan.io/tx/{{ $transaction->tx_hash }}" target="_blank" class="text-blue-400 hover:underline">
                                {{ Str::limit($transaction->tx_hash, 10) }}
                            </a>
                        </td>
                        <td class="p-4">{{ $transaction->amount }}</td>
                        <td class="p-4">{{ ucfirst($transaction->type) }}</td>
                        <td class="p-4">{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-400">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $transactions->links() }}</div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <!-- Transactions Table -->
    <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-100">All Transactions</h2>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-400">
                        <i class="fas fa-info-circle mr-1"></i>
                        Transaction records for all your property dealings
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left border-b border-gray-700">
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Transaction ID</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Property</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Type</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Amount (ETH)</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Status</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Date</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($transactions as $transaction)
                            <tr class="hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-300">
                                    #{{ $transaction->id }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <img src="{{ Storage::url($transaction->property->image) }}" 
                                             alt="{{ $transaction->property->title }}"
                                             class="w-10 h-10 rounded object-cover mr-3">
                                        <div>
                                            <div class="text-sm font-medium text-gray-200">
                                                {{ $transaction->property->title }}
                                            </div>
                                            <div class="text-sm text-gray-400">
                                                {{ $transaction->property->location }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-300">
                                    {{ ucfirst($transaction->type) }}
                                </td>
                                <td class="px-6 py-4 text-sm text-emerald-400 font-medium">
                                    {{ $transaction->amount }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                           'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-300">
                                    {{ $transaction->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('transactions.show', $transaction) }}" 
                                       class="text-blue-400 hover:text-blue-300 transition-colors">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="bg-gray-700/50 rounded-full p-4 mb-4">
                                            <i class="fas fa-exchange-alt text-4xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-xl font-semibold text-gray-300 mb-2">No Transactions Yet</h3>
                                        <p class="text-gray-400 mb-6">Start exploring properties and make your first transaction!</p>
                                        <a href="{{ route('properties.prodashboard') }}" 
                                           class="bg-emerald-500 hover:bg-emerald-600 px-6 py-2 rounded-lg font-medium transition-colors">
                                            Browse Properties
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="mt-6">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 
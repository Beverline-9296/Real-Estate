@extends('layouts.dashboard')

@section('content')
<div class="bg-gray-900">
    <h1 class="text-3xl font-bold mb-8 text-gray-100">Admin Dashboard</h1>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-xl font-semibold text-gray-300 mb-2">Total Properties</h2>
            <p class="text-3xl font-bold text-emerald-400">{{ $totalProperties }}</p>
        </div>

        <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-xl font-semibold text-gray-300 mb-2">Active Orders</h2>
            <p class="text-3xl font-bold text-emerald-400">{{ $activeOrders->count() }}</p>
        </div>

        <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-xl font-semibold text-gray-300 mb-2">Unread Messages</h2>
            <p class="text-3xl font-bold text-emerald-400">{{ $unreadMessages }}</p>
        </div>

        <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-xl font-semibold text-gray-300 mb-2">Total Users</h2>
            <p class="text-3xl font-bold text-emerald-400">{{ $totalUsers }}</p>
        </div>
    </div>

    <!-- Active Orders Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white mb-4">Active Orders</h2>
        <div class="bg-gray-700 rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-600">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Property</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-700 divide-y divide-gray-600">
                    @forelse ($activeOrders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">
                                #{{ $order->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">
                                {{ $order->user->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">
                                {{ $order->property->title }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order->status === 'pending') bg-yellow-200 text-yellow-800
                                    @elseif($order->status === 'processing') bg-blue-200 text-blue-800
                                    @elseif($order->status === 'confirmed') bg-green-200 text-green-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">
                                No active orders at the moment
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Property Management -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg mb-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-100">Property Management</h2>
            <a href="{{ route('admin.properties.create') }}" 
               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-300">
                Add New Property
            </a>
        </div>
        @if ($allProperties->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($allProperties as $property)
                    <div class="bg-gray-700 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-100">{{ $property->title }}</h3>
                        <p class="text-gray-400">{{ $property->location }}</p>
                        <p class="text-emerald-400">{{ $property->price }} ETH</p>
                        <p class="text-gray-500">{{ ucfirst($property->status) }}</p>
                        <div class="mt-2 flex space-x-2">
                            <a href="{{ route('admin.properties.show', $property) }}" 
                               class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded text-sm">
                                View Details
                            </a>
                            <a href="{{ route('admin.properties.edit', $property) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                Edit
                            </a>
                            <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $allProperties->links() }}</div>
        @else
            <p class="text-gray-400">No properties available. Add one now!</p>
        @endif
    </div>

    <!-- User Management -->
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg mb-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-100">User Management</h2>
            <a href="{{ route('admin.users.index') }}" 
               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-300">
                Manage All Users
            </a>
        </div>
        @if ($customers->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($customers as $customer)
                    <div class="bg-gray-700 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-gray-600 flex items-center justify-center">
                                    <span class="text-lg font-semibold text-gray-300">
                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-100">{{ $customer->name }}</h3>
                                <p class="text-gray-400">{{ $customer->email }}</p>
                                <p class="text-gray-500">
                                    {{ ucfirst($customer->role) }}
                                    {{ $customer->is_blocked ? '(Blocked)' : '' }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-2 flex space-x-2">
                            <a href="{{ route('admin.users.edit', $customer) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                View
                            </a>
                            @if (!$customer->is_blocked)
                                <form action="{{ route('admin.users.update', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Block this user?');">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="action" value="block">
                                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm">
                                        Block
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.update', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Unblock this user?');">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="action" value="unblock">
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                        Unblock
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.users.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $customers->links() }}</div>
        @else
            <p class="text-gray-400">No users available.</p>
        @endif
    </div>

    <!-- Recent Activity -->
    <div class="mt-12 bg-gray-800 p-6 rounded-xl shadow-lg">
        <h2 class="text-2xl font-semibold text-gray-100 mb-6">Recent Activity</h2>
        <div class="space-y-4">
            @if(isset($recentOrders) && $recentOrders->count() > 0)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-300 mb-4">Latest Orders</h3>
                    <div class="space-y-2">
                        @foreach($recentOrders as $order)
                            <div class="flex justify-between items-center p-3 bg-gray-700 rounded-lg">
                                <div>
                                    <p class="text-gray-200">{{ $order->property->title }}</p>
                                    <p class="text-sm text-gray-400">{{ $order->user->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-emerald-400">{{ number_format($order->total_amount, 8) }} ETH</p>
                                    <p class="text-sm text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(isset($recentTransactions) && $recentTransactions->count() > 0)
                <div>
                    <h3 class="text-lg font-semibold text-gray-300 mb-4">Latest Transactions</h3>
                    <div class="space-y-2">
                        @foreach($recentTransactions as $transaction)
                            <div class="flex justify-between items-center p-3 bg-gray-700 rounded-lg">
                                <div>
                                    <p class="text-gray-200">{{ $transaction->order->property->title }}</p>
                                    <p class="text-sm text-gray-400">{{ $transaction->order->user->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-emerald-400">{{ number_format($transaction->amount, 8) }} ETH</p>
                                    <p class="text-sm text-gray-400">{{ $transaction->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
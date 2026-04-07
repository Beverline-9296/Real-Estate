@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Manage Users</h1>

    <div class="bg-gray-800 p-6 rounded-xl shadow-lg">
        @if ($customers->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Orders</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach ($customers as $user)
                            <tr class="hover:bg-gray-750 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gray-600 flex items-center justify-center">
                                                <span class="text-lg font-semibold text-gray-300">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-100">{{ $user->name }}</div>
                                            <div class="text-sm text-gray-400">Joined {{ $user->created_at->format('M d, Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">{{ $user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($user->is_blocked)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-600 text-white">
                                            Blocked
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-600 text-white">
                                            Active
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $user->orders_count ?? 0 }} orders</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-3">
                                        <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                            View Details
                                        </a>
                                        @if ($user->is_blocked)
                                            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="inline" onsubmit="return confirm('Unblock this user?');">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="action" value="unblock">
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                                    Unblock
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="inline" onsubmit="return confirm('Block this user?');">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="action" value="block">
                                                <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                                    Block
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $customers->links() }}
            </div>
        @else
            <p class="text-gray-400 text-center py-6">No users found.</p>
        @endif
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('admin.dashboard') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-gray-100 px-6 py-3 rounded-lg font-semibold transition-colors">
            Back to Dashboard
        </a>
    </div>
</div>
@endsection

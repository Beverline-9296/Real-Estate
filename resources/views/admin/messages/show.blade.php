@extends('layouts.dashboard')

@section('content')
<div class="bg-gray-900 p-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Customers List -->
        <div class="bg-gray-800 rounded-lg p-4">
            <h2 class="text-xl font-semibold text-gray-100 mb-4">Customers</h2>
            <div class="space-y-2">
                @foreach($customers ?? [] as $c)
                    <a href="{{ route('admin.messages.show', $c) }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition-colors duration-200
                              {{ $user->id === $c->id ? 'bg-gray-700' : 'bg-gray-800' }}">
                        <div class="w-10 h-10 rounded-full bg-gray-600 flex items-center justify-center">
                            <span class="text-lg font-semibold text-gray-300">
                                {{ strtoupper(substr($c->name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="ml-3">
                            <p class="text-gray-200 font-medium">{{ $c->name }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Chat Area -->
        <div class="md:col-span-3 bg-gray-800 rounded-lg flex flex-col h-[calc(100vh-12rem)]">
            <!-- Chat Header -->
            <div class="p-4 border-b border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-600 flex items-center justify-center">
                        <span class="text-lg font-semibold text-gray-300">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-gray-100">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-400">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messages-container">
                @foreach($messages as $message)
                    <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[70%] {{ $message->sender_id === auth()->id() ? 'bg-emerald-600' : 'bg-gray-700' }} rounded-lg p-3">
                            <p class="text-gray-200">{{ $message->content }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $message->created_at->format('M j, Y g:i A') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Message Input -->
            <div class="p-4 border-t border-gray-700">
                <form action="{{ route('admin.messages.send', $user) }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" 
                           name="content" 
                           class="flex-1 bg-gray-700 text-gray-200 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500" 
                           placeholder="Type your message..."
                           required>
                    <button type="submit" 
                            class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors duration-200">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messages-container');
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
});
</script>
@endsection

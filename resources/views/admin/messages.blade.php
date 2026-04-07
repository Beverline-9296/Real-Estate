@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-100">Message Management</h1>

    @if(session('success'))
        <div class="mb-8 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-8 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gray-800 rounded-xl shadow-lg p-6">
        @if($messages->isEmpty())
            <p class="text-gray-400 text-center py-8">No messages to display.</p>
        @else
            <div class="space-y-6">
                @foreach($messages as $message)
                    <div class="bg-gray-700 p-6 rounded-lg">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-100">{{ $message->subject }}</h3>
                                <p class="text-sm text-gray-400">From: {{ $message->sender->name }}</p>
                                <p class="text-sm text-gray-400">To: {{ $message->receiver->name }}</p>
                                <p class="text-sm text-gray-400">{{ $message->created_at->format('M d, Y H:i') }}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                @if(!$message->is_read)
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-sm">New</span>
                                @endif
                                @if($message->is_admin_reply)
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Admin Reply</span>
                                @endif
                            </div>
                        </div>

                        <p class="text-gray-300 mb-6">{{ $message->content }}</p>

                        @if(!$message->is_admin_reply)
                            <form action="{{ route('admin.messages.reply') }}" method="POST" class="mt-4">
                                @csrf
                                <input type="hidden" name="message_id" value="{{ $message->id }}">
                                <div class="space-y-4">
                                    <div>
                                        <label for="reply_content" class="block text-sm font-medium text-gray-300 mb-2">Reply</label>
                                        <textarea name="content" id="reply_content" rows="3" required
                                                  class="w-full bg-white border border-gray-300 rounded-lg px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                                  placeholder="Type your reply...">{{ old('content') }}</textarea>
                                    </div>
                                    <button type="submit" 
                                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg transition-colors">
                                        Send Reply
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
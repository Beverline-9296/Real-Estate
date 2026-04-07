@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <div class="flex items-center justify-center mb-4">
        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">
            Admin Message Center
        </h1>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-emerald-900/50 border border-emerald-500/50 text-emerald-400 px-3 py-2 rounded-lg relative transform transition-all duration-300 hover:scale-[1.02]" role="alert">
            <span class="block sm:inline text-sm">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 bg-red-900/50 border border-red-500/50 text-red-400 px-3 py-2 rounded-lg relative transform transition-all duration-300 hover:scale-[1.02]" role="alert">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Message List -->
        <div class="lg:col-span-8">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-lg p-4 border border-gray-700/50">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-100">Customer Messages</h2>
                    <div class="px-3 py-1 bg-gray-700/50 rounded-lg text-sm text-gray-300">
                        {{ $messages->total() }} Messages
                    </div>
                </div>
                
                @if($messages->isEmpty())
                    <div class="flex flex-col items-center justify-center py-8 text-gray-400">
                        <svg class="w-12 h-12 mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <p class="text-base font-medium mb-1">No messages yet</p>
                        <p class="text-sm text-gray-500">Customer inquiries will appear here</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($messages as $message)
                            <div class="group bg-gray-700/50 backdrop-blur-sm p-4 rounded-lg border border-gray-600/50 transform transition-all duration-300 hover:scale-[1.01] hover:bg-gray-700/70 {{ !$message->is_read ? 'border-l-4 border-emerald-500' : '' }}">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-2">
                                    <div class="flex-1">
                                        <h3 class="text-base font-semibold text-gray-100 group-hover:text-emerald-400 transition-colors">
                                            {{ $message->subject }}
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-2 mt-1">
                                            <span class="text-xs text-gray-400">From: {{ $message->sender->name }}</span>
                                            <span class="text-xs text-gray-400">{{ $message->created_at->format('M d, Y H:i') }}</span>
                                            @if(!$message->is_admin_reply)
                                                <span class="text-xs px-2 py-0.5 bg-blue-500/20 text-blue-400 rounded-full">Customer Message</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if(!$message->is_read)
                                        <form action="{{ route('admin.messages.read', $message) }}" method="POST" class="shrink-0">
                                            @csrf
                                            <button type="submit" class="text-xs px-3 py-1.5 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30 transition-colors">
                                                Mark as Read
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs px-3 py-1.5 bg-gray-600/20 text-gray-400 rounded-lg">Read</span>
                                    @endif
                                </div>
                                
                                <div class="text-gray-300 mb-3 text-sm leading-relaxed line-clamp-2 group-hover:line-clamp-none transition-all duration-300">
                                    {{ $message->content }}
                                </div>

                                @if(!$message->is_admin_reply)
                                    <form action="{{ route('admin.messages.reply') }}" method="POST" class="mt-3 pt-3 border-t border-gray-600/50">
                                        @csrf
                                        <input type="hidden" name="message_id" value="{{ $message->id }}">
                                        <div class="space-y-3">
                                            <div>
                                                <label for="reply_content" class="block text-xs font-medium text-gray-300 mb-1">Reply to Customer</label>
                                                <textarea name="content" id="reply_content" rows="2" required
                                                    class="w-full bg-gray-800/50 border border-gray-600/50 rounded-lg px-3 py-2 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-300"
                                                    placeholder="Type your reply...">{{ old('content') }}</textarea>
                                            </div>
                                            <button type="submit" 
                                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white text-sm rounded-lg hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300 transform hover:scale-[1.02]">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                                </svg>
                                                Reply
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $messages->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- New Message Form -->
        <div class="lg:col-span-4">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-lg p-4 border border-gray-700/50 sticky top-4">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-100">New Message</h2>
                </div>
                
                <form action="{{ route('admin.messages.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label for="receiver_id" class="block text-xs font-medium text-gray-300 mb-1">Send To</label>
                        <select name="receiver_id" id="receiver_id" required
                            class="w-full bg-gray-700/50 border border-gray-600/50 rounded-lg px-3 py-2 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-300">
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} (Customer)</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-medium text-gray-300 mb-1">Subject</label>
                        <input type="text" name="subject" id="subject" required
                            class="w-full bg-gray-700/50 border border-gray-600/50 rounded-lg px-3 py-2 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-300"
                            placeholder="Enter message subject"
                            value="{{ old('subject') }}">
                    </div>

                    <div>
                        <label for="content" class="block text-xs font-medium text-gray-300 mb-1">Message</label>
                        <textarea name="content" id="content" rows="3" required
                            class="w-full bg-gray-700/50 border border-gray-600/50 rounded-lg px-3 py-2 text-sm text-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-300"
                            placeholder="Enter your message">{{ old('content') }}</textarea>
                    </div>

                    <button type="submit" 
                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white text-sm rounded-lg hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300 transform hover:scale-[1.02]">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <h1 class="text-4xl font-bold mb-8 text-gray-100">My Property Inquiries</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($inquiries->isEmpty())
        <div class="bg-gray-800 rounded-xl p-6 text-center">
            <p class="text-gray-400">You haven't made any property inquiries yet.</p>
            <a href="{{ route('properties.index') }}" class="inline-block mt-4 text-emerald-400 hover:text-emerald-300">
                Browse Properties
            </a>
        </div>
    @else
        <div class="grid gap-6">
            @foreach($inquiries as $inquiry)
                <div class="bg-gray-800 rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-100 mb-2">
                                {{ $inquiry->property->title }}
                            </h2>
                            <p class="text-gray-400 mb-2">{{ $inquiry->property->location }}</p>
                            <p class="text-gray-300 mb-4">{{ $inquiry->message }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $inquiry->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                               ($inquiry->status === 'approved' ? 'bg-green-100 text-green-800' : 
                               'bg-red-100 text-red-800') }}">
                            {{ ucfirst($inquiry->status) }}
                        </span>
                    </div>

                    @if($inquiry->admin_response)
                        <div class="mt-4 p-4 bg-gray-700 rounded-lg">
                            <h3 class="text-sm font-medium text-gray-300 mb-2">Admin Response:</h3>
                            <p class="text-gray-300">{{ $inquiry->admin_response }}</p>
                        </div>
                    @endif

                    @if($inquiry->status === 'approved')
                        <div class="mt-4">
                            <a href="{{ route('orders.create', ['property' => $inquiry->property, 'type' => 'purchase']) }}" 
                               class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Proceed with Purchase
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $inquiries->links() }}
        </div>
    @endif
</div>
@endsection 
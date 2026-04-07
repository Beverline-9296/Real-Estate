<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Real Estate Blockchain') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter'] bg-gray-900 text-gray-100 antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation -->
        <nav class="bg-gray-900/80 backdrop-blur-md z-50 border-b border-gray-800">
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <svg class="w-8 h-8 text-emerald-400 hover:rotate-180 transition-transform" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M32 0L48 16V32L32 48L16 32V16L32 0Z" fill="currentColor"/>
                                <path d="M48 32L32 48L16 32M32 0L48 16V32L32 48L16 32V16L32 0" stroke="currentColor" stroke-width="2"/>
                                <path d="M32 16L40 24V32L32 40L24 32V24L32 16Z" fill="currentColor" fill-opacity="0.2"/>
                            </svg>
                            <a href="/" class="ml-2 text-2xl font-bold tracking-tighter">BlockEstate</a>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="ml-3 relative flex items-center gap-4">
                            <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                            <span class="h-8 w-8 rounded-full bg-emerald-500 flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="hover:text-emerald-400 transition-colors text-sm font-medium">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="flex flex-grow">
            <!-- Sidebar Navigation -->
            <div class="hidden md:flex md:flex-shrink-0">
                <div class="flex flex-col w-64 bg-gray-800 border-r border-gray-700">
                    <div class="flex flex-col flex-grow pt-5 pb-4 overflow-y-auto">
                        <div class="mt-5 flex-grow flex flex-col">
                            @if(auth()->user()->role === 'admin')
                                @include('layouts.partials.admin-sidebar')
                            @else
                                @include('layouts.partials.customer-sidebar')
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile sidebar toggle -->
            <div class="md:hidden fixed bottom-4 right-4 z-50">
                <button id="sidebar-toggle" class="p-3 rounded-full bg-emerald-500 text-white shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- Mobile sidebar -->
            <div id="mobile-sidebar" class="fixed inset-0 bg-gray-900/80 z-40 hidden md:hidden">
                <div class="fixed inset-y-0 left-0 w-64 bg-gray-800 transform transition duration-300 ease-in-out">
                    <div class="flex items-center justify-between p-4 border-b border-gray-700">
                        <h2 class="text-xl font-bold text-white">Menu</h2>
                        <button id="close-sidebar" class="text-gray-400 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-4">
                        @if(auth()->user()->role === 'admin')
                            @include('layouts.partials.admin-sidebar')
                        @else
                            @include('layouts.partials.customer-sidebar')
                        @endif
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 overflow-auto">
                <main class="py-8 px-4 sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="bg-green-600 text-white p-4 rounded mb-6">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-600 text-white p-4 rounded mb-6">{{ session('error') }}</div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const mobileSidebar = document.getElementById('mobile-sidebar');
            const closeSidebar = document.getElementById('close-sidebar');

            sidebarToggle.addEventListener('click', function() {
                mobileSidebar.classList.remove('hidden');
            });

            closeSidebar.addEventListener('click', function() {
                mobileSidebar.classList.add('hidden');
            });

            // Close sidebar when clicking outside
            mobileSidebar.addEventListener('click', function(event) {
                if (event.target === mobileSidebar) {
                    mobileSidebar.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html> 
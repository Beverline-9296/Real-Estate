<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Add resource hints -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter'] bg-gray-900 text-gray-100 antialiased">
    <div class="min-h-screen">
        <!-- Navigation (default, can be overridden by pages) -->
        <nav class="container mx-auto px-4 sm:px-6 py-4 sticky top-0 bg-gray-900/80 backdrop-blur-md z-50">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 sm:gap-0">
                <div class="flex items-center space-x-2">
                    <svg class="w-8 h-8 text-emerald-400 hover:rotate-180 transition-transform" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 0L48 16V32L32 48L16 32V16L32 0Z" fill="currentColor"/>
                        <path d="M48 32L32 48L16 32M32 0L48 16V32L32 48L16 32V16L32 0" stroke="currentColor" stroke-width="2"/>
                        <path d="M32 16L40 24V32L32 40L24 32V24L32 16Z" fill="currentColor" fill-opacity="0.2"/>
                    </svg>
                    <a href="/" class="text-2xl font-bold tracking-tighter">BlockEstate</a>
                </div>
                <div class="flex flex-wrap justify-center sm:justify-end items-center gap-4 sm:gap-6">
                    <a href="{{ route('properties.prodashboard') }}" class="hover:text-emerald-400 transition-colors">Properties</a>
                    @auth
                        @if(auth()->user()->role !== 'admin')
                            <a href="{{ route('dashboard') }}" class="hover:text-emerald-400 transition-colors">Dashboard</a>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-400 transition-colors">Admin</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-emerald-400 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-emerald-400 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-emerald-500 hover:bg-emerald-600 px-6 py-2 rounded-lg font-medium transition-colors">Get Started</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            @if (session('success'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-init="setTimeout(() => show = false, 5000)"
                     class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <footer class="bg-gray-900/50 backdrop-blur-sm border-t border-gray-800/50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-2 mb-4 md:mb-0">
                    <svg class="w-8 h-8 text-emerald-400" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 0L48 16V32L32 48L16 32V16L32 0Z" fill="currentColor"/>
                        <path d="M48 32L32 48L16 32M32 0L48 16V32L32 48L16 32V16L32 0" stroke="currentColor" stroke-width="2"/>
                        <path d="M32 16L40 24V32L32 40L24 32V24L32 16Z" fill="currentColor" fill-opacity="0.2"/>
                    </svg>
                    <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">BlockEstate</span>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-emerald-400 text-sm transition-colors duration-300">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-emerald-400 text-sm transition-colors duration-300">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-emerald-400 text-sm transition-colors duration-300">Cookie Policy</a>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-800/50 text-center">
                <p class="text-gray-400 text-sm">
                    {{ date('Y') }} BlockEstate. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
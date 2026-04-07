@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-20">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold mb-6 gradient-text">Forex Trading</h1>
            <p class="text-xl text-gray-400">Coming Soon - Trade Global Currencies with Blockchain Technology</p>
        </div>

        <div class="bg-gray-800 rounded-xl p-8 shadow-lg">
            <div class="relative">
                <!-- Coming Soon Overlay -->
                <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm flex items-center justify-center z-10">
                    <div class="text-center">
                        <h2 class="text-3xl font-bold text-emerald-400 mb-4">Coming Soon</h2>
                        <p class="text-gray-300 mb-6">We're working hard to bring you the future of forex trading.</p>
                        <div class="flex items-center justify-center space-x-4">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-emerald-400" id="days">00</div>
                                <div class="text-sm text-gray-400">Days</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-emerald-400" id="hours">00</div>
                                <div class="text-sm text-gray-400">Hours</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-emerald-400" id="minutes">00</div>
                                <div class="text-sm text-gray-400">Minutes</div>
                            </div>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-emerald-400" id="seconds">00</div>
                                <div class="text-sm text-gray-400">Seconds</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Forex Content -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Features -->
                    <div class="space-y-6">
                        <h3 class="text-2xl font-bold text-gray-100 mb-6">Features</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-emerald-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-300">Real-time currency pair trading</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-emerald-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-300">Smart contract-powered transactions</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-emerald-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-300">Advanced trading tools</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-emerald-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-gray-300">24/7 market access</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Trading Pairs -->
                    <div class="space-y-6">
                        <h3 class="text-2xl font-bold text-gray-100 mb-6">Popular Trading Pairs</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-700 p-4 rounded-lg">
                                <div class="text-lg font-semibold text-gray-100">EUR/USD</div>
                                <div class="text-sm text-gray-400">Euro / US Dollar</div>
                            </div>
                            <div class="bg-gray-700 p-4 rounded-lg">
                                <div class="text-lg font-semibold text-gray-100">GBP/USD</div>
                                <div class="text-sm text-gray-400">British Pound / US Dollar</div>
                            </div>
                            <div class="bg-gray-700 p-4 rounded-lg">
                                <div class="text-lg font-semibold text-gray-100">USD/JPY</div>
                                <div class="text-sm text-gray-400">US Dollar / Japanese Yen</div>
                            </div>
                            <div class="bg-gray-700 p-4 rounded-lg">
                                <div class="text-lg font-semibold text-gray-100">USD/CAD</div>
                                <div class="text-sm text-gray-400">US Dollar / Canadian Dollar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Newsletter Signup -->
        <div class="mt-16 text-center">
            <h3 class="text-2xl font-bold text-gray-100 mb-4">Get Notified When We Launch</h3>
            <form class="max-w-md mx-auto flex gap-4">
                <input type="email" placeholder="Enter your email" 
                       class="flex-1 bg-gray-700 border-gray-600 text-gray-100 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <button type="submit" 
                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Notify Me
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Set the date we're counting down to (30 days from now)
    const countDownDate = new Date();
    countDownDate.setDate(countDownDate.getDate() + 30);

    // Update the countdown every second
    const countdown = setInterval(function() {
        const now = new Date().getTime();
        const distance = countDownDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("days").innerHTML = days.toString().padStart(2, '0');
        document.getElementById("hours").innerHTML = hours.toString().padStart(2, '0');
        document.getElementById("minutes").innerHTML = minutes.toString().padStart(2, '0');
        document.getElementById("seconds").innerHTML = seconds.toString().padStart(2, '0');

        if (distance < 0) {
            clearInterval(countdown);
            document.getElementById("countdown").innerHTML = "EXPIRED";
        }
    }, 1000);
</script>
@endpush
@endsection 
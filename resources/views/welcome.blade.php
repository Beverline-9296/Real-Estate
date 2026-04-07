@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
<style>
    :root {
        --primary: 16, 185, 129;
        --secondary: 59, 130, 246;
        --accent: 139, 92, 246;
        --easing: cubic-bezier(0.4, 0, 0.2, 1);
    }

    .gradient-text {
        background: linear-gradient(45deg, rgb(var(--primary)), rgb(var(--secondary)));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        position: relative;
    }

    .parallax-container {
        perspective: 1000px;
        transform-style: preserve-3d;
    }

    .blockchain-grid {
        background-image: radial-gradient(circle at center, #2d3748 1px, transparent 1px);
        background-size: 20px 20px;
        transform: translateZ(0);
    }

    .hover-scale {
        transition: transform 0.3s var(--easing), box-shadow 0.3s var(--easing);
    }

    .hover-scale:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); 
    }

    .animated-border {
        position: relative;
        overflow: hidden;
        background-clip: padding-box;
    }

    .animated-border::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        margin: -2px;
        background: linear-gradient(
            45deg,
            rgba(var(--primary), 0.4),
            rgba(var(--secondary), 0.4),
            rgba(var(--accent), 0.4)
        );
        animation: borderFlow 3s linear infinite;
        border-radius: inherit;
    }

    @keyframes borderFlow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .float-animation {
        animation: float 6s var(--easing) infinite;
    }

    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s var(--easing);
    }

    .fade-in.active {
        opacity: 1;
        transform: translateY(0);
    }

    .path-animation path {
        stroke-dasharray: 1000;
        stroke-dashoffset: 1000;
        animation: draw 3s var(--easing) forwards;
    }

    @keyframes draw {
        to { stroke-dashoffset: 0; }
    }

    .stagger-delay:nth-child(1) { transition-delay: 0.1s; }
    .stagger-delay:nth-child(2) { transition-delay: 0.2s; }
    .stagger-delay:nth-child(3) { transition-delay: 0.3s; }
</style>

<!-- Hero Section with Parallax -->
<section class="container mx-auto px-6 py-20 parallax-container">
    <div class="flex flex-col md:flex-row items-center justify-between">
        <div class="md:w-1/2 mb-12 md:mb-0">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                Revolutionizing Real Estate with 
                <span class="gradient-text inline-block float-animation">Blockchain</span> Technology
            </h1>
            <p class="text-xl text-gray-400 mb-8">
                Experience secure, transparent, and efficient property transactions powered by decentralized blockchain technology.
            </p>
            <div class="flex space-x-4">
                <a href="{{ route('forex') }}" class="bg-emerald-500 hover:bg-emerald-600 px-8 py-4 rounded-lg font-medium text-lg transition-colors">
                    Start Trading
                </a>
                <a href="{{ route('properties.prodashboard') }}" class="border border-emerald-500 text-emerald-500 hover:bg-emerald-500/10 px-8 py-4 rounded-lg font-medium text-lg transition-colors">
                    View Properties
                </a>
            </div>
        </div>
        <div class="md:w-1/2 blockchain-grid rounded-xl p-8 hover-scale transform-gpu">
            <svg class="w-full path-animation" viewBox="0 0 600 500" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M150 250L300 100L450 250L300 400L150 250Z" stroke="#3B82F6" stroke-width="2" fill-opacity="0.1"/>
                <path d="M300 100L450 250L300 400L150 250L300 100Z" stroke="#10B981" stroke-width="2" fill-opacity="0.1"/>
                <path d="M225 325L300 400L375 325L300 250L225 325Z" stroke="#8B5CF6" stroke-width="2" fill-opacity="0.1"/>
                <path d="M300 250L375 175L450 250L375 325L300 250Z" stroke="#3B82F6" stroke-width="2" fill-opacity="0.1"/>
                <path d="M150 250L225 175L300 250L225 325L150 250Z" stroke="#10B981" stroke-width="2" fill-opacity="0.1"/>
                <circle cx="300" cy="250" r="30" fill="#10B981"/>
                <path d="M300 100V250M300 250V400M225 325L300 250L375 325M225 175L300 250L375 175M150 250H450" stroke="#4A5568" stroke-width="2"/>
            </svg>
        </div>
    </div>
</section>

<!-- Featured Properties Section -->
<section id="properties" class="bg-gray-800 py-20">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold mb-16 text-center fade-in">Featured Properties</h2>
        
        <!-- Featured Properties Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($properties->take(3) as $property)
                <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300 hover-scale">
                    <div class="relative aspect-w-16 aspect-h-9">
                        <!-- Primary Image -->
                        <img src="{{ $property->primary_image_url }}" 
                             alt="{{ $property->title }}"
                             class="w-full h-64 object-cover"
                             onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                        
                        <!-- Status Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-emerald-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">{{ $property->title }}</h3>
                        <p class="text-gray-400 mb-4">{{ Str::limit($property->description, 100) }}</p>
                        
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center space-x-4">
                                <span class="flex items-center text-gray-400">
                                    <i class="fas fa-bed mr-2"></i>
                                    {{ $property->bedrooms }}
                                </span>
                                <span class="flex items-center text-gray-400">
                                    <i class="fas fa-bath mr-2"></i>
                                    {{ $property->bathrooms }}
                                </span>
                                <span class="flex items-center text-gray-400">
                                    <i class="fas fa-ruler-combined mr-2"></i>
                                    {{ $property->area }} m²
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="text-emerald-400 font-bold text-xl">
                                ETH {{ number_format($property->purchase_price, 2) }}
                            </div>
                            <a href="{{ route('properties.show', $property) }}" 
                               class="inline-flex items-center bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg transition-colors">
                                View Details
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center text-gray-400">
                    <p>No properties available at the moment.</p>
                </div>
            @endforelse
        </div>

        <!-- See More Button -->
        <div class="text-center mt-12">
            <a href="{{ route('properties.prodashboard') }}" 
               class="inline-flex items-center bg-emerald-500 hover:bg-emerald-600 px-8 py-4 rounded-lg font-medium text-lg transition-all duration-300 hover-scale">
                <span>View All Properties</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="container mx-auto px-6 py-20">
    <div class="text-center mb-20">
        <h2 class="text-4xl font-bold mb-6 fade-in">How It Works</h2>
        <p class="text-gray-400 max-w-2xl mx-auto">Transforming real estate transactions through blockchain technology in 3 simple steps</p>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
        <div class="fade-in stagger-delay bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-xl relative animated-border">
            <div class="absolute top-4 right-4 text-2xl text-emerald-400">01</div>
            <h3 class="text-2xl font-semibold mb-4">List or Discover</h3>
            <p class="text-gray-400">Property owners can tokenize assets while buyers discover opportunities through our decentralized marketplace.</p>
        </div>
        <div class="fade-in stagger-delay bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-xl relative animated-border">
            <div class="absolute top-4 right-4 text-2xl text-blue-400">02</div>
            <h3 class="text-2xl font-semibold mb-4">Smart Contracts</h3>
            <p class="text-gray-400">Automated contracts execute terms instantly upon fulfillment of conditions, eliminating intermediaries.</p>
        </div>
        <div class="fade-in stagger-delay bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-xl relative animated-border">
            <div class="absolute top-4 right-4 text-2xl text-purple-400">03</div>
            <h3 class="text-2xl font-semibold mb-4">Ownership Transfer</h3>
            <p class="text-gray-400">Securely transfer digital ownership titles instantly recorded on the blockchain network.</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 border-t border-gray-800 mt-24">
    <div class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-4">
                <div class="flex items-center space-x-2">
                    <img src="https://cdn-icons-png.flaticon.com/512/8059/8059008.png" alt="BlockEstate Logo" class="w-8 h-8">
                    <span class="text-xl font-bold">BlockEstate</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Revolutionizing real estate through blockchain technology. Secure, transparent, and efficient property transactions.
                </p>
            </div>
            <div class="space-y-4">
                <h4 class="text-emerald-400 font-semibold mb-4 text-lg">Quick Links</h4>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('about') }}" class="group flex items-center text-gray-400 hover:text-emerald-400 transition-all duration-300">
                            <i class="fas fa-info-circle mr-2 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm">About Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="#how-it-works" class="group flex items-center text-gray-400 hover:text-emerald-400 transition-all duration-300">
                            <i class="fas fa-cogs mr-2 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm">How It Works</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('faq') }}" class="group flex items-center text-gray-400 hover:text-emerald-400 transition-all duration-300">
                            <i class="fas fa-question-circle mr-2 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm">FAQ</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="group flex items-center text-gray-400 hover:text-emerald-400 transition-all duration-300">
                            <i class="fas fa-envelope mr-2 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm">Contact Us</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('properties.prodashboard') }}" class="group flex items-center text-gray-400 hover:text-emerald-400 transition-all duration-300">
                            <i class="fas fa-building mr-2 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm">Browse Properties</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="group flex items-center text-gray-400 hover:text-emerald-400 transition-all duration-300">
                            <i class="fas fa-user-plus mr-2 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-sm">Get Started</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="space-y-4">
                <h4 class="text-emerald-400 font-semibold mb-2">Contact</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-map-marker-alt text-emerald-400"></i>
                        <span>BlockEstate,Nairobi.</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-phone text-emerald-400"></i>
                        <span>+254707605631</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-envelope text-emerald-400"></i>
                        <span>info@blockestate.com</span>
                    </li>
                </ul>
            </div>
            <div class="space-y-4">
                <h4 class="text-emerald-400 font-semibold mb-2">Follow Us</h4>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-emerald-400 transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-emerald-400 transition-colors"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-gray-400 hover:text-emerald-400 transition-colors"><i class="fab fa-telegram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-emerald-400 transition-colors"><i class="fab fa-github"></i></a>
                </div>
                <div class="mt-4 border-t border-gray-800 pt-4">
                    <h4 class="text-emerald-400 font-semibold mb-2">Accepted Payments</h4>
                    <div class="flex space-x-3">
                        <img src="https://cdn-icons-png.flaticon.com/512/825/825462.png" class="h-8" alt="Bitcoin">
                        <img src="https://cdn-icons-png.flaticon.com/512/4125/4125333.png" class="h-8" alt="Ethereum">
                        <img src="https://cdn-icons-png.flaticon.com/512/6001/6001367.png" class="h-8" alt="Binance">
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
            <p class="text-gray-500 text-sm">
                2025 BlockEstate. All rights reserved.<br>
                <span class="block mt-1 text-xs">Powered by Blockchain Technology</span>
            </p>
        </div>
    </div>
</footer>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    window.addEventListener('scroll', () => {
        const parallaxElements = document.querySelectorAll('.parallax-container');
        const scrollY = window.pageYOffset;
        parallaxElements.forEach(element => {
            const depth = element.dataset.depth || 1;
            const move = scrollY * depth * 0.1;
            element.style.transform = `translateY(${move}px)`;
        });
    });
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const searchResults = document.getElementById('searchResults');
    const loading = document.getElementById('loading');
    let searchTimeout;

    function performSearch() {
        const formData = new FormData(searchForm);
        const searchParams = new URLSearchParams(formData);
        
        loading.classList.remove('hidden');
        searchResults.classList.add('opacity-50');

        fetch(`{{ route('properties.search') }}?${searchParams.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            searchResults.innerHTML = html;
            searchResults.classList.remove('opacity-50');
            initializeTooltips();
            initializeFadeAnimations();
        })
        .catch(error => {
            console.error('Error:', error);
            searchResults.classList.remove('opacity-50');
        })
        .finally(() => {
            loading.classList.add('hidden');
        });
    }

    // Add event listeners to all form inputs with debouncing
    searchForm.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 500);
        });
    });

    // Handle form submission
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch();
    });

    // Initialize tooltips
    function initializeTooltips() {
        document.querySelectorAll('[data-tooltip]').forEach(el => {
            el.addEventListener('mouseenter', e => {
                const tooltip = document.createElement('div');
                tooltip.className = 'absolute z-50 px-2 py-1 text-sm bg-gray-900 text-white rounded shadow-lg';
                tooltip.textContent = e.target.dataset.tooltip;
                tooltip.style.top = `${e.target.offsetTop - 30}px`;
                tooltip.style.left = `${e.target.offsetLeft + (e.target.offsetWidth / 2)}px`;
                document.body.appendChild(tooltip);
                e.target.addEventListener('mouseleave', () => tooltip.remove(), { once: true });
            });
        });
    }

    // Initialize fade animations
    function initializeFadeAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    }

    // Initial setup
    initializeTooltips();
    initializeFadeAnimations();
});
</script>
@endpush
@endsection
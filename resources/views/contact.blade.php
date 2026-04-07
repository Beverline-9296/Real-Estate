@extends('layouts.app')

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

    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s var(--easing);
    }

    .fade-in.active {
        opacity: 1;
        transform: translateY(0);
    }

    .stagger-delay:nth-child(1) { transition-delay: 0.1s; }
    .stagger-delay:nth-child(2) { transition-delay: 0.2s; }
    .stagger-delay:nth-child(3) { transition-delay: 0.3s; }
</style>

<!-- Hero Section -->
<section class="container mx-auto px-6 py-20">
    <div class="text-center mb-16">
        <h1 class="text-5xl font-bold mb-6 fade-in">
            Contact <span class="gradient-text">Us</span>
        </h1>
        <p class="text-xl text-gray-400 max-w-3xl mx-auto fade-in">
            Get in touch with us for any questions about our blockchain-powered real estate platform
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="bg-gray-800 py-20">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="fade-in">
                <div class="bg-gray-700/50 p-8 rounded-xl relative animated-border">
                    <h2 class="text-3xl font-bold mb-6">Send us a Message</h2>
                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Name</label>
                            <input type="text" name="name" id="name" required
                                class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-gray-300 placeholder-gray-500">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                            <input type="email" name="email" id="email" required
                                class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-gray-300 placeholder-gray-500">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-300 mb-2">Subject</label>
                            <input type="text" name="subject" id="subject" required
                                class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-gray-300 placeholder-gray-500">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                            <textarea name="message" id="message" rows="4" required
                                class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-gray-300 placeholder-gray-500"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="fade-in stagger-delay">
                <div class="bg-gray-700/50 p-8 rounded-xl relative animated-border">
                    <h2 class="text-3xl font-bold mb-6">Contact Information</h2>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-2xl text-emerald-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-300 mb-1">Address</h3>
                                <p class="text-gray-400">BlockEstate, Nairobi</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-phone text-2xl text-emerald-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-300 mb-1">Phone</h3>
                                <p class="text-gray-400">+254707605631</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope text-2xl text-emerald-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-300 mb-1">Email</h3>
                                <p class="text-gray-400">info@blockestate.com</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-2xl text-emerald-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-300 mb-1">Business Hours</h3>
                                <p class="text-gray-400">Monday - Friday: 9:00 AM - 6:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="container mx-auto px-6 py-20">
    <div class="fade-in">
        <div class="bg-gray-700/50 p-8 rounded-xl relative animated-border">
            <h2 class="text-3xl font-bold mb-6 text-center">Find Us</h2>
            <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7944899999997!2d36.821946!3d-1.292066!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d2a2fcaa81%3A0x12359e3ef26b0690!2sNairobi%2C%20Kenya!5e0!3m2!1sen!2s!4v1648123456789!5m2!1sen!2s"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
</script>
@endsection
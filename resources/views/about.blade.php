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
            About <span class="gradient-text">BlockEstate</span>
        </h1>
        <p class="text-xl text-gray-400 max-w-3xl mx-auto fade-in">
            BlockEstate is a pioneering blockchain-powered real estate platform designed to make property transactions secure, transparent, and efficient. Our mission is to revolutionize the real estate industry by leveraging decentralized technology, enabling global access to property ownership and investment opportunities.
        </p>
    </div>
</section>

<!-- Header Image Section -->
<section class="relative h-[40vh] w-full mb-20 fade-in">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/real-estate-6853680_1920.jpg') }}')">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-emerald-400 mb-4">#Know Us</h2>
                <p class="text-xl text-emerald-400">Welcome in our where about section</p>
            </div>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section class="bg-gray-800 py-20">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="fade-in">
                <h2 class="text-3xl font-bold mb-6">Our Vision</h2>
                <p class="text-gray-400 mb-6">
                    To create a world where real estate transactions are instant, secure, and accessible to everyone, anywhere.
                </p>
                <p class="text-gray-400">
                    Our real estate booking system leverages blockchain technology and smart contracts to provide a secure, transparent, and efficient property booking experience. Designed for both property owners and buyers, the platform automates transactions, minimizes fraud risks, and ensures contract integrity without intermediaries.
                </p>
            </div>
            <div class="fade-in stagger-delay">
                <div class="bg-gradient-to-br from-gray-700 to-gray-900 p-8 rounded-xl relative animated-border">
                    <div class="absolute top-4 right-4 text-2xl text-emerald-400">01</div>
                    <h3 class="text-2xl font-semibold mb-4">Our Team</h3>
                    <p class="text-gray-400">A dedicated group of blockchain experts, real estate professionals, and tech innovators committed to transforming the industry.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Section -->
<section class="container mx-auto px-6 py-20">
    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="fade-in">
            <img src="{{ asset('images/istockphoto-1165384568-1024x1024.jpg') }}" alt="Real Estate" class="w-full h-auto rounded-xl shadow-lg hover-scale">
        </div>
        <div class="fade-in stagger-delay">
            <h2 class="text-3xl font-bold mb-6">About Our Real Estate Booking System</h2>
            <p class="text-gray-400 mb-6">
                Our real estate booking system leverages blockchain technology and smart contracts to provide a secure, transparent, and efficient property booking experience. Designed for both property owners and buyers, the platform automates transactions, minimizes fraud risks, and ensures contract integrity without intermediaries.
            </p>
            <p class="text-gray-400">
                Welcome to Real Estate Website, where real estate meets innovation! Our smart contract-powered platform ensures instant, transparent, and secure property bookings—no middlemen, no hidden fees. Enjoy a seamless, hassle-free experience with verified listings, decentralized security, and flexible payment options.
            </p>
            <div class="mt-8">
                <a href="{{ route('register') }}" class="inline-flex items-center bg-emerald-500 hover:bg-emerald-600 px-6 py-3 rounded-lg font-medium text-base transition-colors">
                    Get Started
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="container mx-auto px-6 py-20">
    <div class="text-center mb-16">
        <h2 class="text-4xl font-bold mb-6 fade-in">Our Core Values</h2>
        <p class="text-gray-400 max-w-2xl mx-auto fade-in">The principles that guide everything we do at BlockEstate</p>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
        <div class="fade-in stagger-delay bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-xl relative animated-border">
            <div class="absolute top-4 right-4 text-2xl text-emerald-400">01</div>
            <h3 class="text-2xl font-semibold mb-4">POSITIVITY</h3>
            <p class="text-gray-400">Positivity is a powerful force. It can open the door to positivity in many other areas of your life. When you focus on the positive, it can help you to see the good in everything around you. Look for the good and you'll find it!</p>
        </div>
        <div class="fade-in stagger-delay bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-xl relative animated-border">
            <div class="absolute top-4 right-4 text-2xl text-blue-400">02</div>
            <h3 class="text-2xl font-semibold mb-4">LOVE</h3>
            <p class="text-gray-400">You love those you serve! When we are loving, we patiently listen to people, pay attention to their needs, and fearlessly tackle difficult problems. We will be a blessing to everyone we meet.</p>
        </div>
        <div class="fade-in stagger-delay bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-xl relative animated-border">
            <div class="absolute top-4 right-4 text-2xl text-purple-400">03</div>
            <h3 class="text-2xl font-semibold mb-4">SERVICE</h3>
            <p class="text-gray-400">The best path to success is to focus on serving others. By putting others first, we create happiness and fulfillment in both their lives and ours. The goal is to serve others and grow together.</p>
        </div>
    </div>
</section>

<!-- Video Section -->
<section class="bg-gray-800 py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-6 fade-in">What We Have</h2>
            <p class="text-gray-400 max-w-2xl mx-auto fade-in">Experience our platform in action</p>
        </div>
        <div class="max-w-4xl mx-auto fade-in">
            <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden">
                <video class="w-full h-full object-cover" controls>
                    <source src="{{ asset('images/168801-839864542_medium.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="container mx-auto px-6 py-20">
    <div class="text-center">
        <h2 class="text-4xl font-bold mb-6 fade-in">Ready to Get Started?</h2>
        <p class="text-gray-400 mb-8 max-w-2xl mx-auto fade-in">
            Welcome to Real Estate Website, where real estate meets innovation! Our smart contract-powered platform ensures instant, transparent, and secure property bookings—no middlemen, no hidden fees. Enjoy a seamless, hassle-free experience with verified listings, decentralized security, and flexible payment options.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('register') }}" class="bg-emerald-500 hover:bg-emerald-600 px-8 py-4 rounded-lg font-medium text-lg transition-colors fade-in">
                Get Started
            </a>
            <a href="{{ route('contact') }}" class="border border-emerald-500 text-emerald-500 hover:bg-emerald-500/10 px-8 py-4 rounded-lg font-medium text-lg transition-colors fade-in">
                Contact Us
            </a>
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


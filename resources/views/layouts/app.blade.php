<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\Setting::getVal('gym_name', 'Sentix Gym') }} - Premium Fitness Portal</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS 4 Browser Script (Playground CDN) -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: {{ \App\Models\CmsSetting::getVal('bg_color', '#F8FAFC') }};
        }
        .primary-color {
            color: {{ \App\Models\CmsSetting::getVal('primary_color', '#2563EB') }};
        }
        .primary-bg {
            background-color: {{ \App\Models\CmsSetting::getVal('primary_color', '#2563EB') }};
        }
        .secondary-bg {
            background-color: {{ \App\Models\CmsSetting::getVal('secondary_color', '#0F172A') }};
        }
        .hover-scale {
            transition: transform 0.2s ease-in-out;
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body class="flex flex-col min-h-screen text-slate-800">

    <!-- Announcement Bar -->
    <div class="secondary-bg text-white text-xs py-2 px-4 text-center font-medium">
        <i class="fa-solid fa-fire text-amber-500 mr-2"></i> Get 15% off on our Yearly Premium Club Plan! Use code <span class="bg-blue-600 px-2 py-0.5 rounded text-white font-bold">FIT15</span>.
    </div>

    <!-- Main Navbar -->
    <nav class="sticky top-0 bg-white/80 backdrop-blur-md border-b border-slate-100 z-50 py-4 px-6 md:px-12 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-extrabold tracking-tight text-slate-900">
            <span class="primary-bg text-white px-3 py-1.5 rounded-xl shadow-lg shadow-blue-500/30">S</span>
            <span>SENTIX<span class="primary-color">GYM</span></span>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8 font-semibold text-slate-600">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Home</a>
            <a href="{{ route('about') }}" class="hover:text-blue-600 transition-colors">About</a>
            <a href="{{ route('plans') }}" class="hover:text-blue-600 transition-colors">Plans</a>
            <a href="{{ route('bmi') }}" class="hover:text-blue-600 transition-colors">BMI Calculator</a>
            <a href="{{ route('trainers') }}" class="hover:text-blue-600 transition-colors">Trainers</a>
            <a href="{{ route('blog') }}" class="hover:text-blue-600 transition-colors">Blog</a>
            <a href="{{ route('contact') }}" class="hover:text-blue-600 transition-colors">Contact</a>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="primary-bg text-white px-5 py-2.5 rounded-xl font-bold hover:opacity-90 shadow-md shadow-blue-500/20 flex items-center gap-2">
                    <i class="fa-solid fa-gauge"></i> Portal
                </a>
            @else
                <a href="{{ route('login') }}" class="text-slate-700 font-bold hover:text-blue-600 transition-colors">Login</a>
                <a href="{{ route('register') }}" class="primary-bg text-white px-5 py-2.5 rounded-xl font-bold hover:opacity-90 shadow-md shadow-blue-500/20">Join Now</a>
            @endauth
        </div>
    </nav>

    <!-- Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-16 px-6 md:px-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Left Info -->
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold text-white tracking-tight flex items-center gap-2">
                    <span class="primary-bg text-white px-3 py-1.5 rounded-xl">S</span>
                    <span>SENTIXGYM</span>
                </a>
                <p class="text-sm">
                    {{ \App\Models\CmsSetting::getVal('about_content', 'Premium commercial SaaS Gym Management System built for fitness enthusiasts.') }}
                </p>
                <div class="flex gap-4 mt-2">
                    <a href="#" class="hover:text-white transition-colors text-lg"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="hover:text-white transition-colors text-lg"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="hover:text-white transition-colors text-lg"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="hover:text-white transition-colors text-lg"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h4 class="text-white font-bold mb-4">Quick Links</h4>
                <ul class="flex flex-col gap-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('plans') }}" class="hover:text-white transition-colors">Membership Plans</a></li>
                    <li><a href="{{ route('bmi') }}" class="hover:text-white transition-colors">BMI Calculator</a></li>
                    <li><a href="{{ route('trainers') }}" class="hover:text-white transition-colors">Professional Trainers</a></li>
                </ul>
            </div>

            <!-- Policies -->
            <div>
                <h4 class="text-white font-bold mb-4">Support & Policies</h4>
                <ul class="flex flex-col gap-2.5 text-sm">
                    <li><a href="{{ route('policies', 'terms') }}" class="hover:text-white transition-colors">Terms & Conditions</a></li>
                    <li><a href="{{ route('policies', 'privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('policies', 'refund') }}" class="hover:text-white transition-colors">Refund Policy</a></li>
                    <li><a href="{{ route('policies', 'cancellation') }}" class="hover:text-white transition-colors">Cancellation Policy</a></li>
                    <li><a href="{{ route('policies', 'cookie') }}" class="hover:text-white transition-colors">Cookie Policy</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white font-bold mb-4">Contact Info</h4>
                <ul class="flex flex-col gap-3 text-sm">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot mt-0.5 text-blue-500"></i>
                        <span>{{ \App\Models\Setting::getVal('gym_address', '123 Health Ave, Suite 100, Metropolis') }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-blue-500"></i>
                        <span>{{ \App\Models\Setting::getVal('gym_phone', '+1 (555) 000-1122') }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-blue-500"></i>
                        <span>{{ \App\Models\Setting::getVal('gym_email', 'support@sentixgym.com') }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto border-t border-slate-800 mt-12 pt-8 text-center text-xs">
            <p>&copy; {{ date('Y') }} SentixGym. Powered by SentixTech. All rights reserved.</p>
        </div>
    </footer>

    <!-- SweetAlert flash notifications -->
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#2563EB'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#EF4444'
            });
        </script>
    @endif

</body>
</html>

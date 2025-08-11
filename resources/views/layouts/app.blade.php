<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'GRH Apparel - Custom T-Shirt Design & DTF Printing')</title>
    <meta name="description" content="@yield('description', 'Desain kaos custom dengan teknologi DTF printing terbaik. Real-time pricing, kualitas premium, pengiriman cepat.')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Sans+JP:wght@300;400;500;600;700&family=Kosugi+Maru&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS + DaisyUI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'Noto Sans JP', 'system-ui', 'sans-serif'],
                        'jp': ['Noto Sans JP', 'sans-serif'],
                        'display': ['Kosugi Maru', 'cursive'],
                    },
                    colors: {
                        'brand': {
                            'dark': '#111827',
                            'red': '#ef4444',
                            'light': '#f5f5f5',
                        }
                    }
                }
            },
            darkMode: 'media',
        }
    </script>
    
    <!-- Custom Styles -->
    <style>
        [x-cloak] { display: none !important; }
        
        .font-jp { font-family: 'Noto Sans JP', sans-serif; }
        .font-display { font-family: 'Kosugi Maru', cursive; }
        
        /* Japanese modern aesthetic */
        .card-minimal {
            @apply bg-white border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300;
        }
        
        .btn-minimal {
            @apply bg-brand-dark text-white hover:bg-gray-800 border-0 transition-colors duration-200;
        }
        
        .btn-outline-minimal {
            @apply bg-transparent text-brand-dark border border-brand-dark hover:bg-brand-dark hover:text-white transition-all duration-200;
        }
        
        /* Smooth animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-brand-light text-brand-dark">
    <!-- Navigation -->
    <nav class="navbar bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="container mx-auto px-4">
            <div class="navbar-start">
                <!-- Mobile menu button -->
                <div class="dropdown lg:hidden">
                    <div tabindex="0" role="button" class="btn btn-ghost" @click="mobileMenuOpen = !mobileMenuOpen">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </div>
                </div>
                
                <!-- Logo -->
                <a href="{{ route('home') }}" class="btn btn-ghost text-xl font-display">
                    <span class="text-brand-red">GRH</span> Apparel
                </a>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="navbar-center hidden lg:flex">
                <ul class="menu menu-horizontal px-1 space-x-2">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-red transition-colors">Home</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand-red transition-colors">Katalog</a></li>
                    <li><a href="{{ route('designer.index') }}" class="hover:text-brand-red transition-colors">Designer</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-brand-red transition-colors">Tentang</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-red transition-colors">Kontak</a></li>
                </ul>
            </div>
            
            <div class="navbar-end space-x-2">
                <!-- Search -->
                <div class="form-control hidden md:block">
                    <input type="text" placeholder="Cari produk..." class="input input-bordered input-sm w-full max-w-xs" />
                </div>
                
                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="btn btn-ghost btn-circle">
                    <div class="indicator">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                        </svg>
                        <span class="badge badge-sm badge-primary indicator-item">0</span>
                    </div>
                </a>
                
                <!-- User Menu -->
                @auth
                    <div class="dropdown dropdown-end">
                        <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                            <div class="w-8 rounded-full">
                                <div class="w-8 h-8 bg-brand-red text-white rounded-full flex items-center justify-center text-sm font-medium">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </div>
                        </div>
                        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                            <li><a href="{{ route('profile.index') }}">Profil</a></li>
                            <li><a href="{{ route('profile.orders') }}">Pesanan</a></li>
                            <li><a href="{{ route('profile.designs') }}">Desain Saya</a></li>
                            @role('admin')
                                <li><hr class="my-1"></li>
                                <li><a href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                            @endrole
                            <li><hr class="my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden bg-white border-t">
            <ul class="menu p-4 space-y-2">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('products.index') }}">Katalog</a></li>
                <li><a href="{{ route('designer.index') }}">Designer</a></li>
                <li><a href="{{ route('about') }}">Tentang</a></li>
                <li><a href="{{ route('contact') }}">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-10 bg-brand-dark text-white">
        <aside>
            <div class="font-display text-2xl mb-4">
                <span class="text-brand-red">GRH</span> Apparel
            </div>
            <p class="font-jp">Solusi terlengkap untuk kaos custom dengan teknologi DTF printing terdepan.</p>
            <p class="text-sm opacity-75">Copyright © {{ date('Y') }} - All rights reserved</p>
        </aside>
        <nav>
            <div class="grid grid-flow-col gap-4">
                <a href="#" class="hover:text-brand-red transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-brand-red transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-brand-red transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.001z"/>
                    </svg>
                </a>
            </div>
        </nav>
    </footer>

    <!-- Toast Notifications -->
    <div id="toast-container" class="toast toast-top toast-end z-50"></div>

    @stack('scripts')
    
    <!-- Global JavaScript -->
    <script>
        // Toast notification function
        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} shadow-lg mb-2`;
            toast.innerHTML = `
                <div>
                    <span>${message}</span>
                </div>
            `;
            
            container.appendChild(toast);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                toast.remove();
            }, 5000);
        }
        
        // CSRF token for AJAX requests
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };
        
        // Set CSRF token for all AJAX requests
        if (window.fetch) {
            const originalFetch = window.fetch;
            window.fetch = function(url, options = {}) {
                if (!options.headers) {
                    options.headers = {};
                }
                options.headers['X-CSRF-TOKEN'] = window.Laravel.csrfToken;
                return originalFetch(url, options);
            };
        }
    </script>
</body>
</html>

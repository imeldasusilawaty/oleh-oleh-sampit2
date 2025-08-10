<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Oleh-Oleh Sampit') }} @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ isset($settings) && $settings->logo ? asset('storage/' . $settings->logo) : asset('favicon.ico') }}">

    <!-- Meta Tags -->
    <meta name="description" content="@yield('description', 'Toko online oleh-oleh khas Sampit, Kalimantan Tengah. Temukan berbagai produk lokal berkualitas dengan pengiriman ke seluruh Indonesia.')">
    <meta name="keywords" content="@yield('keywords', 'oleh-oleh sampit, kalimantan tengah, produk lokal, kerajinan tangan, makanan khas')">
    <meta name="author" content="Oleh-Oleh Sampit">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ config('app.name', 'Oleh-Oleh Sampit') }} @yield('title')">
    <meta property="og:description" content="@yield('description', 'Toko online oleh-oleh khas Sampit, Kalimantan Tengah')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name', 'Oleh-Oleh Sampit') }} @yield('title')">
    <meta name="twitter:description" content="@yield('description', 'Toko online oleh-oleh khas Sampit, Kalimantan Tengah')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-image.jpg'))">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navigation -->
    @include('layouts.navbar')

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 animate-slide-up" id="flash-success">
            <div class="alert-success max-w-sm rounded-lg shadow-lg">
                <div class="flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
                    <span>{{ session('success') }}</span>
                    <button onclick="closeFlash('flash-success')" class="ml-auto">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-20 right-4 z-50 animate-slide-up" id="flash-error">
            <div class="alert-error max-w-sm rounded-lg shadow-lg">
                <div class="flex items-center">
                    <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                    <span>{{ session('error') }}</span>
                    <button onclick="closeFlash('flash-error')" class="ml-auto">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if(session('warning'))
        <div class="fixed top-20 right-4 z-50 animate-slide-up" id="flash-warning">
            <div class="alert-warning max-w-sm rounded-lg shadow-lg">
                <div class="flex items-center">
                    <i data-lucide="alert-triangle" class="w-5 h-5 mr-2"></i>
                    <span>{{ session('warning') }}</span>
                    <button onclick="closeFlash('flash-warning')" class="ml-auto">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="fixed top-20 right-4 z-50 animate-slide-up" id="flash-info">
            <div class="alert-info max-w-sm rounded-lg shadow-lg">
                <div class="flex items-center">
                    <i data-lucide="info" class="w-5 h-5 mr-2"></i>
                    <span>{{ session('info') }}</span>
                    <button onclick="closeFlash('flash-info')" class="ml-auto">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-6 right-6 bg-primary-600 text-white p-3 rounded-full shadow-lg hover:bg-primary-700 transition-all duration-300 opacity-0 invisible z-40">
        <i data-lucide="arrow-up" class="w-5 h-5"></i>
    </button>

    <!-- Scripts -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Flash message auto-close
        function closeFlash(id) {
            const element = document.getElementById(id);
            if (element) {
                element.style.opacity = '0';
                element.style.transform = 'translateX(100%)';
                setTimeout(() => element.remove(), 300);
            }
        }

        // Auto-close flash messages after 5 seconds
        setTimeout(() => {
            ['flash-success', 'flash-error', 'flash-warning', 'flash-info'].forEach(id => {
                closeFlash(id);
            });
        }, 5000);

        // Back to top functionality
        const backToTopButton = document.getElementById('back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('opacity-0', 'invisible');
                backToTopButton.classList.add('opacity-100', 'visible');
            } else {
                backToTopButton.classList.add('opacity-0', 'invisible');
                backToTopButton.classList.remove('opacity-100', 'visible');
            }
        });

        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileMenu.classList.remove('opacity-0', 'scale-95');
                    mobileMenu.classList.add('opacity-100', 'scale-100');
                }, 10);
            } else {
                mobileMenu.classList.remove('opacity-100', 'scale-100');
                mobileMenu.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 150);
            }
        }

        // Cart dropdown toggle
        function toggleCartDropdown() {
            const cartDropdown = document.getElementById('cart-dropdown');
            const isHidden = cartDropdown.classList.contains('hidden');
            
            if (isHidden) {
                cartDropdown.classList.remove('hidden');
                setTimeout(() => {
                    cartDropdown.classList.remove('opacity-0', 'scale-95');
                    cartDropdown.classList.add('opacity-100', 'scale-100');
                }, 10);
            } else {
                cartDropdown.classList.remove('opacity-100', 'scale-100');
                cartDropdown.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    cartDropdown.classList.add('hidden');
                }, 150);
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            const cartDropdown = document.getElementById('cart-dropdown');
            const cartButton = document.getElementById('cart-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');

            if (cartDropdown && !cartDropdown.contains(e.target) && !cartButton.contains(e.target)) {
                cartDropdown.classList.add('hidden');
            }

            if (mobileMenu && !mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

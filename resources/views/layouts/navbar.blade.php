<nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo and Brand -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    @if(isset($settings) && $settings->logo)
                        <img src="{{ asset('storage/' . $settings->logo) }}" alt="{{ $settings->website_name ?? 'Oleh-Oleh Sampit' }}" class="h-10 w-auto">
                    @else
                        <div class="w-10 h-10 bg-gradient-primary rounded-lg flex items-center justify-center">
                            <i data-lucide="shopping-bag" class="w-6 h-6 text-white"></i>
                        </div>
                    @endif
                    <div class="hidden sm:block">
                        @php
                            $websiteName = $settings->website_name ?? 'Oleh-Oleh Sampit';
                            $nameParts = explode(' ', $websiteName);
                            $firstName = $nameParts[0] ?? 'Oleh-Oleh';
                            $lastName = isset($nameParts[1]) ? implode(' ', array_slice($nameParts, 1)) : 'Sampit';
                        @endphp
                        <h1 class="text-xl font-display font-bold text-gray-900">{{ $firstName }}</h1>
                        <p class="text-xs text-primary-600 font-medium">{{ $lastName }}</p>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('products.*') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                    Produk
                </a>
                <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('categories.*') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                    Kategori
                </a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('about') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                    Tentang
                </a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('contact') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                    Kontak
                </a>
            </div>

            <!-- Search Bar -->
            <div class="hidden lg:flex flex-1 max-w-md mx-8">
                <form action="{{ route('products.search') }}" method="GET" class="w-full">
                    <div class="relative">
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}"
                               placeholder="Cari produk..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <button type="submit" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i data-lucide="arrow-right" class="w-4 h-4 text-gray-400 hover:text-primary-600"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center space-x-4">
                <!-- Cart -->
                <div class="relative">
                    <button id="cart-button" onclick="toggleCartDropdown()" class="relative p-2 text-gray-700 hover:text-primary-600 transition-colors duration-200">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                        @auth
                            @if(auth()->user()->carts->count() > 0)
                                <span class="absolute -top-1 -right-1 bg-primary-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium">
                                    {{ auth()->user()->carts->sum('quantity') }}
                                </span>
                            @endif
                        @endauth
                    </button>

                    <!-- Cart Dropdown -->
                    <div id="cart-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 scale-95 transform transition-all duration-150 origin-top-right hidden z-50">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Keranjang Belanja</h3>
                            @auth
                                @if(auth()->user()->carts->count() > 0)
                                    <div class="space-y-3 max-h-64 overflow-y-auto">
                                        @foreach(auth()->user()->carts as $cart)
                                            <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded-lg">
                                                <img src="{{ $cart->product->primary_image_url }}" 
                                                     alt="{{ $cart->product->name }}" 
                                                     class="w-12 h-12 object-cover rounded-lg">
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $cart->product->name }}</p>
                                                    <p class="text-sm text-gray-500">{{ $cart->quantity }}x</p>
                                                </div>
                                                <p class="text-sm font-semibold text-primary-600">
                                                    Rp {{ number_format($cart->product->final_price * $cart->quantity, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="border-t pt-3 mt-3">
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="font-semibold text-gray-900">Total:</span>
                                            <span class="font-bold text-primary-600">Rp {{ number_format(auth()->user()->carts->sum(function($cart) { return $cart->product->price * $cart->quantity; }), 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('cart.index') }}" class="flex-1 btn-outline text-center text-sm py-2">
                                                Lihat Keranjang
                                            </a>
                                            <a href="{{ route('checkout.index') }}" class="flex-1 btn-primary text-center text-sm py-2">
                                                Checkout
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-6">
                                        <i data-lucide="shopping-cart" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                                        <p class="text-gray-500 text-sm">Keranjang belanja kosong</p>
                                        <a href="{{ route('products.index') }}" class="btn-primary text-sm mt-3 inline-flex">
                                            Mulai Belanja
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-6">
                                    <i data-lucide="user" class="w-12 h-12 text-gray-300 mx-auto mb-3"></i>
                                    <p class="text-gray-500 text-sm mb-3">Silakan login untuk melihat keranjang</p>
                                    <a href="{{ route('login') }}" class="btn-primary text-sm inline-flex">
                                        Login
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                @auth
                    <div class="relative">
                        <button id="user-menu-button" onclick="toggleUserDropdown()" class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition-colors duration-200">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                            </div>
                            <span class="hidden sm:block text-sm font-medium">{{ auth()->user()->name }}</span>
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>
                        
                        <!-- User Dropdown -->
                        <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 scale-95 transform transition-all duration-150 origin-top-right hidden z-50">
                            <div class="py-1">
                                <a href="{{ Route::has('profile.index') ? route('profile.index') : '#' }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i data-lucide="user" class="w-4 h-4 mr-3"></i>
                                    Profil Saya
                                </a>
                                <a href="{{ Route::has('orders.index') ? route('orders.index') : '#' }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i data-lucide="package" class="w-4 h-4 mr-3"></i>
                                    Pesanan Saya
                                </a>
                                <a href="{{ Route::has('addresses.index') ? route('addresses.index') : '#' }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i data-lucide="map-pin" class="w-4 h-4 mr-3"></i>
                                    Alamat
                                </a>
                                @if(auth()->user()->role === 'admin')
                                    <div class="border-t border-gray-100"></div>
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <i data-lucide="settings" class="w-4 h-4 mr-3"></i>
                                        Admin Panel
                                    </a>
                                @endif
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i data-lucide="log-out" class="w-4 h-4 mr-3"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-600 text-sm font-medium transition-colors duration-200">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm">
                            Daftar
                        </a>
                    </div>
                @endauth

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-700 hover:text-primary-600 transition-colors duration-200">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-200 opacity-0 scale-95 transform transition-all duration-150 origin-top hidden">
        <div class="px-4 py-3 space-y-1">
            <!-- Mobile Search -->
            <div class="lg:hidden mb-4">
                <form action="{{ route('products.search') }}" method="GET">
                    <div class="relative">
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}"
                               placeholder="Cari produk..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Mobile Navigation Links -->
            <a href="{{ route('home') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg {{ request()->routeIs('home') ? 'text-primary-600 bg-primary-50' : '' }}">
                <i data-lucide="home" class="w-5 h-5 mr-3"></i>
                Beranda
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg {{ request()->routeIs('products.*') ? 'text-primary-600 bg-primary-50' : '' }}">
                <i data-lucide="package" class="w-5 h-5 mr-3"></i>
                Produk
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg {{ request()->routeIs('categories.*') ? 'text-primary-600 bg-primary-50' : '' }}">
                <i data-lucide="grid-3x3" class="w-5 h-5 mr-3"></i>
                Kategori
            </a>
            <a href="{{ route('about') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg {{ request()->routeIs('about') ? 'text-primary-600 bg-primary-50' : '' }}">
                <i data-lucide="info" class="w-5 h-5 mr-3"></i>
                Tentang
            </a>
            <a href="{{ route('contact') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg {{ request()->routeIs('contact') ? 'text-primary-600 bg-primary-50' : '' }}">
                <i data-lucide="phone" class="w-5 h-5 mr-3"></i>
                Kontak
            </a>

            @auth
                <div class="border-t border-gray-200 pt-3 mt-3">
                    <div class="flex items-center px-3 py-2 mb-2">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                            <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</span>
                    </div>
                    @if(Route::has('profile.index'))
                        <a href="{{ route('profile.index') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg">
                    @else
                        <a href="#" class="flex items-center px-3 py-2 text-base font-medium text-gray-400 cursor-not-allowed rounded-lg">
                    @endif
                        <i data-lucide="user" class="w-5 h-5 mr-3"></i>
                        Profil Saya
                    </a>
                    <a href="{{ route('orders.index') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg">
                        <i data-lucide="package" class="w-5 h-5 mr-3"></i>
                        Pesanan Saya
                    </a>
                    <a href="{{ route('cart.index') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg">
                        <i data-lucide="shopping-cart" class="w-5 h-5 mr-3"></i>
                        Keranjang
                        @if(auth()->user()->carts && auth()->user()->carts->count() > 0)
                            <span class="ml-auto bg-primary-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ auth()->user()->carts->sum('quantity') }}
                            </span>
                        @endif
                    </a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg">
                            <i data-lucide="settings" class="w-5 h-5 mr-3"></i>
                            Admin Panel
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-3 py-2 text-base font-medium text-red-600 hover:bg-red-50 rounded-lg">
                            <i data-lucide="log-out" class="w-5 h-5 mr-3"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-200 pt-3 mt-3 space-y-2">
                    <a href="{{ route('login') }}" class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 rounded-lg">
                        <i data-lucide="log-in" class="w-5 h-5 mr-3"></i>
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center px-3 py-2 text-base font-medium bg-primary-600 text-white hover:bg-primary-700 rounded-lg">
                        <i data-lucide="user-plus" class="w-5 h-5 mr-3"></i>
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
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
    const userDropdown = document.getElementById('user-dropdown');
    
    // Close user dropdown if open
    if (userDropdown && !userDropdown.classList.contains('hidden')) {
        closeUserDropdown();
    }
    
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

// User dropdown toggle
function toggleUserDropdown() {
    const userDropdown = document.getElementById('user-dropdown');
    const cartDropdown = document.getElementById('cart-dropdown');
    
    // Close cart dropdown if open
    if (cartDropdown && !cartDropdown.classList.contains('hidden')) {
        closeCartDropdown();
    }
    
    const isHidden = userDropdown.classList.contains('hidden');
    
    if (isHidden) {
        userDropdown.classList.remove('hidden');
        setTimeout(() => {
            userDropdown.classList.remove('opacity-0', 'scale-95');
            userDropdown.classList.add('opacity-100', 'scale-100');
        }, 10);
    } else {
        userDropdown.classList.remove('opacity-100', 'scale-100');
        userDropdown.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            userDropdown.classList.add('hidden');
        }, 150);
    }
}

// Close cart dropdown
function closeCartDropdown() {
    const cartDropdown = document.getElementById('cart-dropdown');
    if (cartDropdown && !cartDropdown.classList.contains('hidden')) {
        cartDropdown.classList.remove('opacity-100', 'scale-100');
        cartDropdown.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            cartDropdown.classList.add('hidden');
        }, 150);
    }
}

// Close user dropdown
function closeUserDropdown() {
    const userDropdown = document.getElementById('user-dropdown');
    if (userDropdown && !userDropdown.classList.contains('hidden')) {
        userDropdown.classList.remove('opacity-100', 'scale-100');
        userDropdown.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            userDropdown.classList.add('hidden');
        }, 150);
    }
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const cartButton = document.getElementById('cart-button');
    const cartDropdown = document.getElementById('cart-dropdown');
    const userButton = document.getElementById('user-menu-button');
    const userDropdown = document.getElementById('user-dropdown');
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    // Close cart dropdown if clicking outside
    if (cartDropdown && !cartDropdown.classList.contains('hidden')) {
        if (!cartButton.contains(event.target) && !cartDropdown.contains(event.target)) {
            closeCartDropdown();
        }
    }
    
    // Close user dropdown if clicking outside
    if (userDropdown && !userDropdown.classList.contains('hidden')) {
        if (!userButton.contains(event.target) && !userDropdown.contains(event.target)) {
            closeUserDropdown();
        }
    }
    
    // Close mobile menu if clicking outside
    if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
        if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
            toggleMobileMenu();
        }
    }
});

// Close dropdowns on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeCartDropdown();
        closeUserDropdown();
        
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            toggleMobileMenu();
        }
    }
});
</script>

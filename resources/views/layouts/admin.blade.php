<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Oleh-Oleh Sampit') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js x-cloak style -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex items-center justify-center h-16 bg-primary-600">
                <div class="flex items-center">
                    <i data-lucide="shopping-bag" class="h-8 w-8 text-white"></i>
                    <span class="ml-2 text-xl font-bold text-white">Admin Panel</span>
                </div>
            </div>
            
            <nav class="mt-5 px-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="group flex items-center px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="layout-dashboard" class="mr-4 h-6 w-6"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}" 
                   class="group flex items-center px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.categories.*') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="folder" class="mr-4 h-6 w-6"></i>
                    Kategori
                </a>

                <a href="{{ route('admin.products.index') }}" 
                   class="group flex items-center px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.products.*') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="package" class="mr-4 h-6 w-6"></i>
                    Produk
                </a>

                <a href="{{ route('admin.orders.index') }}" 
                   class="group flex items-center px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.orders.*') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="shopping-cart" class="mr-4 h-6 w-6"></i>
                    Pesanan
                </a>

                <!-- Reports Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="group flex items-center w-full px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.reports.*') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i data-lucide="bar-chart-3" class="mr-4 h-6 w-6"></i>
                        Laporan
                        <i data-lucide="chevron-down" class="ml-auto h-4 w-4 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="mt-1 ml-6 space-y-1">
                        <a href="{{ route('admin.reports.sales') }}" 
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.reports.sales*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i data-lucide="trending-up" class="mr-3 h-4 w-4"></i>
                            Laporan Penjualan
                        </a>
                        
                        <a href="{{ route('admin.reports.products') }}" 
                           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.reports.products*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i data-lucide="package" class="mr-3 h-4 w-4"></i>
                            Laporan Produk
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.bank-accounts.index') }}" 
                   class="group flex items-center px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.bank-accounts.*') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="credit-card" class="mr-4 h-6 w-6"></i>
                    Akun Bank
                </a>

                <a href="{{ route('admin.settings') }}" 
                   class="group flex items-center px-2 py-2 text-base font-medium rounded-md {{ request()->routeIs('admin.settings') ? 'bg-primary-100 text-primary-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="settings" class="mr-4 h-6 w-6"></i>
                    Pengaturan
                </a>

                <div class="mt-8 pt-4 border-t border-gray-200">
                    <a href="{{ route('home') }}" 
                       class="group flex items-center px-2 py-2 text-base font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i data-lucide="external-link" class="mr-4 h-6 w-6"></i>
                        Lihat Website
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" 
                                class="group flex items-center w-full px-2 py-2 text-base font-medium rounded-md text-red-600 hover:bg-red-50 hover:text-red-900">
                            <i data-lucide="log-out" class="mr-4 h-6 w-6"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main content -->
        <div class="flex-1 lg:ml-0">
            <!-- Top bar -->
            <div class="bg-white shadow-sm lg:hidden">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <button type="button" 
                                    id="sidebar-toggle"
                                    class="text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600">
                                <i data-lucide="menu" class="h-6 w-6"></i>
                            </button>
                            <h1 class="ml-4 text-xl font-semibold text-gray-900">@yield('page-title', 'Admin Panel')</h1>
                        </div>
                        <div class="flex items-center space-x-4">
                            @include('admin.partials.notification-dropdown')
                            <span class="text-sm text-gray-500">{{ Auth::user()->name }}</span>
                            <div class="ml-auto lg:hidden" x-data="{ open: false }">
                            @hasSection('page-actions')
                                <div class="relative">
                                    <button @click="open = true" class="btn btn-sm bg-primary-600 hover:bg-primary-700 text-white flex items-center space-x-1">
                                        <span>Aksi</span>
                                        <i data-lucide="chevron-down" class="h-4 w-4"></i>
                                    </button>

                                    <!-- Modal -->
                                    <div
                                        x-show="open"
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0"
                                        x-transition:enter-end="opacity-100"
                                        x-transition:leave="transition ease-in duration-100"
                                        x-transition:leave-start="opacity-100"
                                        x-transition:leave-end="opacity-0"
                                        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4"
                                        x-cloak
                                    >
                                        <div
                                            @click.away="open = false"
                                            class="bg-white w-full max-w-sm rounded-lg shadow-lg p-4 relative"
                                        >
                                            <div class="flex items-center justify-between mb-4">
                                                <h2 class="text-lg font-semibold text-gray-800">Pilih Aksi</h2>
                                                <button @click="open = false">
                                                    <i data-lucide="x" class="w-5 h-5 text-gray-600 hover:text-gray-800"></i>
                                                </button>
                                            </div>
                                            <div class="space-y-2">
                                                @yield('page-actions')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        </div>
                        


                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1">
                <!-- Flash messages -->
                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative m-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <i data-lucide="x" class="fill-current h-6 w-6 cursor-pointer" onclick="this.parentElement.parentElement.style.display='none';"></i>
                        </span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative m-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <i data-lucide="x" class="fill-current h-6 w-6 cursor-pointer" onclick="this.parentElement.parentElement.style.display='none';"></i>
                        </span>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded relative m-4" role="alert">
                        <span class="block sm:inline">{{ session('warning') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <i data-lucide="x" class="fill-current h-6 w-6 cursor-pointer" onclick="this.parentElement.parentElement.style.display='none';"></i>
                        </span>
                    </div>
                @endif

                <!-- Page header -->
                <div class="hidden lg:block bg-white shadow-sm">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="py-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Admin Panel')</h1>
                                    @hasSection('page-description')
                                        <p class="mt-1 text-sm text-gray-500">@yield('page-description')</p>
                                    @endif
                                </div>
                                <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                                    <div class="flex items-center space-x-4">
                                        @include('admin.partials.notification-dropdown')
                                        <span class="text-sm text-gray-500 hidden xl:inline">{{ Auth::user()->name }}</span>
                                    </div>
                                    @hasSection('page-actions')
                                        <div class="flex flex-wrap gap-2 lg:gap-3 min-w-0">
                                            @yield('page-actions')
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page content -->
                <div class="py-6">
                    <div class="px-4 sm:px-6 lg:px-8">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Sidebar overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-75 z-40 lg:hidden hidden"></div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Sidebar toggle functionality
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', toggleSidebar);
        }

        // Auto-hide flash messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>

    @stack('scripts')
</body>
</html>

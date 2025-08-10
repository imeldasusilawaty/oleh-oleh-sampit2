@extends('layouts.app')

@section('title', '- Beranda')
@section('description', 'Toko online oleh-oleh khas Sampit, Kalimantan Tengah. Temukan berbagai produk lokal berkualitas dengan pengiriman ke seluruh Indonesia.')
@section('keywords', 'oleh-oleh sampit, kalimantan tengah, produk lokal, kerajinan tangan, makanan khas, toko online')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-primary-50 to-primary-100 overflow-hidden">
    <div class="absolute inset-0 bg-white/20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-center lg:text-left">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold text-gray-900 mb-6">
                    Oleh-Oleh
                    <span class="text-primary-600">Khas Sampit</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                    Temukan keunikan dan kekayaan budaya Kalimantan Tengah melalui berbagai produk oleh-oleh berkualitas dari Sampit.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('products.index') }}" class="btn-primary text-lg px-8 py-3">
                        <i data-lucide="shopping-bag" class="w-5 h-5 mr-2"></i>
                        Mulai Belanja
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn-outline text-lg px-8 py-3">
                        <i data-lucide="grid-3x3" class="w-5 h-5 mr-2"></i>
                        Lihat Kategori
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="relative z-10">
                    <img src="{{ asset('images/hero-products.jpg') }}" 
                         alt="Produk Oleh-Oleh Sampit" 
                         class="w-full h-auto rounded-2xl shadow-2xl">
                </div>
                <div class="absolute -top-4 -right-4 w-72 h-72 bg-primary-200 rounded-full opacity-20 animate-bounce-gentle"></div>
                <div class="absolute -bottom-4 -left-4 w-48 h-48 bg-secondary-200 rounded-full opacity-20 animate-bounce-gentle" style="animation-delay: 1s;"></div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                Mengapa Memilih Kami?
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Kami berkomitmen memberikan pengalaman berbelanja terbaik dengan produk berkualitas dan pelayanan prima.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-primary-200 transition-colors duration-300">
                    <i data-lucide="shield-check" class="w-8 h-8 text-primary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Produk Berkualitas</h3>
                <p class="text-gray-600">Semua produk telah melalui seleksi ketat untuk memastikan kualitas terbaik.</p>
            </div>
            
            <div class="text-center group">
                <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-secondary-200 transition-colors duration-300">
                    <i data-lucide="truck" class="w-8 h-8 text-secondary-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengiriman Cepat</h3>
                <p class="text-gray-600">Pengiriman ke seluruh Indonesia dengan berbagai pilihan ekspedisi terpercaya.</p>
            </div>
            
            <div class="text-center group">
                <div class="w-16 h-16 bg-accent-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-accent-200 transition-colors duration-300">
                    <i data-lucide="credit-card" class="w-8 h-8 text-accent-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Pembayaran Mudah</h3>
                <p class="text-gray-600">Berbagai metode pembayaran: Transfer bank, e-wallet, hingga COD.</p>
            </div>
            
            <div class="text-center group">
                <div class="w-16 h-16 bg-brown-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-brown-200 transition-colors duration-300">
                    <i data-lucide="headphones" class="w-8 h-8 text-brown-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Layanan 24/7</h3>
                <p class="text-gray-600">Tim customer service siap membantu Anda kapan saja.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                Kategori Populer
            </h2>
            <p class="text-xl text-gray-600">
                Jelajahi berbagai kategori produk oleh-oleh khas Sampit
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @forelse($categories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="group">
                    <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                        @if($category->image)
                            <div class="w-16 h-16 rounded-full overflow-hidden mx-auto mb-4 shadow-sm">
                                <img src="{{ asset('storage/' . $category->image) }}" 
                                     alt="{{ $category->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                        @else
                            <div class="w-16 h-16 bg-gradient-to-br from-primary-50 to-primary-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm group-hover:bg-primary-200 transition-colors duration-300">
                                <i data-lucide="package" class="w-8 h-8 text-primary-600"></i>
                            </div>
                        @endif
                        <h3 class="font-semibold text-gray-900 group-hover:text-primary-600 transition-colors duration-300">{{ $category->name }}</h3>
                        @if($category->products_count)
                            <p class="text-xs text-gray-500 mt-1">{{ $category->products_count }} produk</p>
                        @endif
                    </div>
                </a>
            @empty
                <!-- Fallback categories if none in database -->
                <a href="{{ route('categories.index') }}" class="group">
                    <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary-50 to-primary-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm group-hover:bg-primary-200 transition-colors duration-300">
                            <i data-lucide="cookie" class="w-8 h-8 text-primary-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 group-hover:text-primary-600 transition-colors duration-300">Makanan</h3>
                        <p class="text-xs text-gray-500 mt-1">12 produk</p>
                    </div>
                </a>
                <a href="{{ route('categories.index') }}" class="group">
                    <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-secondary-50 to-secondary-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm group-hover:bg-secondary-200 transition-colors duration-300">
                            <i data-lucide="palette" class="w-8 h-8 text-secondary-600"></i>
                        </div>
                        <h3 class="font-semibold text-gray-900 group-hover:text-secondary-600 transition-colors duration-300">Kerajinan</h3>
                        <p class="text-xs text-gray-500 mt-1">8 produk</p>
                    </div>
                </a>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                    Produk Unggulan
                </h2>
                <p class="text-xl text-gray-600">
                    Produk terlaris dan terfavorit dari Sampit
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="btn-outline hidden md:inline-flex">
                Lihat Semua
                <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
            <div class="card group hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative overflow-hidden">
                    <img src="{{ $product->primaryImageUrl }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                    @if($product->is_featured)
                        <div class="absolute top-3 left-3">
                            <span class="badge-primary">Unggulan</span>
                        </div>
                    @endif
                    @if($product->discount_price)
                        <div class="absolute top-3 right-3">
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                            </span>
                        </div>
                    @endif
                    
                </div>
                <div class="card-body">
                    <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors duration-200">
                        {{ $product->name }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                        {{ $product->short_description ?? Str::limit($product->description, 80) }}
                    </p>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-1">
                            @for($j = 1; $j <= 5; $j++)
                                <i data-lucide="star" class="w-4 h-4 {{ $j <= 4 ? 'text-yellow-400 fill-current' : 'text-gray-300' }}"></i>
                            @endfor
                            <span class="text-sm text-gray-500 ml-1">({{ rand(5, 50) }})</span>
                        </div>
                        <span class="text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            @if($product->discount_price)
                                <span class="text-lg font-bold text-primary-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                <span class="text-sm text-gray-500 line-through ml-2">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-lg font-bold text-primary-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn-primary text-sm px-3 py-1">
                            <i data-lucide="shopping-cart" class="w-4 h-4 mr-1"></i>
                            Beli
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <!-- Fallback if no products -->
            <div class="col-span-full text-center py-12">
                <i data-lucide="package" class="mx-auto h-12 w-12 text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500">Produk unggulan akan ditampilkan di sini.</p>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-8 md:hidden">
            <a href="{{ route('products.index') }}" class="btn-outline">
                Lihat Semua Produk
                <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                Kata Mereka
            </h2>
            <p class="text-xl text-gray-600">
                Testimoni dari pelanggan yang puas
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @for($i = 1; $i <= 3; $i++)
            <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center mb-4">
                    @for($j = 1; $j <= 5; $j++)
                        <i data-lucide="star" class="w-5 h-5 text-yellow-400 fill-current"></i>
                    @endfor
                </div>
                <p class="text-gray-600 mb-4 italic">
                    "Produk oleh-oleh dari Sampit sangat berkualitas dan unik. Pengiriman cepat dan packaging rapi. Sangat puas!"
                </p>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                        <i data-lucide="user" class="w-5 h-5 text-primary-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Sari Dewi</h4>
                        <p class="text-sm text-gray-500">Jakarta</p>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-primary-500 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-display font-bold mb-4">
            Siap Berbelanja Oleh-Oleh Khas Sampit?
        </h2>
        <p class="text-xl mb-8 opacity-90 max-w-2xl mx-auto">
            Jangan lewatkan kesempatan untuk membawa pulang keunikan dan kekayaan budaya Kalimantan Tengah
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('products.index') }}" class="bg-white text-primary-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-semibold transition-colors duration-200 inline-flex items-center justify-center">
                <i data-lucide="shopping-bag" class="w-5 h-5 mr-2"></i>
                Mulai Belanja Sekarang
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white hover:bg-white hover:text-primary-600 px-8 py-3 rounded-lg font-semibold transition-all duration-200 inline-flex items-center justify-center">
                <i data-lucide="phone" class="w-5 h-5 mr-2"></i>
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection

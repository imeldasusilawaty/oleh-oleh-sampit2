@extends('layouts.app')

@section('title', 'Pencarian: ' . $query . ' - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                    Hasil Pencarian
                </h1>
                <p class="text-xl text-gray-600">
                    Menampilkan hasil untuk "<span class="font-semibold text-primary-600">{{ $query }}</span>"
                </p>
                @if($products->total() > 0)
                    <p class="text-sm text-gray-500 mt-2">
                        Ditemukan {{ $products->total() }} produk
                    </p>
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($products->count() > 0)
            <!-- Search Results -->
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <!-- Results Count -->
                    <div class="text-gray-600">
                        Menampilkan {{ $products->firstItem() }}-{{ $products->lastItem() }} dari {{ $products->total() }} hasil
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="flex items-center gap-2">
                        <label for="sort" class="text-sm text-gray-700">Urutkan:</label>
                        <select id="sort" name="sort" onchange="updateSort(this.value)" 
                                class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-primary-500 focus:border-primary-500">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                @foreach($products as $product)
                    <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <!-- Product Image -->
                        <div class="relative aspect-square overflow-hidden">
                            <img src="{{ $product->image }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            
                            @if($product->discount_price)
                                <div class="absolute top-3 left-3 bg-red-500 text-white px-2 py-1 rounded-md text-xs font-medium">
                                    -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                </div>
                            @endif
                            
                            @if($product->is_featured)
                                <div class="absolute top-3 right-3 bg-yellow-500 text-white p-1 rounded-md">
                                    <i data-lucide="star" class="w-4 h-4"></i>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary-600">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            @if($product->categories->count() > 0)
                                <p class="text-sm text-gray-500 mb-2">
                                    {{ $product->categories->first()->name }}
                                </p>
                            @endif
                            
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                {{ $product->description }}
                            </p>
                            
                            <!-- Price -->
                            <div class="mb-3">
                                @if($product->discount_price)
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg font-bold text-primary-600">
                                            Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-sm text-gray-500 line-through">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-lg font-bold text-primary-600">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Stock Status -->
                            <div class="flex items-center justify-between mb-4">
                                @if($product->stock > 0)
                                    <span class="text-sm text-green-600 font-medium">
                                        <i data-lucide="check-circle" class="w-4 h-4 inline mr-1"></i>
                                        Stok: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="text-sm text-red-600 font-medium">
                                        <i data-lucide="x-circle" class="w-4 h-4 inline mr-1"></i>
                                        Stok Habis
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Add to Cart Button -->
                            @if($product->stock > 0)
                                <button onclick="addToCart({{ $product->id }})" 
                                        class="w-full bg-primary-600 text-white py-2 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium">
                                    <i data-lucide="shopping-cart" class="w-4 h-4 inline mr-2"></i>
                                    Tambah ke Keranjang
                                </button>
                            @else
                                <button disabled 
                                        class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-md cursor-not-allowed font-medium">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="flex justify-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <!-- No Results -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="search-x" class="w-12 h-12 text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Tidak Ada Hasil</h2>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">
                    Maaf, tidak ditemukan produk yang sesuai dengan pencarian "<span class="font-semibold">{{ $query }}</span>". 
                    Coba gunakan kata kunci yang berbeda.
                </p>
                
                <!-- Search Suggestions -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Saran Pencarian:</h3>
                    <div class="flex flex-wrap justify-center gap-2">
                        <a href="{{ route('products.search', ['q' => 'kerupuk']) }}" 
                           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm hover:bg-gray-200 transition-colors duration-200">
                            kerupuk
                        </a>
                        <a href="{{ route('products.search', ['q' => 'dodol']) }}" 
                           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm hover:bg-gray-200 transition-colors duration-200">
                            dodol
                        </a>
                        <a href="{{ route('products.search', ['q' => 'sambal']) }}" 
                           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm hover:bg-gray-200 transition-colors duration-200">
                            sambal
                        </a>
                        <a href="{{ route('products.search', ['q' => 'kopi']) }}" 
                           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm hover:bg-gray-200 transition-colors duration-200">
                            kopi
                        </a>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('products.index') }}" 
                       class="bg-primary-600 text-white px-8 py-3 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium">
                        <i data-lucide="package" class="w-5 h-5 inline mr-2"></i>
                        Lihat Semua Produk
                    </a>
                    <a href="{{ route('categories.index') }}" 
                       class="bg-gray-100 text-gray-700 px-8 py-3 rounded-md hover:bg-gray-200 transition-colors duration-200 font-medium">
                        <i data-lucide="grid-3x3" class="w-5 h-5 inline mr-2"></i>
                        Jelajahi Kategori
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function updateSort(sortValue) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortValue);
    window.location.href = url.toString();
}

function addToCart(productId) {
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            updateCartCount(data.cart_count);
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showNotification(data.error || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
        element.style.display = count > 0 ? 'inline' : 'none';
    });
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    let bgColor = 'bg-blue-500';
    if (type === 'success') bgColor = 'bg-green-500';
    if (type === 'error') bgColor = 'bg-red-500';
    
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg ${bgColor} text-white`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection

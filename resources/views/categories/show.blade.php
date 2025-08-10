@extends('layouts.app')

@section('title', $category->name . ' - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Category Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-2"></i>
                            <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-gray-700">Kategori</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-2"></i>
                            <span class="text-gray-900">{{ $category->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex items-center gap-6">
                @if($category->image)
                    <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                        <img src="{{ asset('storage/' . $category->image) }}" 
                             alt="{{ $category->name }}" 
                             class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-20 h-20 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i data-lucide="package" class="w-10 h-10 text-primary-600"></i>
                    </div>
                @endif
                
                <div>
                    <h1 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-2">
                        {{ $category->name }}
                    </h1>
                    @if($category->description)
                        <p class="text-xl text-gray-600">
                            {{ $category->description }}
                        </p>
                    @endif
                    <p class="text-sm text-gray-500 mt-2">
                        {{ $products->total() }} produk ditemukan
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Produk</h3>
                    
                    <form method="GET" action="{{ route('categories.show', $category->slug) }}" id="filterForm">
                        <!-- Search -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari dalam {{ $category->name }}</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Nama produk..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>

                        <!-- Price Range -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Harga</label>
                            <div class="flex gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" 
                                       placeholder="Min" 
                                       class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" 
                                       placeholder="Max" 
                                       class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            </div>
                        </div>

                        <!-- Stock Status -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Stok</label>
                            <select name="stock_status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <option value="">Semua</option>
                                <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>Tersedia</option>
                                <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                            </select>
                        </div>

                        <!-- Featured -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="featured" value="1" {{ request('featured') ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Produk Unggulan</span>
                            </label>
                        </div>

                        <!-- Discount -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="discount" value="1" {{ request('discount') ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700">Sedang Diskon</span>
                            </label>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition-colors duration-200">
                                Filter
                            </button>
                            <a href="{{ route('categories.show', $category->slug) }}" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition-colors duration-200 text-center">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:w-3/4">
                <!-- Sort and Results Info -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div class="text-gray-600">
                        Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
                    </div>
                    
                    <form method="GET" action="{{ route('categories.show', $category->slug) }}" class="flex gap-2">
                        @foreach(request()->except(['sort', 'order']) as $key => $value)
                            @if(is_array($value))
                                @foreach($value as $v)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach
                        
                        <select name="sort" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Harga</option>
                            <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>Stok</option>
                        </select>
                        
                        <select name="order" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Menurun</option>
                            <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Menaik</option>
                        </select>
                    </form>
                </div>

                @if($products->count() > 0)
                    <!-- Products Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                                <a href="{{ route('products.show', $product->slug) }}" class="block">
                                    <div class="aspect-square overflow-hidden bg-gray-100">
                                        <img src="{{ $product->image }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                    </div>
                                </a>
                                
                                <div class="p-4">
                                    <div class="flex items-start justify-between mb-2">
                                        <h3 class="font-semibold text-gray-900 line-clamp-2">
                                            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary-600">
                                                {{ $product->name }}
                                            </a>
                                        </h3>
                                        @if($product->is_featured)
                                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                                                Unggulan
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                        {{ $product->short_description ?: Str::limit($product->description, 100) }}
                                    </p>
                                    
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex flex-col">
                                            @if($product->discount_price)
                                                <div class="flex items-center gap-2">
                                                    <span class="text-lg font-bold text-primary-600">
                                                        Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                                    </span>
                                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">
                                                        -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                                    </span>
                                                </div>
                                                <span class="text-sm text-gray-500 line-through">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-lg font-bold text-primary-600">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="text-right">
                                            @if($product->stock > 0)
                                                <span class="text-green-600 text-sm">Stok: {{ $product->stock }}</span>
                                            @else
                                                <span class="text-red-600 text-sm">Habis</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-2">
                                        <a href="{{ route('products.show', $product->slug) }}" 
                                           class="flex-1 bg-gray-100 text-gray-700 px-3 py-2 rounded-md hover:bg-gray-200 transition-colors duration-200 text-center text-sm">
                                            Detail
                                        </a>
                                        @if($product->stock > 0)
                                            <button onclick="addToCart({{ $product->id }})" 
                                                    class="flex-1 bg-primary-600 text-white px-3 py-2 rounded-md hover:bg-primary-700 transition-colors duration-200 text-sm">
                                                <i data-lucide="shopping-cart" class="w-4 h-4 inline mr-1"></i>
                                                Keranjang
                                            </button>
                                        @else
                                            <button disabled class="flex-1 bg-gray-300 text-gray-500 px-3 py-2 rounded-md cursor-not-allowed text-sm">
                                                Habis
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="search" class="w-12 h-12 text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
                        <p class="text-gray-600 mb-4">Tidak ada produk dalam kategori ini yang sesuai dengan filter Anda</p>
                        <a href="{{ route('categories.show', $category->slug) }}" class="bg-primary-600 text-white px-6 py-2 rounded-md hover:bg-primary-700 transition-colors duration-200">
                            Lihat Semua Produk
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function addToCart(productId) {
    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in navbar
            updateCartCount(data.cart_count);
            
            // Show success message
            showNotification(data.message, 'success');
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
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection

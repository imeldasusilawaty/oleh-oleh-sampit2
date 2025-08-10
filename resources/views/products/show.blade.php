@extends('layouts.app')

@section('title', $product->name . ' - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Breadcrumb -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-2"></i>
                            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700">Produk</a>
                        </div>
                    </li>
                    @if($product->categories->first())
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-2"></i>
                            <a href="{{ route('categories.show', $product->categories->first()->slug) }}" class="text-gray-500 hover:text-gray-700">
                                {{ $product->categories->first()->name }}
                            </a>
                        </div>
                    </li>
                    @endif
                    <li>
                        <div class="flex items-center">
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400 mx-2"></i>
                            <span class="text-gray-900">{{ $product->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Product Images -->
            <div class="space-y-4">
                <div class="aspect-square bg-white rounded-lg overflow-hidden shadow-sm">
                    <img id="mainImage" src="{{ $product->image }}" alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                </div>
                
                @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->images as $image)
                        <button onclick="changeMainImage('{{ $image->image_url }}')" 
                                class="aspect-square bg-white rounded-lg overflow-hidden shadow-sm hover:ring-2 hover:ring-primary-500 transition-all duration-200">
                            <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" 
                                 class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="space-y-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if($product->is_featured)
                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">
                                Produk Unggulan
                            </span>
                        @endif
                        @foreach($product->categories as $category)
                            <a href="{{ route('categories.show', $category->slug) }}" 
                               class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full hover:bg-gray-200">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                    
                    <h1 class="text-3xl font-display font-bold text-gray-900 mb-4">
                        {{ $product->name }}
                    </h1>
                    
                    <div class="flex items-center gap-4 mb-4">
                        @if($product->discount_price)
                            <div class="flex items-center gap-2">
                                <span class="text-3xl font-bold text-primary-600">
                                    Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                </span>
                                <span class="bg-red-100 text-red-800 text-sm px-2 py-1 rounded-full">
                                    -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                </span>
                            </div>
                            <span class="text-xl text-gray-500 line-through">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-3xl font-bold text-primary-600">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                    
                    <div class="flex items-center gap-4 text-sm text-gray-600 mb-6">
                        <div class="flex items-center gap-1">
                            <i data-lucide="package" class="w-4 h-4"></i>
                            <span>Stok: {{ $product->stock > 0 ? $product->stock : 'Habis' }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="weight" class="w-4 h-4"></i>
                            <span>Berat: {{ $product->weight }}g</span>
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Form -->
                @if($product->stock > 0)
                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <form id="addToCartForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="decreaseQuantity()" 
                                        class="w-10 h-10 bg-gray-100 hover:bg-gray-200 rounded-md flex items-center justify-center">
                                    <i data-lucide="minus" class="w-4 h-4"></i>
                                </button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                       class="w-20 text-center border border-gray-300 rounded-md py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <button type="button" onclick="increaseQuantity()" 
                                        class="w-10 h-10 bg-gray-100 hover:bg-gray-200 rounded-md flex items-center justify-center">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="button" onclick="addToCart()" 
                                    class="flex-1 bg-primary-600 text-white px-6 py-3 rounded-md hover:bg-primary-700 transition-colors duration-200 flex items-center justify-center gap-2">
                                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                                Tambah ke Keranjang
                            </button>
                            <button type="button" onclick="buyNow()" 
                                    class="flex-1 bg-secondary-600 text-white px-6 py-3 rounded-md hover:bg-secondary-700 transition-colors duration-200 flex items-center justify-center gap-2">
                                <i data-lucide="zap" class="w-5 h-5"></i>
                                Beli Sekarang
                            </button>
                        </div>
                    </form>
                </div>
                @else
                <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                    <div class="flex items-center gap-2 text-red-800">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        <span class="font-medium">Produk Habis</span>
                    </div>
                    <p class="text-red-700 mt-1">Maaf, produk ini sedang tidak tersedia.</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Product Description -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">Deskripsi Produk</h2>
            <div class="prose max-w-none text-gray-700">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6">Produk Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                        <a href="{{ route('products.show', $relatedProduct->slug) }}" class="block">
                            <div class="aspect-square overflow-hidden bg-gray-100">
                                <img src="{{ $relatedProduct->image }}" 
                                     alt="{{ $relatedProduct->name }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        </a>
                        
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('products.show', $relatedProduct->slug) }}" class="hover:text-primary-600">
                                    {{ $relatedProduct->name }}
                                </a>
                            </h3>
                            
                            <div class="flex items-center justify-between">
                                @if($relatedProduct->discount_price)
                                    <div class="flex flex-col">
                                        <span class="text-lg font-bold text-primary-600">
                                            Rp {{ number_format($relatedProduct->discount_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-sm text-gray-500 line-through">
                                            Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-lg font-bold text-primary-600">
                                        Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}
                                    </span>
                                @endif
                                
                                @if($relatedProduct->stock > 0)
                                    <button onclick="addToCart({{ $relatedProduct->id }})" 
                                            class="bg-primary-600 text-white p-2 rounded-md hover:bg-primary-700 transition-colors duration-200">
                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<script>
function changeMainImage(imageUrl) {
    document.getElementById('mainImage').src = imageUrl;
}

function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value);
    const maxValue = parseInt(quantityInput.max);
    
    if (currentValue < maxValue) {
        quantityInput.value = currentValue + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value);
    
    if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
    }
}

function addToCart() {
    const quantity = document.getElementById('quantity').value;
    
    fetch(`/cart/add/{{ $product->id }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            quantity: parseInt(quantity)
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

function buyNow() {
    const quantity = document.getElementById('quantity').value;
    
    // Create form for direct checkout
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/checkout/buy-now';
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfToken);
    
    // Add product ID
    const productId = document.createElement('input');
    productId.type = 'hidden';
    productId.name = 'product_id';
    productId.value = '{{ $product->id }}';
    form.appendChild(productId);
    
    // Add quantity
    const quantityInput = document.createElement('input');
    quantityInput.type = 'hidden';
    quantityInput.name = 'quantity';
    quantityInput.value = quantity;
    form.appendChild(quantityInput);
    
    // Submit form
    document.body.appendChild(form);
    form.submit();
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

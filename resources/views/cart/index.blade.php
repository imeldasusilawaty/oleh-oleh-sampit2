@extends('layouts.app')

@section('title', 'Keranjang Belanja - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                    Keranjang Belanja
                </h1>
                <p class="text-xl text-gray-600">
                    Review produk yang akan Anda beli
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">Item dalam Keranjang ({{ count($cartItems) }})</h2>
                        </div>
                        
                        <div class="divide-y divide-gray-200">
                            @foreach($cartItems as $index => $item)
                                <div class="p-6 cart-item" data-product-id="{{ $item['product']->id }}">
                                    <div class="flex items-start gap-4">
                                        <!-- Product Image -->
                                        <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                            <img src="{{ $item['product']->primary_image_url }}" 
                                                 alt="{{ $item['product']->name }}" 
                                                 class="w-full h-full object-cover">
                                        </div>
                                        
                                        <!-- Product Info -->
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                                <a href="{{ route('products.show', $item['product']->slug) }}" class="hover:text-primary-600">
                                                    {{ $item['product']->name }}
                                                </a>
                                            </h3>
                                            
                                            @if($item['product']->categories->count() > 0)
                                                <p class="text-sm text-gray-500 mb-2">
                                                    {{ $item['product']->categories->first()->name }}
                                                </p>
                                            @endif
                                            
                                            <div class="flex items-center gap-4 mb-3">
                                                <span class="text-lg font-bold text-primary-600">
                                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                                </span>
                                                
                                                <span class="text-sm text-gray-500">
                                                    Stok: {{ $item['product']->stock }}
                                                </span>
                                            </div>
                                            
                                            <!-- Quantity Controls -->
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-sm text-gray-700">Jumlah:</span>
                                                    <div class="flex items-center gap-2">
                                                        <button onclick="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] - 1 }})" 
                                                                class="qty-minus w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-md flex items-center justify-center {{ $item['quantity'] <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                                {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                                            <i data-lucide="minus" class="w-4 h-4"></i>
                                                        </button>
                                                        <span class="w-12 text-center font-medium quantity-display">{{ $item['quantity'] }}</span>
                                                        <button onclick="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] + 1 }})" 
                                                                class="qty-plus w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-md flex items-center justify-center {{ $item['quantity'] >= $item['product']->stock ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                                {{ $item['quantity'] >= $item['product']->stock ? 'disabled' : '' }}>
                                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center gap-4">
                                                    <div class="text-right">
                                                        <div class="text-lg font-bold text-gray-900 subtotal">
                                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                                        </div>
                                                    </div>
                                                    
                                                    <button onclick="removeFromCart({{ $item['product']->id }})" 
                                                            class="text-red-600 hover:text-red-800 p-2">
                                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Cart Actions -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <button onclick="clearCart()" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    <i data-lucide="trash-2" class="w-4 h-4 inline mr-1"></i>
                                    Kosongkan Keranjang
                                </button>
                                
                                <a href="{{ route('products.index') }}" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                    <i data-lucide="arrow-left" class="w-4 h-4 inline mr-1"></i>
                                    Lanjut Belanja
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal ({{ count($cartItems) }} item)</span>
                                <span id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span class="text-sm">Dihitung di checkout</span>
                            </div>
                            
                            <hr class="border-gray-200">
                            
                            <div class="flex justify-between text-lg font-bold text-gray-900">
                                <span>Total</span>
                                <span id="final-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <!-- Checkout Button -->
                        <a href="{{ route('checkout.index') }}" 
                           class="w-full bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium text-center block">
                            Lanjut ke Checkout
                        </a>
                        
                        <!-- Payment Methods Info -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-900 mb-3">Metode Pembayaran</h3>
                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    <span>Transfer Bank</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="smartphone" class="w-4 h-4"></i>
                                    <span>E-Wallet</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="banknote" class="w-4 h-4"></i>
                                    <span>COD (Bayar di Tempat)</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Security Info -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i data-lucide="shield-check" class="w-4 h-4 text-green-600"></i>
                                <span>Transaksi Aman & Terpercaya</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="text-center py-12">
                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="shopping-cart" class="w-16 h-16 text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Keranjang Belanja Kosong</h2>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                    Belum ada produk dalam keranjang Anda. Mari mulai berbelanja dan temukan produk oleh-oleh khas Sampit terbaik!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('products.index') }}" 
                       class="bg-primary-600 text-white px-8 py-3 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium">
                        <i data-lucide="shopping-bag" class="w-5 h-5 inline mr-2"></i>
                        Mulai Belanja
                    </a>
                    <a href="{{ route('categories.index') }}" 
                       class="bg-gray-100 text-gray-700 px-8 py-3 rounded-md hover:bg-gray-200 transition-colors duration-200 font-medium">
                        <i data-lucide="grid-3x3" class="w-5 h-5 inline mr-2"></i>
                        Lihat Kategori
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) return;
    
    fetch(`/cart/update/${productId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update quantity display
            const cartItem = document.querySelector(`[data-product-id="${productId}"]`);
            cartItem.querySelector('.quantity-display').textContent = newQuantity;
            
            // Update subtotal - handle as string
            cartItem.querySelector('.subtotal').textContent = `Rp ${data.subtotal}`;
            
            // Update total - handle as string
            document.getElementById('cart-total').textContent = `Rp ${data.total}`;
            document.getElementById('final-total').textContent = `Rp ${data.total}`;
            
            // Update cart count in navbar - handle as string
            updateCartCount(parseInt(data.cart_count));
            
            // Update button states using specific class selectors
            const minusBtn = cartItem.querySelector('.qty-minus');
            const plusBtn = cartItem.querySelector('.qty-plus');
            
            // Update minus button onclick and state
            if (minusBtn) {
                minusBtn.onclick = () => updateQuantity(productId, newQuantity - 1);
                if (newQuantity <= 1) {
                    minusBtn.disabled = true;
                    minusBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    minusBtn.disabled = false;
                    minusBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
            
            // Update plus button onclick and state
            if (plusBtn) {
                plusBtn.onclick = () => updateQuantity(productId, newQuantity + 1);
                // We need to get current stock from the cart item
                const stockText = cartItem.querySelector('.text-sm.text-gray-500').textContent;
                const stock = parseInt(stockText.replace('Stok: ', ''));
                
                if (newQuantity >= stock) {
                    plusBtn.disabled = true;
                    plusBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    plusBtn.disabled = false;
                    plusBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        } else {
            showNotification(data.error || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

function removeFromCart(productId) {
    if (!confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')) {
        return;
    }
    
    fetch(`/cart/remove/${productId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove item from DOM
            const cartItem = document.querySelector(`[data-product-id="${productId}"]`);
            cartItem.remove();
            
            // Update cart count in navbar
            updateCartCount(data.cart_count);
            
            // Show success message
            showNotification(data.message, 'success');
            
            // Reload page if cart is empty
            if (data.cart_count === 0) {
                setTimeout(() => {
                    location.reload();
                }, 1000);
            }
        } else {
            showNotification(data.error || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

function clearCart() {
    if (!confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
        return;
    }
    
    fetch('/cart/clear', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification('Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    });
}

function proceedToCheckout() {
    // For now, just show a message
    showNotification('Fitur checkout akan segera tersedia!', 'info');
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

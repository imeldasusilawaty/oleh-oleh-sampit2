@extends('layouts.app')

@section('title', 'Checkout - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center">
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-primary-600 mr-4">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
            @csrf
            
            <!-- Hidden cart data -->
            @foreach($cartItems as $index => $cartItem)
                <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $cartItem->product->id }}">
                <input type="hidden" name="products[{{ $index }}][quantity]" value="{{ $cartItem->quantity }}">
            @endforeach
            <input type="hidden" name="direct_checkout" id="direct_checkout" value="{{ $directCheckout ?? 0 }}">
            <input type="hidden" name="product_direct_id" id="product_direct_id" value="{{ $productDirectId ?? 0 }}">
            <!-- Hidden shipping data -->
            <input type="hidden" name="delivery_method" id="hidden_delivery_method" value="delivery">
            <input type="hidden" name="shipping_cost" id="hidden_shipping_cost" value="0">
            <input type="hidden" name="shipping_service" id="hidden_shipping_service" value="">
            <input type="hidden" name="courier" id="hidden_courier" value="">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer Information -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembeli</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                                <input type="text" id="customer_name" name="customer_name" 
                                       value="{{ old('customer_name', auth()->user()->name) }}" 
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                                @error('customer_name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                <input type="email" id="customer_email" name="customer_email" 
                                       value="{{ old('customer_email', auth()->user()->email) }}" 
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                                @error('customer_email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Method Selection -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Metode Pengambilan</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <!-- Delivery Option -->
                            <label class="flex items-start space-x-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-primary-300" id="delivery-option">
                                <input type="radio" name="delivery_method" value="delivery" 
                                       class="mt-1 text-primary-600 focus:ring-primary-500" 
                                       onchange="toggleDeliveryMethod()" checked>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <i data-lucide="truck" class="w-5 h-5 text-primary-600"></i>
                                        <span class="font-medium text-gray-900">Kirim ke Alamat</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Produk akan dikirim ke alamat yang Anda pilih</p>
                                </div>
                            </label>
                            
                            <!-- Pickup Option -->
                            <label class="flex items-start space-x-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-primary-300" id="pickup-option">
                                <input type="radio" name="delivery_method" value="pickup" 
                                       class="mt-1 text-primary-600 focus:ring-primary-500" 
                                       onchange="toggleDeliveryMethod()">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <i data-lucide="store" class="w-5 h-5 text-primary-600"></i>
                                        <span class="font-medium text-gray-900">Ambil di Toko</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Ambil produk langsung di toko kami</p>
                                </div>
                            </label>
                        </div>
                        @error('delivery_method')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shipping Information -->
                    <div class="bg-white rounded-lg shadow-sm p-6" id="shipping-section">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-gray-900">Alamat Pengiriman</h2>
                            <button type="button" onclick="openAddressModal()" 
                                    class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center gap-1">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                Tambah Alamat
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Address Selection -->
                            @if($addresses->count() > 0)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Alamat *</label>
                                    <div class="space-y-3" id="address-list">
                                        @foreach($addresses as $address)
                                            <label class="flex items-start space-x-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-primary-300 {{ $address->is_default ? 'border-primary-500 bg-primary-50' : '' }}">
                                                <input type="radio" name="address_id" value="{{ $address->id }}" 
                                                       class="mt-1 text-primary-600 focus:ring-primary-500" 
                                                       {{ $address->is_default ? 'checked' : '' }}
                                                       onchange="selectAddress({{ $address->id }})" required>
                                                <div class="flex-1">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span class="font-medium text-gray-900">{{ $address->label }}</span>
                                                        @if($address->is_default)
                                                            <span class="px-2 py-1 bg-primary-100 text-primary-800 text-xs rounded-full">Default</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-sm text-gray-600 mb-1">{{ $address->recipient_name }} | {{ $address->recipient_phone }}</p>
                                                    <p class="text-sm text-gray-600">{{ $address->full_address }}</p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('address_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            @else
                                <div class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg">
                                    <i data-lucide="map-pin" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                                    <p class="text-gray-600 mb-4">Belum ada alamat tersimpan</p>
                                    <button type="button" onclick="openAddressModal()" 
                                            class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition-colors">
                                        Tambah Alamat Pertama
                                    </button>
                                </div>
                            @endif
                            
                            <!-- Shipping Options -->
                            <div id="shipping-options" class="{{ $addresses->count() == 0 ? 'hidden' : '' }}">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Kurir *</label>
                                <div id="expedition-list" class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                                    <!-- Expeditions will be loaded here -->
                                </div>
                                @error('courier')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                
                                <!-- Shipping Services -->
                                <div id="shipping-services" class="hidden">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Layanan *</label>
                                    <div id="shipping-services-list" class="space-y-2">
                                        <!-- Services will be loaded here -->
                                    </div>
                                    @error('shipping_service')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Loading indicator -->
                                <div id="shipping-loading" class="hidden text-center py-4">
                                    <div class="inline-flex items-center gap-2 text-gray-600">
                                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-primary-600"></div>
                                        <span>Menghitung ongkos kirim...</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                <textarea id="notes" name="notes" rows="2" 
                                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" 
                                          placeholder="Catatan untuk penjual...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Store Pickup Information -->
                    <div class="bg-white rounded-lg shadow-sm p-6 hidden" id="pickup-section">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengambilan di Toko</h2>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start space-x-3">
                                <i data-lucide="map-pin" class="w-5 h-5 text-blue-600 mt-0.5"></i>
                                <div class="flex-1">
                                    <h3 class="font-medium text-blue-900 mb-2">Alamat Toko</h3>
                                    <div class="text-sm text-blue-800 space-y-1">
                                        <p><strong>{{ $settings->website_name ?? 'Oleh-Oleh Sampit' }}</strong></p>
                                        <p>{{ $settings->address ?? 'Alamat toko belum diatur' }}</p>
                                        @if($settings->phone)
                                            <p><i data-lucide="phone" class="w-4 h-4 inline mr-1"></i>{{ $settings->phone }}</p>
                                        @endif
                                        @if($settings->whatsapp)
                                            <p><i data-lucide="message-circle" class="w-4 h-4 inline mr-1"></i>{{ $settings->whatsapp }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-start space-x-3">
                                <i data-lucide="clock" class="w-5 h-5 text-yellow-600 mt-0.5"></i>
                                <div class="flex-1">
                                    <h4 class="font-medium text-yellow-900 mb-1">Jam Operasional</h4>
                                    <p class="text-sm text-yellow-800">Senin - Sabtu: 08.00 - 17.00 WIB</p>
                                    <p class="text-sm text-yellow-800">Minggu: Tutup</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-start space-x-3">
                                <i data-lucide="info" class="w-5 h-5 text-green-600 mt-0.5"></i>
                                <div class="flex-1">
                                    <h4 class="font-medium text-green-900 mb-1">Catatan Penting</h4>
                                    <ul class="text-sm text-green-800 space-y-1">
                                        <li>• Pesanan akan siap diambil dalam 1-2 hari kerja setelah pembayaran dikonfirmasi</li>
                                        <li>• Harap bawa bukti pembayaran dan identitas diri saat pengambilan</li>
                                        <li>• Pesanan akan disimpan maksimal 7 hari setelah siap diambil</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label for="pickup_notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Pengambilan (Opsional)</label>
                            <textarea id="pickup_notes" name="notes" rows="2" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" 
                                      placeholder="Catatan khusus untuk pengambilan di toko...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Metode Pembayaran</h2>
                        
                        <div class="space-y-4">
                            <!-- Manual Transfer -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <label class="flex items-start space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="manual" 
                                           class="mt-1 text-primary-600 focus:ring-primary-500" 
                                           onchange="togglePaymentOptions()" checked>
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <i data-lucide="credit-card" class="w-5 h-5 text-primary-600"></i>
                                            <span class="font-medium text-gray-900">Transfer Bank Manual</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">Transfer ke rekening bank yang tersedia</p>
                                        
                                        <div id="bank-accounts" class="space-y-2">
                                            @foreach($bankAccounts as $bank)
                                                <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-md cursor-pointer hover:bg-gray-100">
                                                    <input type="radio" name="bank_account_id" value="{{ $bank->id }}" 
                                                           class="text-primary-600 focus:ring-primary-500">
                                                    <div class="flex-1">
                                                        <div class="flex items-center space-x-2">
                                                            <span class="font-medium text-gray-900">{{ $bank->bank_name }}</span>
                                                            <span class="text-sm text-gray-600">{{ $bank->account_number }}</span>
                                                        </div>
                                                        <p class="text-sm text-gray-600">a.n. {{ $bank->account_holder }}</p>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('bank_account_id')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </label>
                            </div>

                            <!-- Midtrans -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <label class="flex items-start space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="midtrans" 
                                           class="mt-1 text-primary-600 focus:ring-primary-500" 
                                           onchange="togglePaymentOptions()">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <i data-lucide="smartphone" class="w-5 h-5 text-primary-600"></i>
                                            <span class="font-medium text-gray-900">Pembayaran Digital</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">Bayar dengan berbagai metode digital (E-Wallet, Virtual Account, dll)</p>
                                        
                                        <div class="flex flex-wrap gap-2">
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">GoPay</span>
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">OVO</span>
                                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded">DANA</span>
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">ShopeePay</span>
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded">Virtual Account</span>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <!-- COD -->
                            <div class="border border-gray-200 rounded-lg p-4">
                                <label class="flex items-start space-x-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="cod" 
                                           class="mt-1 text-primary-600 focus:ring-primary-500" 
                                           onchange="togglePaymentOptions()">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <i data-lucide="truck" class="w-5 h-5 text-primary-600"></i>
                                            <span class="font-medium text-gray-900">Bayar di Tempat (COD)</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-3">Bayar tunai saat barang diterima</p>
                                        
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3">
                                            <div class="flex items-start space-x-2">
                                                <i data-lucide="info" class="w-4 h-4 text-yellow-600 mt-0.5 flex-shrink-0"></i>
                                                <div class="text-sm text-yellow-700">
                                                    <p class="font-medium mb-1">Ketentuan COD:</p>
                                                    <ul class="text-xs space-y-1">
                                                        <li>• Siapkan uang pas sesuai total pembayaran</li>
                                                        <li>• Periksa barang sebelum melakukan pembayaran</li>
                                                        <li>• Tersedia untuk area tertentu saja</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('payment_method')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                        
                        <!-- Products -->
                        <div class="space-y-3 mb-6">
                            @foreach($cartItems as $cartItem)
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $cartItem->product->primary_image_url }}" 
                                         alt="{{ $cartItem->product->name }}" 
                                         class="w-12 h-12 object-cover rounded-lg">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $cartItem->product->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $cartItem->quantity }}x</p>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-900">
                                        Rp {{ number_format($cartItem->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Totals -->
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="text-gray-900" id="shipping-cost">-</span>
                            </div>
                            <hr class="border-gray-200">
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-primary-600" id="total-cost">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <!-- Checkout Button -->
                        <button type="submit" 
                                class="w-full bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium">
                            Lanjutkan Pembayaran
                        </button>
                        
                        <!-- Security Info -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i data-lucide="shield-check" class="w-4 h-4 text-green-600"></i>
                                <span>Transaksi Aman & Terpercaya</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Add Address Modal -->
<div id="address-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Tambah Alamat Baru</h3>
                    <button type="button" onclick="closeAddressModal()" class="text-gray-400 hover:text-gray-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <form id="add-address-form" onsubmit="addAddress(event)" class="overflow-y-auto max-h-[65vh]">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="modal_label" class="block text-sm font-medium text-gray-700 mb-1">Label Alamat *</label>
                            <input type="text" id="modal_label" name="label" 
                                   placeholder="Rumah, Kantor, dll" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>
                        
                        <div>
                            <label for="modal_recipient_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima *</label>
                            <input type="text" id="modal_recipient_name" name="recipient_name" 
                                   value="{{ auth()->user()->name }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>
                        
                        <div>
                            <label for="modal_recipient_phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon *</label>
                            <input type="tel" id="modal_recipient_phone" name="recipient_phone" 
                                   placeholder="08xxxxxxxxxx" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>
                        
                        <div>
                            <label for="modal_province" class="block text-sm font-medium text-gray-700 mb-1">Provinsi *</label>
                            <select id="modal_province" name="province_id" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" 
                                    onchange="loadCities()" required>
                                <option value="">Pilih Provinsi</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label for="modal_city" class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten *</label>
                            <select id="modal_city" name="city_id" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                                <option value="">Pilih Kota</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="modal_pos_code" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos *</label>
                            <input type="text" id="modal_pos_code" name="pos_code" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>
                        
                        <div>
                            <label for="modal_detail" class="block text-sm font-medium text-gray-700 mb-1">Detail Alamat *</label>
                            <textarea id="modal_detail" name="detail" rows="3" 
                                      placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" required></textarea>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" id="modal_is_default" name="is_default" value="1" 
                                   class="text-primary-600 focus:ring-primary-500 rounded">
                            <label for="modal_is_default" class="ml-2 text-sm text-gray-700">Jadikan alamat utama</label>
                        </div>
                    </div>
                    
                    <div class="flex gap-3 mt-6">
                        <button type="button" onclick="closeAddressModal()" 
                                class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-md hover:bg-gray-300 transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-primary-600 text-white py-2 px-4 rounded-md hover:bg-primary-700 transition-colors">
                            Simpan Alamat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let subtotal = {{ $subtotal }};
let selectedAddressId = null;
let selectedCourier = null;
let selectedService = null;
let shippingCost = 0;

function togglePaymentOptions() {
    const manualRadio = document.querySelector('input[name="payment_method"][value="manual"]');
    const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');
    const midtransRadio = document.querySelector('input[name="payment_method"][value="midtrans"]');
    const bankAccounts = document.getElementById('bank-accounts');
    
    if (manualRadio && manualRadio.checked) {
        // Show bank accounts for manual transfer
        bankAccounts.style.display = 'block';
        // Make bank account selection required
        document.querySelectorAll('input[name="bank_account_id"]').forEach(input => {
            input.required = true;
        });
    } else {
        // Hide bank accounts for COD and Midtrans
        bankAccounts.style.display = 'none';
        // Remove bank account requirement
        document.querySelectorAll('input[name="bank_account_id"]').forEach(input => {
            input.required = false;
            input.checked = false;
        });
    }
    
    // Update checkout button text based on payment method
    const checkoutButton = document.querySelector('button[type="submit"]');
    if (codRadio && codRadio.checked) {
        checkoutButton.textContent = 'Buat Pesanan COD';
    } else if (midtransRadio && midtransRadio.checked) {
        checkoutButton.textContent = 'Lanjutkan Pembayaran';
    } else {
        checkoutButton.textContent = 'Lanjutkan Pembayaran';
    }
}

// Address Modal Functions
function openAddressModal() {
    document.getElementById('address-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAddressModal() {
    document.getElementById('address-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    // Reset form
    document.getElementById('add-address-form').reset();
    document.getElementById('modal_city').innerHTML = '<option value="">Pilih Kota</option>';
}

// Load cities based on selected province
function loadCities() {
    const provinceId = document.getElementById('modal_province').value;
    const citySelect = document.getElementById('modal_city');
    
    if (!provinceId) {
        citySelect.innerHTML = '<option value="">Pilih Kota</option>';
        return;
    }
    
    citySelect.innerHTML = '<option value="">Loading...</option>';
    
    fetch(`/api/cities/${provinceId}`)
        .then(response => response.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">Pilih Kota</option>';
            data.forEach(city => {
                citySelect.innerHTML += `<option value="${city.id}">${city.name}</option>`;
            });
        })
        .catch(error => {
            console.error('Error loading cities:', error);
            citySelect.innerHTML = '<option value="">Error loading cities</option>';
        });
}

// Add new address
function addAddress(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const submitButton = event.target.querySelector('button[type="submit"]');
    
    submitButton.disabled = true;
    submitButton.textContent = 'Menyimpan...';
    
    fetch('/api/addresses', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload the page to show new address
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to save address'));
        }
    })
    .catch(error => {
        console.error('Error adding address:', error);
        alert('Error adding address');
    })
    .finally(() => {
        submitButton.disabled = false;
        submitButton.textContent = 'Simpan Alamat';
    });
}

// Select address and fetch expeditions
function selectAddress(addressId) {
    selectedAddressId = addressId;
    
    // Reset shipping options
    document.getElementById('shipping-services').classList.add('hidden');
    document.getElementById('expedition-list').innerHTML = '';
    
    // Show shipping options and fetch expeditions
    document.getElementById('shipping-options').classList.remove('hidden');
    fetchExpeditions();
}

// Fetch available expeditions
function fetchExpeditions() {
    if (!selectedAddressId) return;
    
    // Show loading
    document.getElementById('shipping-loading').classList.remove('hidden');
    document.getElementById('expedition-list').innerHTML = '<div class="col-span-3 text-center text-gray-600">Memuat kurir...</div>';
    
    const data = {
        address_id: selectedAddressId,
        weight: {{ $totalWeight }},
        item_value: {{ $subtotal }}
    };
    
    fetch('/api/expeditions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('shipping-loading').classList.add('hidden');
        
        if (data.success && data.expeditions) {
            displayExpeditions(data.expeditions);
        } else {
            document.getElementById('expedition-list').innerHTML = '<div class="col-span-3 text-center text-red-600">Error: ' + (data.message || 'Gagal memuat kurir') + '</div>';
        }
    })
    .catch(error => {
        console.error('Error fetching expeditions:', error);
        document.getElementById('shipping-loading').classList.add('hidden');
        document.getElementById('expedition-list').innerHTML = '<div class="col-span-3 text-center text-red-600">Error memuat kurir</div>';
    });
}

// Display available expeditions
function displayExpeditions(expeditions) {
    const expeditionList = document.getElementById('expedition-list');
    expeditionList.innerHTML = '';
    
    expeditions.forEach(expedition => {
        const expeditionHtml = `
            <label class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-primary-300">
                <input type="radio" name="courier" value="${expedition.code}" 
                       class="text-primary-600 focus:ring-primary-500" 
                       onchange="selectExpedition('${expedition.code}')" required>
                <span class="font-medium text-gray-900">${expedition.name}</span>
            </label>
        `;
        expeditionList.innerHTML += expeditionHtml;
    });
}

// Select expedition and fetch services
function selectExpedition(expeditionCode) {
    selectedCourier = expeditionCode;
    
    // Show loading
    document.getElementById('shipping-loading').classList.remove('hidden');
    document.getElementById('shipping-services').classList.add('hidden');
    
    const data = {
        address_id: selectedAddressId,
        courier: selectedCourier,
        weight: {{ $totalWeight }},
        item_value: {{ $subtotal }}
    };
    
    fetch('/api/shipping-cost', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('shipping-loading').classList.add('hidden');
        
        if (data.success && data.services) {
            displayShippingServices(data.services);
        } else {
            alert('Error calculating shipping cost: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error calculating shipping:', error);
        document.getElementById('shipping-loading').classList.add('hidden');
        alert('Error calculating shipping cost');
    });
}

// Display shipping services
function displayShippingServices(services) {
    const servicesList = document.getElementById('shipping-services-list');
    servicesList.innerHTML = '';
    
    services.forEach(service => {
        const serviceHtml = `
            <label class="flex items-center justify-between p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-primary-300">
                <div class="flex items-center space-x-3">
                    <input type="radio" name="shipping_service" value="${service.service}" 
                           data-cost="${service.cost}" data-etd="${service.etd}"
                           class="text-primary-600 focus:ring-primary-500" 
                           onchange="selectShippingService(${service.cost}, '${service.service}', '${service.etd}')" required>
                    <div>
                        <div class="font-medium text-gray-900">${service.service}</div>
                        <div class="text-sm text-gray-600">${service.description}</div>
                        <div class="text-xs text-gray-500">Estimasi: ${service.etd}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(service.cost)}</div>
                </div>
            </label>
        `;
        servicesList.innerHTML += serviceHtml;
    });
    
    document.getElementById('shipping-services').classList.remove('hidden');
}

// Select shipping service and update total
function selectShippingService(cost, service, etd) {
    shippingCost = cost;
    selectedService = service;
    
    // Update shipping cost display
    document.getElementById('shipping-cost').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(cost);
    
    // Update total cost
    const total = subtotal + cost;
    document.getElementById('total-cost').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    
    // Create complete shipping description with ETD
    const shippingDescription = selectedCourier + ' - ' + service + ' (' + etd + ')';
    
    // Update hidden form fields
    document.getElementById('hidden_shipping_cost').value = cost;
    document.getElementById('hidden_shipping_service').value = shippingDescription;
    document.getElementById('hidden_courier').value = selectedCourier;
}

// Toggle delivery method (delivery vs pickup)
function toggleDeliveryMethod() {
    const method = document.querySelector('input[name="delivery_method"]:checked').value;
    const shippingSection = document.getElementById('shipping-section');
    const pickupSection = document.getElementById('pickup-section');
    
    if (method === 'pickup') {
        // Disable inputs inside shipping section
        document.querySelectorAll('#shipping-section input, #shipping-section select').forEach(el => {
            el.required = false;
            el.disabled = true;
        });
        // Hide shipping address & options
        shippingSection.classList.add('hidden');
        pickupSection.classList.remove('hidden');
        
        // Reset shipping related values
        shippingCost = 0;
        document.getElementById('shipping-cost').textContent = 'Rp 0';
        document.getElementById('total-cost').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
        
        // Update hidden fields
        document.getElementById('hidden_delivery_method').value = 'pickup';
        document.getElementById('hidden_shipping_cost').value = 0;
        document.getElementById('hidden_shipping_service').value = 'Ambil di Toko';
        document.getElementById('hidden_courier').value = 'pickup';
    } else {
        // Enable inputs back for delivery
        document.querySelectorAll('#shipping-section input, #shipping-section select').forEach(el => {
            el.disabled = false;
            if (el.hasAttribute('required')) {
                el.required = true;
            }
        });
        // Show shipping address section
        shippingSection.classList.remove('hidden');
        pickupSection.classList.add('hidden');
        
        document.getElementById('hidden_delivery_method').value = 'delivery';
        
        // Reset cost display
        document.getElementById('shipping-cost').textContent = '-';
        document.getElementById('total-cost').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePaymentOptions();
    toggleDeliveryMethod();
    
    // Auto-select default address if exists
    const defaultAddress = document.querySelector('input[name="address_id"]:checked');
    if (defaultAddress) {
        selectAddress(defaultAddress.value);
    }
});
</script>
@endsection

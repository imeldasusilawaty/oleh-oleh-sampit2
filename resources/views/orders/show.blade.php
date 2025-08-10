@extends('layouts.app')

@section('title', 'Detail Pesanan - ' . $order->order_number)

@section('content')
@php
    $shippingMethod = $order->shipping_method ;
@endphp
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-primary-600 mr-4">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                        <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                    </div>
                </div>
                
                <!-- Status Badges -->
                <div class="flex space-x-2">
                    @if($order->status === 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">
                            Menunggu Konfirmasi
                        </span>
                    @elseif($order->status === 'processing')
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            Sedang Diproses
                        </span>
                    @elseif($order->status === 'shipped')
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                            {{ $shippingMethod === 'Ambil di Toko' ? 'Siap diambil' : 'Dalam Pengiriman' }}
                        </span>
                    @elseif($order->status === 'delivered')
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                            {{ $shippingMethod === 'Ambil di Toko' ? 'Sudah diambil' : 'Pesanan Selesai' }}
                        </span>
                    @elseif($order->status === 'cancelled')
                        <span class="px-3 py-1 bg-red-100 text-red-800 text-sm font-medium rounded-full">
                            Dibatalkan
                        </span>
                    @endif
                    
                    @if($order->payment_status === 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">
                            Belum Bayar
                        </span>
                    @elseif($order->payment_status === 'waiting_confirmation')
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            Menunggu Konfirmasi Pembayaran
                        </span>
                    @elseif($order->payment_status === 'paid')
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                            Pembayaran Lunas
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Timeline -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Pesanan</h2>
                    
                    <div class="relative">
                        <div class="absolute left-4 top-6 bottom-0 w-0.5 bg-gray-200"></div>
                        
                        <div class="space-y-6">
                            <!-- Order Placed -->
                            <div class="relative flex items-start">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center relative z-10">
                                    <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Pesanan Dibuat</h3>
                                    <p class="text-sm text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            
                            <!-- Payment -->
                            <div class="relative flex items-start">
                                @if($order->payment_status === 'paid')
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->payment_status === 'cod')
                                    <div class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="banknote" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->payment_status === 'waiting_confirmation')
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="clock" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->payment_status === 'failed')
                                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="x" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->payment_status === 'expired')
                                    <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="clock-x" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->payment_status === 'cancelled')
                                    <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="x-circle" class="w-4 h-4 text-white"></i>
                                    </div>
                                @else
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="credit-card" class="w-4 h-4 text-gray-600"></i>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Pembayaran</h3>
                                    @if($order->payment_status === 'paid')
                                        <p class="text-sm text-gray-600">Pembayaran dikonfirmasi - {{ $order->paid_at?->format('d M Y, H:i') }}</p>
                                    @elseif($order->payment_status === 'cod')
                                        <p class="text-sm text-gray-600">Bayar saat barang diterima (COD)</p>
                                    @elseif($order->payment_status === 'waiting_confirmation')
                                        <p class="text-sm text-gray-600">Menunggu konfirmasi pembayaran</p>
                                    @elseif($order->payment_status === 'failed')
                                        <p class="text-sm text-red-600">Pembayaran gagal</p>
                                    @elseif($order->payment_status === 'expired')
                                        <p class="text-sm text-gray-600">Pembayaran kedaluwarsa</p>
                                    @elseif($order->payment_status === 'cancelled')
                                        <p class="text-sm text-gray-600">Pembayaran dibatalkan</p>
                                    @else
                                        <p class="text-sm text-gray-600">Menunggu pembayaran</p>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Processing -->
                            <div class="relative flex items-start">
                                @if(in_array($order->status, ['processing', 'shipped', 'delivered']))
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->status === 'pending' && in_array($order->payment_status, ['paid', 'cod']))
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="clock" class="w-4 h-4 text-white"></i>
                                    </div>
                                @else
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="package" class="w-4 h-4 text-gray-600"></i>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Pesanan Diproses</h3>
                                    @if(in_array($order->status, ['processing', 'shipped', 'delivered']))
                                        <p class="text-sm text-gray-600">Pesanan sedang disiapkan</p>
                                    @elseif($order->payment_status === 'cod')
                                        <p class="text-sm text-gray-600">Pesanan COD siap diproses</p>
                                    @else
                                        <p class="text-sm text-gray-600">Menunggu konfirmasi pembayaran</p>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Shipped -->
                            <div class="relative flex items-start">
                                @if(in_array($order->status, ['shipped', 'delivered']))
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                    </div>
                                @elseif($order->status === 'processing')
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="clock" class="w-4 h-4 text-white"></i>
                                    </div>
                                @else
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="truck" class="w-4 h-4 text-gray-600"></i>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Pesanan {{ $shippingMethod }}</h3>
                                    
                                    @if(in_array($order->status, ['shipped', 'delivered']))
                                        <p class="text-sm text-gray-600">{{ $shippingMethod === 'Ambil di Toko' ? 'Siap diambil' : 'Pesanan dalam perjalanan' }} - {{ $order->shipped_at?->format('d M Y, H:i') }}</p>
                                        @if($order->no_resi)
                                            <p class="text-sm text-primary-600">Resi: {{ $order->no_resi }}</p>
                                        @endif
                                    @else
                                        <p class="text-sm text-gray-600">{{ $shippingMethod === 'Ambil di Toko' ? 'Siap diambil' : 'Pesanan akan segera dikirim' }}</p>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Delivered -->
                            <div class="relative flex items-start">
                                @if($order->status === 'delivered')
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                    </div>
                                @else
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center relative z-10">
                                        <i data-lucide="home" class="w-4 h-4 text-gray-600"></i>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Pesanan Diterima</h3>
                                    @if($order->status === 'delivered')
                                        <p class="text-sm text-gray-600">{{ $shippingMethod === 'Ambil di Toko' ? 'Pesanan telah diambil' : 'Pesanan telah diterima' }} - {{ $order->delivered_at?->format('d M Y, H:i') }}</p>
                                    @else
                                        <p class="text-sm text-gray-600">{{ $shippingMethod === 'Ambil di Toko' ? 'Siap diambil' : 'Pesanan akan segera sampai' }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Produk yang Dipesan</h2>
                    
                    <div class="space-y-4">
                        @foreach($order->orderDetails as $detail)
                            <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                                <img src="{{ $detail->product->image }}" 
                                     alt="{{ $detail->product->name }}" 
                                     class="w-16 h-16 object-cover rounded-lg">
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-900">{{ $detail->product->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $detail->quantity }}x @ Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</p>
                                    @if($detail->product->description)
                                        <p class="text-sm text-gray-500 mt-1">{{ Str::limit($detail->product->description, 100) }}</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">
                                        Rp {{ number_format($detail->total_price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shipping Information -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengiriman</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Penerima</h3>
                            <p class="text-gray-600">{{ $order->orderDestination->recipient_name }}</p>
                            <p class="text-gray-600">{{ $order->orderDestination->recipient_phone }}</p>
                            <p class="text-gray-600">{{ $order->user->email }}</p>
                        </div>
                        
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Alamat Pengiriman</h3>
                            <p class="text-gray-600">{{ $order->orderDestination->address }}</p>
                            <p class="text-gray-600">{{ $order->orderDestination->city->name }}, {{ $order->orderDestination->postal_code }}</p>
                            <p class="text-gray-600">{{ $order->orderDestination->province->name }}</p>
                        </div>
                    </div>
                    
                    @if($order->notes)
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <h3 class="font-medium text-gray-900 mb-2">Catatan</h3>
                            <p class="text-gray-600">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal ({{ $order->orderDetails->sum('quantity') }} item)</span>
                            <span class="text-gray-900">Rp {{ number_format($order->orderDetails->sum('total_price'), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <div>
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="text-xs text-gray-500 block">{{ $order->shipping_method }}</span>
                            </div>
                            <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <hr class="border-gray-200">
                        <div class="flex justify-between text-lg font-bold">
                            <span class="text-gray-900">Total</span>
                            <span class="text-primary-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <!-- Payment Info -->
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <h3 class="font-medium text-gray-900 mb-2">Metode Pembayaran</h3>
                        @if($order->payment_method === 'manual')
                            <div class="flex items-center space-x-2">
                                <i data-lucide="credit-card" class="w-4 h-4 text-gray-600"></i>
                                <span class="text-sm text-gray-600">Transfer Bank Manual</span>
                            </div>
                            @if($order->bankAccount)
                                <p class="text-sm text-gray-600 mt-1">{{ $order->bankAccount->bank_name }} - {{ $order->bankAccount->account_number }}</p>
                            @endif
                        @else
                            <div class="flex items-center space-x-2">
                                <i data-lucide="smartphone" class="w-4 h-4 text-gray-600"></i>
                                <span class="text-sm text-gray-600">Pembayaran Digital</span>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        @if($order->payment_status === 'pending')
                            @if($order->payment_method === 'manual')
                                <a href="{{ route('checkout.payment', $order->id) }}" 
                                   class="w-full bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium text-center block">
                                    Bayar Sekarang
                                </a>
                            @else
                                <a href="{{ route('checkout.midtrans', $order->id) }}" 
                                   class="w-full bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium text-center block">
                                    Lanjutkan Pembayaran
                                </a>
                            @endif
                        @endif
                        
                        @if($order->status === 'pending')
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                        class="w-full bg-red-600 text-white py-3 px-4 rounded-md hover:bg-red-700 transition-colors duration-200 font-medium">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('orders.index') }}" 
                           class="w-full bg-gray-200 text-gray-800 py-3 px-4 rounded-md hover:bg-gray-300 transition-colors duration-200 font-medium text-center block">
                            Kembali ke Daftar Pesanan
                        </a>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm py-6">
                        <h3 class="font-medium text-gray-900 mb-3">Butuh Bantuan?</h3>
                        <div class="space-y-2">
                            <a href="#" class="flex items-center text-sm text-gray-600 hover:text-primary-600">
                                <i data-lucide="message-circle" class="w-4 h-4 mr-2"></i>
                                Chat dengan Customer Service
                            </a>
                            <a href="#" class="flex items-center text-sm text-gray-600 hover:text-primary-600">
                                <i data-lucide="phone" class="w-4 h-4 mr-2"></i>
                                Hubungi via Telepon
                            </a>
                            <a href="#" class="flex items-center text-sm text-gray-600 hover:text-primary-600">
                                <i data-lucide="help-circle" class="w-4 h-4 mr-2"></i>
                                FAQ & Bantuan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Pesanan Saya</h1>
                
                <!-- Filter Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('orders.index') }}" 
                       class="px-4 py-2 text-sm font-medium rounded-md {{ !request('status') && !request('payment_status') ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition-colors">
                        Semua
                    </a>
                    <a href="{{ route('orders.index', ['payment_status' => 'pending']) }}" 
                       class="px-4 py-2 text-sm font-medium rounded-md {{ request('payment_status') === 'pending' ? 'bg-yellow-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition-colors">
                        Belum Bayar
                    </a>
                    <a href="{{ route('orders.index', ['status' => 'processing']) }}" 
                       class="px-4 py-2 text-sm font-medium rounded-md {{ request('status') === 'processing' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition-colors">
                        Diproses
                    </a>
                    <a href="{{ route('orders.index', ['status' => 'shipped']) }}" 
                       class="px-4 py-2 text-sm font-medium rounded-md {{ request('status') === 'shipped' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition-colors">
                        Dikirim
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <!-- Order Header -->
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                    
                                    <!-- Status Badges -->
                                    <div class="flex space-x-2">
                                        @if($order->order_status === 'pending')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                                Menunggu
                                            </span>
                                        @elseif($order->order_status === 'processing')
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                                Diproses
                                            </span>
                                        @elseif($order->order_status === 'shipped')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                                Dikirim
                                            </span>
                                        @elseif($order->order_status === 'delivered')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                                Selesai
                                            </span>
                                        @elseif($order->order_status === 'cancelled')
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                                Dibatalkan
                                            </span>
                                        @endif
                                        
                                        @if($order->payment_status === 'pending')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                                Belum Bayar
                                            </span>
                                        @elseif($order->payment_status === 'waiting_confirmation')
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                                Menunggu Konfirmasi
                                            </span>
                                        @elseif($order->payment_status === 'cod')
                                            <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">
                                                COD
                                            </span>
                                        @elseif($order->payment_status === 'paid')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                                Lunas
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="text-right">
                                    <p class="text-lg font-bold text-primary-600">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-sm text-gray-600">{{ $order->orderDetails->count() }} item</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <div class="px-6 py-4">
                            <div class="space-y-3">
                                @foreach($order->orderDetails->take(3) as $detail)
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $detail->product->image }}" 
                                             alt="{{ $detail->product->name }}" 
                                             class="w-12 h-12 object-cover rounded-lg">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $detail->product->name }}</p>
                                            <p class="text-sm text-gray-600">{{ $detail->quantity }}x @ Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</p>
                                        </div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            Rp {{ number_format($detail->total_price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                @endforeach
                                
                                @if($order->orderDetails->count() > 3)
                                    <p class="text-sm text-gray-600 text-center py-2">
                                        +{{ $order->orderDetails->count() - 3 }} produk lainnya
                                    </p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Order Actions -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex space-x-3">
                                    @if($order->payment_status === 'pending' && $order->payment_method === 'manual')
                                        <a href="{{ route('checkout.payment', $order->id) }}" 
                                           class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-primary-700 transition-colors">
                                            Bayar Sekarang
                                        </a>
                                    @elseif($order->payment_status === 'pending' && $order->payment_method === 'midtrans')
                                        <a href="{{ route('checkout.midtrans', $order->id) }}" 
                                           class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-primary-700 transition-colors">
                                            Lanjutkan Pembayaran
                                        </a>
                                    @endif
                                    
                                    @if($order->order_status === 'pending')
                                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    onclick="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                                    class="bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-700 transition-colors">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                
                                <a href="{{ route('orders.show', $order->id) }}" 
                                   class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $orders->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="shopping-bag" class="w-12 h-12 text-gray-400"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Pesanan</h2>
                <p class="text-gray-600 mb-6">Anda belum memiliki pesanan. Mulai berbelanja sekarang!</p>
                
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('products.index') }}" 
                       class="bg-primary-600 text-white px-6 py-3 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium">
                        Mulai Belanja
                    </a>
                    <a href="{{ route('categories.index') }}" 
                       class="bg-gray-200 text-gray-800 px-6 py-3 rounded-md hover:bg-gray-300 transition-colors duration-200 font-medium">
                        Lihat Kategori
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

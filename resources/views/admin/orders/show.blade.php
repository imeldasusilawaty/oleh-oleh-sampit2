@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)
@section('page-title', 'Detail Pesanan #' . $order->order_number)
@section('page-description', 'Informasi lengkap pesanan pelanggan')

@section('page-actions')
<div class="flex space-x-3">
    <a href="{{ route('admin.orders.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white">
        <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i>
        Kembali
    </a>
    @if($order->status !== 'cancelled' && $order->status !== 'delivered')
        <button onclick="updateOrderStatus()" class="btn bg-primary-600 hover:bg-primary-700 text-white">
            <i data-lucide="edit" class="h-4 w-4 mr-2"></i>
            Update Status
        </button>
    @endif
    <button onclick="window.print()" class="btn bg-green-600 hover:bg-green-700 text-white">
        <i data-lucide="printer" class="h-4 w-4 mr-2"></i>
        Cetak
    </button>
</div>
@endsection

@section('content')
@php
    $shippingMethod = $order->shipping_method === 'Ambil di Toko' ? 'Siap diambil' : 'Dikirim';
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Items -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Item Pesanan</h3>
            
            <div class="space-y-4">
                @foreach($order->orderDetails as $item)
                    <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                        <img src="{{ $item->product->primary_image_url }}" 
                                 alt="{{ $item->product_name }}" 
                                 class="h-16 w-16 object-cover rounded-md">
                        
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900">{{ $item->product_name }}</h4>
                            @if($item->product)
                                <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                            @endif
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-sm text-gray-600">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                                <span class="text-sm font-medium text-gray-900">Rp {{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Order Summary -->
            <div class="mt-6 border-t border-gray-200 pt-6">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($order->shipping_cost > 0)
                        <div class="flex justify-between text-sm">
                            <div class="flex flex-col">
                                <span class="text-gray-600">Ongkos Kirim:</span>
                                <span class="text-xs text-gray-500">{{ $order->shipping_method }}</span>
                            </div>
                            <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($order->tax > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pajak:</span>
                            <span class="text-gray-900">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($order->discount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Diskon:</span>
                            <span class="text-red-600">-Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-medium border-t border-gray-200 pt-2">
                        <span class="text-gray-900">Total:</span>
                        <span class="text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Information -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Informasi Pengiriman</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Alamat Pengiriman</h4>
                    <div class="text-sm text-gray-900">
                        <p class="font-medium">{{ $order->orderDestination->recipient_name }}</p>
                        <p>{{ $order->orderDestination->recipient_phone }}</p>
                        <p class="mt-2">{{ $order->orderDestination->address }}</p>
                        <p>{{ $order->orderDestination->city->name }}, {{ $order->orderDestination->province->name }}</p>
                        <p>{{ $order->orderDestination->postal_code }}</p>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Detail Pengiriman</h4>
                    <div class="space-y-2 text-sm">
                        @if($order->shipping_method)
                            <div>
                                <span class="text-gray-600">Layanan:</span>
                                <span class="text-gray-900 ml-2">{{ $order->shipping_method }}</span>
                            </div>
                        @endif
                        @if($order->shipping_cost > 0)
                            <div>
                                <span class="text-gray-600">Biaya:</span>
                                <span class="text-gray-900 ml-2">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($order->no_resi)
                            <div>
                                <span class="text-gray-600">Resi:</span>
                                <span class="text-gray-900 ml-2 font-mono">{{ $order->no_resi }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($order->notes)
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Catatan Pesanan</h4>
                    <p class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md">{{ $order->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Order Status -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Status Pesanan</h3>
            
            <div class="space-y-4">
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'confirmed' => 'bg-blue-100 text-blue-800',
                        'processing' => 'bg-indigo-100 text-indigo-800',
                        'shipped' => 'bg-purple-100 text-purple-800',
                        'delivered' => 'bg-green-100 text-green-800',
                        'cancelled' => 'bg-red-100 text-red-800',
                        'cod' => 'bg-gray-100 text-gray-800',
                        'waiting_confirmation' => 'bg-gray-100 text-gray-800',
                        'failed' => 'bg-red-100 text-red-800',
                        'refunded' => 'bg-gray-100 text-gray-800',
                        'expired' => 'bg-red-100 text-red-800',
                    ];
                    $statusLabels = [
                        'pending' => 'Pending',
                        'confirmed' => 'Dikonfirmasi',
                        'processing' => 'Diproses',
                        'shipped' => $shippingMethod,
                        'delivered' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        'cod' => 'COD',
                        'waiting_confirmation' => 'Menunggu Konfirmasi',
                        'failed' => 'Gagal',
                        'refunded' => 'Dikembalikan',
                        'expired' => 'Kadaluarsa',
                    ];
                @endphp
                
                <div>
                    <span class="text-sm text-gray-600">Status Pesanan:</span>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                @php
                    $paymentStatusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'paid' => 'bg-green-100 text-green-800',
                        'failed' => 'bg-red-100 text-red-800',
                        'cancelled' => 'bg-gray-100 text-gray-800',
                        'cod' => 'bg-gray-100 text-gray-800',
                        'waiting_confirmation' => 'bg-gray-100 text-gray-800',
                        'expired' => 'bg-red-100 text-red-800',
                        'delivered' => 'bg-green-100 text-green-800',
                        'refunded' => 'bg-gray-100 text-gray-800',
                    ];
                    $paymentStatusLabels = [
                        'pending' => 'Pending',
                        'paid' => 'Lunas',
                        'failed' => 'Gagal',
                        'cancelled' => 'Dibatalkan',
                        'cod' => 'COD',
                        'waiting_confirmation' => 'Menunggu Konfirmasi',
                        'expired' => 'Kadaluarsa',
                        'delivered' => 'Selesai',
                        'refunded' => 'Dikembalikan',
                    ];
                @endphp
                
                <div>
                    <span class="text-sm text-gray-600">Status Pembayaran:</span>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $paymentStatusColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>

                @if($order->payment_method)
                    <div>
                        <span class="text-sm text-gray-600">Metode Pembayaran:</span>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $order->payment_method }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Customer Information -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Pelanggan</h3>
            
            <div class="space-y-3">
                <div>
                    <span class="text-sm text-gray-600">Nama:</span>
                    <p class="text-sm font-medium text-gray-900">{{ $order->user->name }}</p>
                </div>
                <div>
                    <span class="text-sm text-gray-600">Email:</span>
                    <p class="text-sm text-gray-900">{{ $order->user->email }}</p>
                </div>
                @if($order->user->phone)
                    <div>
                        <span class="text-sm text-gray-600">Telepon:</span>
                        <p class="text-sm text-gray-900">{{ $order->user->phone }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Timeline -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Timeline Pesanan</h3>
            
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="h-2 w-2 bg-blue-600 rounded-full"></div>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Pesanan Dibuat</p>
                        <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                @if($order->confirmed_at)
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-2 w-2 bg-green-600 rounded-full"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Pesanan Dikonfirmasi</p>
                            <p class="text-sm text-gray-500">{{ $order->confirmed_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                @endif
                
                @if($order->shipped_at)
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-2 w-2 bg-purple-600 rounded-full"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Pesanan {{ $shippingMethod }}</p>
                            <p class="text-sm text-gray-500">{{ $order->shipped_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                @endif
                
                @if($order->delivered_at)
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-2 w-2 bg-green-600 rounded-full"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Pesanan Selesai</p>
                            <p class="text-sm text-gray-500">{{ $order->delivered_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Update Status Pesanan</h3>
            <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
        </div>
        
        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="space-y-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Pesanan</label>
                    <select name="status" id="status" class="input" required>
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>{{ $shippingMethod }}</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                
                <div>
                    <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                    <select name="payment_status" id="payment_status" class="input" required>
                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Gagal</option>
                        <option value="cancelled" {{ $order->payment_status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                
                <div id="tracking-field" class="{{ $order->status === 'shipped' ? '' : 'hidden' }}">
                    <label for="tracking_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Resi</label>
                    <input type="text" 
                           name="no_resi" 
                           id="no_resi"
                           value="{{ $order->no_resi }}"
                           class="input"
                           placeholder="Masukkan nomor resi">
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeStatusModal()" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                    Batal
                </button>
                <button type="submit" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                    <i data-lucide="save" class="h-4 w-4 mr-2"></i>
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Show/hide tracking number field based on status
    document.getElementById('status').addEventListener('change', function() {
        const trackingField = document.getElementById('tracking-field');
        const shippingMethod = "{{ $order->shipping_method }}";
        if (this.value === 'shipped' && shippingMethod !== 'Ambil di Toko') {
            trackingField.classList.remove('hidden');
        } else {
            trackingField.classList.add('hidden');
        }
    });

    // Update order status modal
    function updateOrderStatus() {
        document.getElementById('statusModal').classList.remove('hidden');
    }

    // Close status modal
    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('statusModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStatusModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeStatusModal();
        }
    });
</script>
@endpush

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }
        
        body {
            font-size: 12px;
        }
        
        .shadow {
            box-shadow: none !important;
        }
        
        .rounded-lg {
            border-radius: 0 !important;
        }
    }
</style>
@endpush
@endsection

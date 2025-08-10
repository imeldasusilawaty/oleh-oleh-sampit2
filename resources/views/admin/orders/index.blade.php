@extends('layouts.admin')

@section('title', 'Pesanan')
@section('page-title', 'Pesanan')
@section('page-description', 'Kelola pesanan pelanggan')

@section('content')
<!-- Filters -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="space-y-4 md:space-y-0 md:flex md:items-end md:space-x-4">
        <div class="flex-1">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
            <input type="text" 
                   name="search" 
                   id="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nomor pesanan, nama pelanggan..."
                   class="input">
        </div>
        
        <div class="w-full md:w-48">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Pesanan</label>
            <select name="status" id="status" class="input">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Dikirim / Siap diambil</option>
                <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Selesai / Sudah diambil</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="w-full md:w-48">
            <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
            <select name="payment_status" id="payment_status" class="input">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                <option value="cancelled" {{ request('payment_status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        
        <div class="flex space-x-2">
            <button type="submit" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="search" class="h-4 w-4 mr-2"></i>
                Cari
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                <i data-lucide="x" class="h-4 w-4 mr-2"></i>
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Desktop Table -->
<div class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Pesanan
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Pelanggan
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Total
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Pembayaran
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Tanggal
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Aksi
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">#{{ $order->order_number }}</div>
                        <div class="text-sm text-gray-500">{{ $order->orderDetails->count() }} item</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $order->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'confirmed' => 'bg-blue-100 text-blue-800',
                                'processing' => 'bg-indigo-100 text-indigo-800',
                                'shipped' => 'bg-purple-100 text-purple-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                            $shippingMethod = $order->shipping_method === 'Ambil di Toko' ? 'Siap diambil' : 'Dikirim';
                            $statusLabels = [
                                'pending' => 'Pending',
                                'confirmed' => 'Dikonfirmasi',
                                'processing' => 'Diproses',
                                'shipped' => $shippingMethod,
                                'delivered' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $paymentStatusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                                'cancelled' => 'bg-gray-100 text-gray-800',
                                'cod' => 'bg-green-100 text-green-800',
                                'waiting_confirmation' => 'bg-yellow-100 text-yellow-800',
                                'expired' => 'bg-red-100 text-red-800',
                            ];
                            $paymentStatusLabels = [
                                'pending' => 'Pending',
                                'paid' => 'Lunas',
                                'failed' => 'Gagal',
                                'cancelled' => 'Dibatalkan',
                                'cod' => 'COD',
                                'waiting_confirmation' => 'Menunggu Konfirmasi',
                                'expired' => 'Expired',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $paymentStatusColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $order->created_at->format('d/m/Y') }}</div>
                        <div class="text-sm text-gray-500">{{ $order->created_at->format('H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button onclick="showOrderDetail({{ $order->id }})" 
                                    class="text-primary-600 hover:text-primary-900">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                            <a href="{{ route('admin.orders.show', $order) }}" 
                               target="_blank"
                               class="text-indigo-600 hover:text-indigo-900">
                                <i data-lucide="external-link" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <i data-lucide="shopping-bag" class="h-12 w-12 mx-auto mb-4 text-gray-400"></i>
                            <p class="text-lg font-medium">Belum ada pesanan</p>
                            <p class="mt-1">Pesanan pelanggan akan muncul di sini</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Cards -->
<div class="md:hidden space-y-4">
    @forelse($orders as $order)
        <div class="bg-white shadow rounded-lg p-4">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">#{{ $order->order_number }}</h3>
                    <p class="text-sm text-gray-600">{{ $order->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-lg font-medium text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">{{ $order->orderDetails->count() }} item</p>
                </div>
            </div>
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex space-x-2">
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'confirmed' => 'bg-blue-100 text-blue-800',
                            'processing' => 'bg-indigo-100 text-indigo-800',
                            'shipped' => 'bg-purple-100 text-purple-800',
                            'delivered' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            'cod' => 'bg-green-100 text-green-800',
                            'waiting_confirmation' => 'bg-yellow-100 text-yellow-800',
                            'expired' => 'bg-red-100 text-red-800',
                        ];
                        $statusLabels = [
                            'pending' => 'Pending',
                            'confirmed' => 'Dikonfirmasi',
                            'processing' => 'Diproses',
                            'shipped' => $shippingMethod === 'Ambil di Toko' ? 'Siap diambil' : 'Dikirim',
                            'delivered' => $shippingMethod === 'Ambil di Toko' ? 'Sudah diambil' : 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            'cod' => 'COD',
                            'waiting_confirmation' => 'Menunggu Konfirmasi',
                            'expired' => 'Expired',
                        ];
                        $paymentStatusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'paid' => 'bg-green-100 text-green-800',
                            'failed' => 'bg-red-100 text-red-800',
                            'cancelled' => 'bg-gray-100 text-gray-800',
                            'cod' => 'bg-green-100 text-green-800',
                            'waiting_confirmation' => 'bg-yellow-100 text-yellow-800',
                            'expired' => 'bg-red-100 text-red-800',
                        ];
                        $paymentStatusLabels = [
                            'pending' => 'Pending',
                            'paid' => 'Lunas',
                            'failed' => 'Gagal',
                            'cancelled' => 'Dibatalkan',
                            'cod' => 'COD',
                            'waiting_confirmation' => 'Menunggu Konfirmasi',
                            'expired' => 'Expired',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $paymentStatusColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-2">
                <button onclick="showOrderDetail({{ $order->id }})" 
                        class="btn bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm">
                    <i data-lucide="eye" class="h-4 w-4 mr-1"></i>
                    Detail
                </button>
                <a href="{{ route('admin.orders.show', $order) }}" 
                   target="_blank"
                   class="btn bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-sm">
                    <i data-lucide="external-link" class="h-4 w-4 mr-1"></i>
                    Buka
                </a>
            </div>
        </div>
    @empty
        <div class="bg-white shadow rounded-lg p-8 text-center">
            <i data-lucide="shopping-bag" class="h-12 w-12 mx-auto mb-4 text-gray-400"></i>
            <p class="text-lg font-medium text-gray-900">Belum ada pesanan</p>
            <p class="mt-1 text-gray-500">Pesanan pelanggan akan muncul di sini</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($orders->hasPages())
    <div class="mt-6">
        {{ $orders->links('vendor.pagination.custom') }}
    </div>
@endif

<!-- Order Detail Modal -->
<div id="orderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 xl:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Detail Pesanan</h3>
            <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
        </div>
        
        <div id="orderModalContent">
            <!-- Content will be loaded here -->
        </div>
        
        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="closeOrderModal()" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                Tutup
            </button>
            <button id="viewOrderBtn" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="external-link" class="h-4 w-4 mr-2"></i>
                Lihat Detail
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Orders data for modal
    const ordersData = @json($orders->keyBy('id'));

    // Show order detail modal
    function showOrderDetail(orderId) {
        const order = ordersData[orderId];
        if (!order) return;

        const modalContent = document.getElementById('orderModalContent');
        const viewBtn = document.getElementById('viewOrderBtn');
        const shippingMethod = order.shipping_method === 'Ambil di Toko' ? 'Siap diambil' : 'Dikirim';
        // Status labels
        const statusLabels = {
            'pending': 'Pending',
            'confirmed': 'Dikonfirmasi',
            'processing': 'Diproses',
            'shipped': shippingMethod,
            'delivered': 'Selesai',
            'cancelled': 'Dibatalkan'
        };
        
        const paymentStatusLabels = {
            'pending': 'Pending',
            'paid': 'Lunas',
            'failed': 'Gagal',
            'cancelled': 'Dibatalkan'
        };

        modalContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Informasi Pesanan</h4>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">Nomor Pesanan:</span>
                            <p class="text-sm font-medium text-gray-900">#${order.order_number}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Pelanggan:</span>
                            <p class="text-sm font-medium text-gray-900">${order.user.name}</p>
                            <p class="text-sm text-gray-500">${order.user.email}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Total:</span>
                            <p class="text-sm font-medium text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(order.total_amount)}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Jumlah Item:</span>
                            <p class="text-sm font-medium text-gray-900">${order.order_details.length} item</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Status & Pembayaran</h4>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">Status Pesanan:</span>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${statusLabels[order.status] || order.status}
                                </span>
                            </div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Status Pembayaran:</span>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    ${paymentStatusLabels[order.payment_status] || order.payment_status}
                                </span>
                            </div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Metode Pembayaran:</span>
                            <p class="text-sm font-medium text-gray-900">${order.payment_method || '-'}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Tanggal Pesanan:</span>
                            <p class="text-sm font-medium text-gray-900">${new Date(order.created_at).toLocaleDateString('id-ID', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Item Pesanan</h4>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="space-y-3">
                        ${order.order_details.map(item => `
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">${item.product_name}</p>
                                    <p class="text-sm text-gray-500">${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.unit_price)}</p>
                                </div>
                                <p class="text-sm font-medium text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(item.quantity * item.unit_price)}</p>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Informasi Pengiriman</h4>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-sm text-gray-500">Metode Pengiriman:</span>
                        <span class="text-sm font-medium text-gray-900">${order.shipping_method || '-'}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Ongkos Kirim:</span>
                        <span class="text-sm font-medium text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(order.shipping_cost)}</span>
                    </div>
                </div>
            </div>

        `;

        viewBtn.onclick = () => {
            window.open(`/admin/orders/${order.id}`, '_blank');
        };

        document.getElementById('orderModal').classList.remove('hidden');
        lucide.createIcons();
    }

    // Close order modal
    function closeOrderModal() {
        document.getElementById('orderModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('orderModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeOrderModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeOrderModal();
        }
    });
</script>
@endpush
@endsection

@extends('layouts.admin')

@section('title', 'Laporan Produk')
@section('page-title', 'Laporan Produk')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Penjualan Produk</h1>
        <p class="mt-1 text-sm text-gray-600">Analisis penjualan produk berdasarkan kuantitas dan pendapatan</p>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" action="{{ route('admin.reports.products') }}" class="flex flex-col sm:flex-row gap-4 items-end">
            <div class="flex-1">
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" 
                       id="start_date" 
                       name="start_date" 
                       value="{{ request('start_date', $startDate instanceof \Carbon\Carbon ? $startDate->format('Y-m-d') : $startDate) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>
            
            <div class="flex-1">
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                <input type="date" 
                       id="end_date" 
                       name="end_date" 
                       value="{{ request('end_date', $endDate instanceof \Carbon\Carbon ? $endDate->format('Y-m-d') : $endDate) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>
            
            <div class="flex gap-2">
                <button type="submit" 
                        class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors duration-200">
                    <i data-lucide="search" class="w-4 h-4 mr-2 inline"></i>
                    Filter
                </button>
                
                <div class="relative">
                    <button type="button" 
                            id="exportDropdown"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200">
                        <i data-lucide="download" class="w-4 h-4 mr-2 inline"></i>
                        Export
                        <i data-lucide="chevron-down" class="w-4 h-4 ml-1 inline"></i>
                    </button>
                    
                    <div id="exportMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-200 z-10">
                        <a href="{{ route('admin.reports.products.pdf', request()->all()) }}" 
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i data-lucide="file-text" class="w-4 h-4 mr-2 inline"></i>
                            Export PDF
                        </a>
                        <a href="{{ route('admin.reports.products.excel', request()->all()) }}" 
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2 inline"></i>
                            Export Excel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i data-lucide="package" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Produk</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalProducts) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Kuantitas Terjual</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalQuantitySold) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Produk Tidak Terjual</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $unsoldProducts->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Best & Worst Selling Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Best Selling Product -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Produk Terlaris</h3>
            @if($bestSellingProduct && $bestSellingProduct['total_quantity'] > 0)
                <div class="flex items-center space-x-4">
                    @if($bestSellingProduct['image'])
                        <img src="{{ $bestSellingProduct['image'] }}" 
                             alt="{{ $bestSellingProduct['name'] }}" 
                             class="w-16 h-16 object-cover rounded-lg">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i data-lucide="image" class="w-8 h-8 text-gray-400"></i>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900">{{ $bestSellingProduct['name'] }}</h4>
                        <p class="text-sm text-gray-600">{{ $bestSellingProduct['category'] }}</p>
                        <div class="mt-2 flex items-center space-x-4">
                            <span class="text-sm font-medium text-green-600">
                                {{ $bestSellingProduct['total_quantity'] }} terjual
                            </span>
                            <span class="text-sm text-gray-500">
                                Rp {{ number_format($bestSellingProduct['total_revenue'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Tidak ada produk terjual dalam periode ini</p>
            @endif
        </div>

        <!-- Worst Selling Product -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Produk Kurang Laris</h3>
            @if($worstSellingProduct && $worstSellingProduct['total_quantity'] > 0)
                <div class="flex items-center space-x-4">
                    @if($worstSellingProduct['image'])
                        <img src="{{ $worstSellingProduct['image'] }}" 
                             alt="{{ $worstSellingProduct['name'] }}" 
                             class="w-16 h-16 object-cover rounded-lg">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i data-lucide="image" class="w-8 h-8 text-gray-400"></i>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900">{{ $worstSellingProduct['name'] }}</h4>
                        <p class="text-sm text-gray-600">{{ $worstSellingProduct['category'] }}</p>
                        <div class="mt-2 flex items-center space-x-4">
                            <span class="text-sm font-medium text-yellow-600">
                                {{ $worstSellingProduct['total_quantity'] }} terjual
                            </span>
                            <span class="text-sm text-gray-500">
                                Rp {{ number_format($worstSellingProduct['total_revenue'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Tidak ada data produk kurang laris</p>
            @endif
        </div>
    </div>

    <!-- Top 10 Products Chart -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 10 Produk Terlaris</h3>
        <div class="h-64">
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>

    <!-- All Products Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Semua Produk</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuantitas Terjual</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Pesanan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($productSales as $product)
                    <tr class="{{ $product['total_quantity'] == 0 ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($product['image'])
                                    <img src="{{ $product['image'] }}" 
                                         alt="{{ $product['name'] }}" 
                                         class="w-10 h-10 object-cover rounded-lg mr-3">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                        <i data-lucide="image" class="w-5 h-5 text-gray-400"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $product['name'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $product['category'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $product['stock'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium {{ $product['total_quantity'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product['total_quantity'] }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Rp {{ number_format($product['total_revenue'], 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $product['total_orders'] }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Export dropdown toggle
document.getElementById('exportDropdown').addEventListener('click', function() {
    const menu = document.getElementById('exportMenu');
    menu.classList.toggle('hidden');
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('exportDropdown');
    const menu = document.getElementById('exportMenu');
    
    if (!dropdown.contains(event.target)) {
        menu.classList.add('hidden');
    }
});

// Top Products Chart
const topProductsData = @json($topProducts->take(10)->values());
const topProductsChart = new Chart(document.getElementById('topProductsChart'), {
    type: 'bar',
    data: {
        labels: topProductsData.map(product => product.name.length > 20 ? product.name.substring(0, 20) + '...' : product.name),
        datasets: [{
            label: 'Kuantitas Terjual',
            data: topProductsData.map(product => product.total_quantity),
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            },
            x: {
                ticks: {
                    maxRotation: 45,
                    minRotation: 45
                }
            }
        }
    }
});
</script>
@endsection

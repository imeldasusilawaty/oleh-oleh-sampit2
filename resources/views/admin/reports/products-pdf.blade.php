<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .summary h3 {
            margin-top: 0;
            color: #333;
            font-size: 14px;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
        }
        
        .summary-item {
            display: table-row;
        }
        
        .summary-label {
            display: table-cell;
            padding: 5px 10px 5px 0;
            font-weight: bold;
            width: 200px;
        }
        
        .summary-value {
            display: table-cell;
            padding: 5px 0;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .products-table th,
        .products-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .products-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
        }
        
        .products-table td {
            font-size: 10px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .unsold {
            background-color: #fff5f5;
            color: #dc2626;
        }
        
        .best-seller {
            background-color: #f0f9ff;
            color: #0369a1;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN PRODUK</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <h3>RINGKASAN LAPORAN</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-label">Total Produk:</div>
                <div class="summary-value">{{ number_format($summary['total_products']) }} produk</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Kuantitas Terjual:</div>
                <div class="summary-value">{{ number_format($summary['total_quantity_sold']) }} unit</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Pendapatan:</div>
                <div class="summary-value">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Produk Tidak Terjual:</div>
                <div class="summary-value">{{ number_format($summary['unsold_count']) }} produk</div>
            </div>
            @if($summary['best_selling'] && $summary['best_selling']['total_quantity'] > 0)
            <div class="summary-item">
                <div class="summary-label">Produk Terlaris:</div>
                <div class="summary-value">{{ $summary['best_selling']['name'] }} ({{ $summary['best_selling']['total_quantity'] }} unit)</div>
            </div>
            @endif
        </div>
    </div>

    <h3>DETAIL PENJUALAN PRODUK</h3>
    <table class="products-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Produk</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 12%;">Harga Satuan</th>
                <th style="width: 8%;">Stok</th>
                <th style="width: 10%;">Qty Terjual</th>
                <th style="width: 15%;">Total Pendapatan</th>
                <th style="width: 10%;">Jml Pesanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productSales as $index => $product)
            <tr class="{{ $product['total_quantity'] == 0 ? 'unsold' : ($index == 0 && $product['total_quantity'] > 0 ? 'best-seller' : '') }}">
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $product['name'] }}</td>
                <td>{{ $product['category'] }}</td>
                <td class="text-right">Rp {{ number_format($product['price'], 0, ',', '.') }}</td>
                <td class="text-center">{{ $product['stock'] }}</td>
                <td class="text-center">{{ $product['total_quantity'] }}</td>
                <td class="text-right">Rp {{ number_format($product['total_revenue'], 0, ',', '.') }}</td>
                <td class="text-center">{{ $product['total_orders'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data produk dalam periode yang dipilih</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td colspan="5" class="text-right">TOTAL:</td>
                <td class="text-center">{{ number_format($productSales->sum('total_quantity')) }}</td>
                <td class="text-right">Rp {{ number_format($productSales->sum('total_revenue'), 0, ',', '.') }}</td>
                <td class="text-center">{{ number_format($productSales->sum('total_orders')) }}</td>
            </tr>
        </tfoot>
    </table>

    @if($productSales->where('total_quantity', 0)->count() > 0)
    <div style="margin-top: 20px; padding: 10px; background-color: #fff5f5; border-left: 4px solid #dc2626;">
        <strong>Catatan:</strong> Produk dengan latar belakang merah adalah produk yang tidak terjual dalam periode ini.
    </div>
    @endif

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem pada {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Oleh-Oleh Sampit - Sistem Manajemen Toko</p>
    </div>
</body>
</html>

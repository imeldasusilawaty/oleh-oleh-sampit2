<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .summary h3 {
            margin-top: 0;
            color: #333;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #ddd;
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .summary-item strong {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4F46E5;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-pending { background-color: #FEF3C7; color: #92400E; }
        .status-confirmed { background-color: #DBEAFE; color: #1E40AF; }
        .status-processing { background-color: #E0E7FF; color: #3730A3; }
        .status-shipped { background-color: #F3E8FF; color: #6B21A8; }
        .status-delivered { background-color: #D1FAE5; color: #065F46; }
        .status-cancelled { background-color: #FEE2E2; color: #991B1B; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
        <p>Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="summary">
        <h3>Ringkasan</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <span>Total Pesanan:</span>
                <strong>{{ $summary['total_orders'] }}</strong>
            </div>
            <div class="summary-item">
                <span>Total Pendapatan:</span>
                <strong>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong>
            </div>
            <div class="summary-item">
                <span>Total Ongkir:</span>
                <strong>Rp {{ number_format($summary['total_shipping'], 0, ',', '.') }}</strong>
            </div>
            <div class="summary-item">
                <span>Total Pajak:</span>
                <strong>Rp {{ number_format($summary['total_tax'], 0, ',', '.') }}</strong>
            </div>
            <div class="summary-item">
                <span>Total Diskon:</span>
                <strong>Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</strong>
            </div>
            <div class="summary-item">
                <span>Pendapatan Bersih:</span>
                <strong>Rp {{ number_format($summary['total_revenue'] - $summary['total_discount'] - $summary['total_shipping'] - $summary['total_tax'], 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Penerima</th>
                <th>Status</th>
                <th>Pembayaran</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
                <td>{{ $order->orderDestination?->recipient_name ?? '-' }}</td>
                <td class="text-center">
                    <span class="status status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="text-center">
                    @php
                        $paymentMethod = $order->orderPayments->where('status', 'paid')->first()?->payment_method ?? 
                                       $order->orderPayments->where('status', 'cod')->first()?->payment_method ?? '-';
                    @endphp
                    {{ ucfirst($paymentMethod) }}
                </td>
                <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>

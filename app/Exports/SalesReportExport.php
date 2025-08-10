<?php

namespace App\Exports;

use App\Models\Order;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $orders;
    
    public function __construct($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate);
        $this->endDate = Carbon::parse($endDate);
        
        $this->orders = Order::with(['user', 'orderDetails.product', 'orderPayments', 'orderDestination'])
            ->whereBetween('created_at', [
                $this->startDate->startOfDay(),
                $this->endDate->endOfDay()
            ])
            ->whereHas('orderPayments', function($query) {
                $query->whereIn('status', ['paid', 'cod']);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    public function collection()
    {
        // Add summary rows first
        $summary = collect([
            ['LAPORAN PENJUALAN'],
            ['Periode: ' . $this->startDate->format('d/m/Y') . ' - ' . $this->endDate->format('d/m/Y')],
            [''],
            ['RINGKASAN'],
            ['Total Pesanan', $this->orders->count()],
            ['Total Pendapatan', 'Rp ' . number_format($this->orders->sum('total_amount'), 0, ',', '.')],
            ['Total Ongkir', 'Rp ' . number_format($this->orders->sum('shipping_cost'), 0, ',', '.')],
            ['Total Pajak', 'Rp ' . number_format($this->orders->sum('tax_amount'), 0, ',', '.')],
            ['Total Diskon', 'Rp ' . number_format($this->orders->sum('discount_amount'), 0, ',', '.')],
            [''],
            ['DETAIL PESANAN']
        ]);
        
        return $summary->concat($this->orders);
    }
    
    public function headings(): array
    {
        return [
            'No. Pesanan',
            'Tanggal',
            'Pelanggan',
            'Email',
            'Penerima',
            'Status',
            'Metode Pembayaran',
            'Subtotal',
            'Ongkir',
            'Pajak',
            'Diskon',
            'Total'
        ];
    }
    
    public function map($order): array
    {
        // Handle summary rows
        if (is_array($order)) {
            return $order;
        }
        
        // Handle order rows
        if ($order instanceof Order) {
            // Get payment method from latest payment
            $paymentMethod = $order->orderPayments->where('status', 'paid')->first()?->payment_method ?? 
                           $order->orderPayments->where('status', 'cod')->first()?->payment_method ?? '-';
            
            return [
                $order->order_number,
                $order->created_at->format('d/m/Y H:i'),
                $order->user->name ?? 'Guest',
                $order->user->email ?? '-',
                $order->orderDestination?->recipient_name ?? '-',
                ucfirst($order->status),
                ucfirst($paymentMethod),
                'Rp ' . number_format($order->subtotal, 0, ',', '.'),
                'Rp ' . number_format($order->shipping_cost, 0, ',', '.'),
                'Rp ' . number_format($order->tax_amount, 0, ',', '.'),
                'Rp ' . number_format($order->discount_amount, 0, ',', '.'),
                'Rp ' . number_format($order->total_amount, 0, ',', '.')
            ];
        }
        
        return [];
    }
    
    public function styles(Worksheet $sheet)
    {
        // Style the header
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ],
            'font' => ['color' => ['rgb' => 'FFFFFF']]
        ]);
        
        // Style summary section
        $sheet->getStyle('A4:B10')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F3F4F6']
            ]
        ]);
        
        // Style data headers
        $summaryRowCount = 11; // Number of summary rows
        $headerRow = $summaryRowCount + 1;
        
        $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E5E7EB']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);
        
        // Auto-size columns
        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        return [];
    }
    
    public function title(): string
    {
        return 'Laporan Penjualan';
    }
}

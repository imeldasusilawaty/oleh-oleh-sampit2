<?php

namespace App\Exports;

use App\Models\Product;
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

class ProductSalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;
    protected $productSales;
    
    public function __construct($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate);
        $this->endDate = Carbon::parse($endDate);
        
        $this->productSales = Product::with(['orderDetails' => function($query) use ($startDate, $endDate) {
                $query->whereHas('order', function($orderQuery) use ($startDate, $endDate) {
                    $orderQuery->whereBetween('created_at', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ])
                    ->whereHas('orderPayments', function($paymentQuery) {
                        $paymentQuery->whereIn('status', ['paid', 'cod']);
                    });
                });
            }])
            ->get()
            ->map(function($product) {
                $totalQuantity = $product->orderDetails->sum('quantity');
                $totalRevenue = $product->orderDetails->sum(function($detail) {
                    return $detail->quantity * $detail->price;
                });
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category->name ?? 'Tidak ada kategori',
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'total_quantity' => $totalQuantity,
                    'total_revenue' => $totalRevenue,
                    'total_orders' => $product->orderDetails->count()
                ];
            })
            ->sortByDesc('total_quantity');
    }
    
    public function collection()
    {
        // Add summary rows first
        $summary = collect([
            ['LAPORAN PENJUALAN PRODUK'],
            ['Periode: ' . $this->startDate->format('d/m/Y') . ' - ' . $this->endDate->format('d/m/Y')],
            [''],
            ['RINGKASAN'],
            ['Total Produk', $this->productSales->count()],
            ['Total Kuantitas Terjual', $this->productSales->sum('total_quantity')],
            ['Total Pendapatan', 'Rp ' . number_format($this->productSales->sum('total_revenue'), 0, ',', '.')],
            ['Produk Tidak Terjual', $this->productSales->where('total_quantity', 0)->count()],
            [''],
            ['DETAIL PRODUK'],
            ['']
        ]);
        
        // Add the actual data
        return $summary->concat($this->productSales);
    }
    
    public function headings(): array
    {
        return [
            'Nama Produk',
            'Kategori',
            'Harga Satuan',
            'Stok Tersisa',
            'Kuantitas Terjual',
            'Total Pendapatan',
            'Jumlah Pesanan'
        ];
    }
    
    public function map($row): array
    {
        // Handle summary rows
        if (is_array($row) && count($row) <= 2) {
            return $row;
        }
        
        // Handle product data
        if (is_array($row) && isset($row['name'])) {
            return [
                $row['name'],
                $row['category'],
                'Rp ' . number_format($row['price'], 0, ',', '.'),
                $row['stock'],
                $row['total_quantity'],
                'Rp ' . number_format($row['total_revenue'], 0, ',', '.'),
                $row['total_orders']
            ];
        }
        
        return $row;
    }
    
    public function styles(Worksheet $sheet)
    {
        // Style for header
        $sheet->getStyle('A1:A2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);
        
        // Style for summary section
        $sheet->getStyle('A4:B8')->applyFromArray([
            'font' => [
                'bold' => true
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E3F2FD'
                ]
            ]
        ]);
        
        // Style for data headers (row 11)
        $sheet->getStyle('A11:G11')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '1976D2'
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);
        
        // Auto-size columns
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Add borders to data table
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle('A11:G' . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);
        
        return $sheet;
    }
    
    public function title(): string
    {
        return 'Laporan Produk';
    }
}

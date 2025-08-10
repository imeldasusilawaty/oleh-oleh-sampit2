<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Exports\SalesReportExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        // Default to current month
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Validate dates
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        
        // Base query for orders in date range
        $ordersQuery = Order::with(['user', 'orderDetails.product', 'orderPayments', 'orderDestination'])
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->whereHas('orderPayments', function($query) {
                $query->whereIn('status', ['paid', 'cod']);
            });
        
        // Get orders for the period
        $orders = $ordersQuery->orderBy('created_at', 'desc')->get();
        
        // Calculate summary statistics
        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_amount');
        $totalShipping = $orders->sum('shipping_cost');
        $totalTax = $orders->sum('tax_amount');
        $totalDiscount = $orders->sum('discount_amount');
        $netRevenue = $totalRevenue - $totalDiscount;
        
        // Payment method breakdown from order_payments table
        $allMethods = ['manual_transfer', 'midtrans', 'cod'];
        $paymentMethods = $orders->flatMap(function($order) {
            return $order->orderPayments->whereIn('status', ['paid', 'cod'])->pluck('payment_method');
        })->groupBy(function($method) {
            return $method;
        })->map(function($group, $method) use ($orders) {
            $orderIds = $orders->filter(function($order) use ($method) {
                if ($method === 'cod') {
                    return $order->orderPayments->where('payment_method', $method)->where('status', 'cod')->count() > 0;
                }
                return $order->orderPayments->where('payment_method', $method)->where('status', 'paid')->count() > 0;
            })->pluck('id');
            
            return [
                'count' => $orderIds->count(),
                'total' => $orders->whereIn('id', $orderIds)->sum('total_amount')
            ];
        });
        
        // Ensure all payment methods exist in the collection
        foreach ($allMethods as $method) {
            if (!$paymentMethods->has($method)) {
                $paymentMethods[$method] = [
                    'count' => 0,
                    'total' => 0
                ];
            }
        }
        
        // Order status breakdown
        $orderStatuses = $orders->groupBy('status')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total' => $group->sum('total_amount')
            ];
        });
        
        // Top selling products
        $topProducts = collect();
        foreach ($orders as $order) {
            foreach ($order->orderDetails as $detail) {
                $productId = $detail->product_id;
                if (!$topProducts->has($productId)) {
                    $topProducts->put($productId, [
                        'product' => $detail->product,
                        'product_name' => $detail->product->name,
                        'total_quantity' => 0,
                        'total_revenue' => 0
                    ]);
                }
                
                $item = $topProducts->get($productId);
                $item['total_quantity'] += $detail->quantity;
                $item['total_revenue'] += $detail->total_price;
                $topProducts->put($productId, $item);
            }
        }
        $topProducts = $topProducts->sortByDesc('total_quantity')->take(10);
        
        // Daily sales for chart
        $dailySales = [];
        $currentDate = Carbon::parse($startDate);
        $endDateCarbon = Carbon::parse($endDate);
        
        while ($currentDate <= $endDateCarbon) {
            $dayOrders = $orders->filter(function ($order) use ($currentDate) {
                return $order->created_at->format('Y-m-d') === $currentDate->format('Y-m-d');
            });
            
            $dailySales[] = [
                'date' => $currentDate->format('Y-m-d'),
                'orders' => $dayOrders->count(),
                'revenue' => $dayOrders->sum('total_amount')
            ];
            
            $currentDate->addDay();
        }
        
        return view('admin.reports.sales', compact(
            'orders',
            'startDate',
            'endDate',
            'totalOrders',
            'totalRevenue',
            'totalShipping',
            'totalTax',
            'totalDiscount',
            'netRevenue',
            'paymentMethods',
            'orderStatuses',
            'topProducts',
            'dailySales'
        ));
    }
    
    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        $orders = Order::with(['user', 'orderDetails.product', 'orderPayments', 'orderDestination'])
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->whereHas('orderPayments', function($query) {
                $query->whereIn('status', ['paid', 'cod']);
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'total_shipping' => $orders->sum('shipping_cost'),
            'total_tax' => $orders->sum('tax_amount'),
            'total_discount' => $orders->sum('discount_amount'),
        ];
        
        $pdf = PDF::loadView('admin.reports.sales-pdf', compact('orders', 'summary', 'startDate', 'endDate'));
        
        return $pdf->download('laporan-penjualan-' . $startDate . '-to-' . $endDate . '.pdf');
    }
    
    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        return Excel::download(
            new SalesReportExport($startDate, $endDate),
            'laporan-penjualan-' . $startDate . '-to-' . $endDate . '.xlsx'
        );
    }
    
    /**
     * Product sales report
     */
    public function products(Request $request)
    {
        // Default to current month
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Validate dates
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
        
        // Get product sales data
        $productSales = Product::with(['orderDetails' => function($query) use ($startDate, $endDate) {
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
                    'total_orders' => $product->orderDetails->count(),
                    'image' => $product->image
                ];
            })
            ->sortByDesc('total_quantity');
        
        // Calculate summary statistics
        $totalProducts = $productSales->count();
        $totalQuantitySold = $productSales->sum('total_quantity');
        $totalRevenue = $productSales->sum('total_revenue');
        $bestSellingProduct = $productSales->first();
        $worstSellingProduct = $productSales->where('total_quantity', '>', 0)->last();
        $unsoldProducts = $productSales->where('total_quantity', 0);
        
        // Get top 10 and bottom 10 products
        $topProducts = $productSales->take(10);
        $bottomProducts = $productSales->where('total_quantity', '>', 0)->reverse()->take(10);
        
        return view('admin.reports.products', compact(
            'productSales',
            'startDate',
            'endDate',
            'totalProducts',
            'totalQuantitySold',
            'totalRevenue',
            'bestSellingProduct',
            'worstSellingProduct',
            'unsoldProducts',
            'topProducts',
            'bottomProducts'
        ));
    }
    
    /**
     * Export product sales report to PDF
     */
    public function exportProductsPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Get product sales data
        $productSales = Product::with(['orderDetails' => function($query) use ($startDate, $endDate) {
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
        
        $summary = [
            'total_products' => $productSales->count(),
            'total_quantity_sold' => $productSales->sum('total_quantity'),
            'total_revenue' => $productSales->sum('total_revenue'),
            'best_selling' => $productSales->first(),
            'unsold_count' => $productSales->where('total_quantity', 0)->count()
        ];
        
        $pdf = PDF::loadView('admin.reports.products-pdf', compact('productSales', 'summary', 'startDate', 'endDate'));
        
        return $pdf->download('laporan-produk-' . $startDate . '-to-' . $endDate . '.pdf');
    }
    
    /**
     * Export product sales report to Excel
     */
    public function exportProductsExcel(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        return Excel::download(
            new \App\Exports\ProductSalesReportExport($startDate, $endDate),
            'laporan-produk-' . $startDate . '-to-' . $endDate . '.xlsx'
        );
    }
}

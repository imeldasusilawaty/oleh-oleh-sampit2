<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderDetails.product']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        // Get filter options
        $statuses = [
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Diterima',
            'cancelled' => 'Dibatalkan',
            'refunded' => 'Dikembalikan',
        ];

        $paymentStatuses = [
            'pending' => 'Menunggu',
            'paid' => 'Dibayar',
            'failed' => 'Gagal',
            'refunded' => 'Dikembalikan',
        ];

        $paymentMethods = [
            'midtrans' => 'Midtrans',
            'manual' => 'Transfer Manual',
            'cod' => 'COD',
        ];

        return view('admin.orders.index', compact(
            'orders', 'statuses', 'paymentStatuses', 'paymentMethods'
        ));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'orderDetails.product',
            'orderPayments',
            'orderOrigin',
            'orderDestination'
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
            'notes' => 'nullable|string|max:500',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'no_resi' => 'nullable|string|max:50',
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
        ]);

        $oldStatus = $order->status;
        $order->status = $request->status;

        $order->payment_status = $request->payment_status;
        if($order->orderPayments()->exists()) {
            $order->orderPayments()->update([
                'status' => $request->payment_status,
            ]);
        }
        // Set timestamps for specific statuses
        if ($request->status === 'shipped' && $oldStatus !== 'shipped') {
            $order->shipped_at = now();
        } elseif ($request->status === 'delivered' && $oldStatus !== 'delivered') {
            $order->delivered_at = now();
        }

        // Add notes if provided
        if ($request->filled('notes')) {
            $currentNotes = $order->notes ? $order->notes . "\n\n" : '';
            $order->notes = $currentNotes . '[' . now()->format('d/m/Y H:i') . '] ' . $request->notes;
        }

        if ($request->filled('no_resi')) {
            $order->no_resi = $request->no_resi;
        }

        $order->save();

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Update payment status.
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'notes' => 'nullable|string|max:500',
        ], [
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
        ]);

        $order->payment_status = $request->payment_status;

        // Add notes if provided
        if ($request->filled('notes')) {
            $currentNotes = $order->notes ? $order->notes . "\n\n" : '';
            $order->notes = $currentNotes . '[' . now()->format('d/m/Y H:i') . '] ' . $request->notes;
        }

        $order->save();

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    /**
     * Cancel order.
     */
    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ], [
            'reason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }

        $order->status = 'cancelled';
        
        // Add cancellation reason to notes
        $currentNotes = $order->notes ? $order->notes . "\n\n" : '';
        $order->notes = $currentNotes . '[' . now()->format('d/m/Y H:i') . '] Dibatalkan: ' . $request->reason;

        $order->save();

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Print order invoice.
     */
    public function printInvoice(Order $order)
    {
        $order->load([
            'user',
            'orderDetails.product',
            'orderOrigin',
            'orderDestination'
        ]);

        return view('admin.orders.invoice', compact('order'));
    }
}

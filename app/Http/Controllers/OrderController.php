<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's orders
     */
    public function index(Request $request)
    {
        $query = Order::where('user_id', Auth::id())
            ->with(['orderDetails.product'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show order details
     */
    public function show($id)
    {
        $order = Order::with(['orderDetails.product'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);


        return view('orders.show', compact('order'));
    }

    /**
     * Cancel order (only if pending)
     */
    public function cancel($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan');
        }

        // Restore product stock
        foreach ($order->orderDetails as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now()
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }

    /**
     * Update payment status via AJAX
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        try {
            $order = Order::where('user_id', Auth::id())->findOrFail($id);
            
            $status = $request->input('status');
            $paymentResult = $request->input('payment_result');
            
            // Update order based on payment status
            switch ($status) {
                case 'success':
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                        'payment_method' => $paymentResult['payment_type'] ?? $order->payment_method,
                        'paid_at' => now()
                    ]);
                    
                    // Update order payments table if exists
                    if ($order->orderPayments()->exists()) {
                        $order->orderPayments()->update([
                            'payment_status' => 'paid',
                            'payment_method' => $paymentResult['payment_type'] ?? null,
                            'transaction_id' => $paymentResult['transaction_id'] ?? null,
                            'paid_at' => now()
                        ]);
                    }
                    
                    $message = 'Pembayaran berhasil! Pesanan Anda sedang diproses.';
                    break;
                    
                case 'pending':
                    $order->update([
                        'payment_status' => 'pending',
                        'status' => 'pending'
                    ]);
                    
                    if ($order->orderPayments()->exists()) {
                        $order->orderPayments()->update([
                            'payment_status' => 'pending',
                            'transaction_id' => $paymentResult['transaction_id'] ?? null
                        ]);
                    }
                    
                    $message = 'Pembayaran sedang diproses. Silakan tunggu konfirmasi.';
                    break;
                    
                case 'failed':
                    $order->update([
                        'payment_status' => 'failed'
                    ]);
                    
                    if ($order->orderPayments()->exists()) {
                        $order->orderPayments()->update([
                            'payment_status' => 'failed',
                            'transaction_id' => $paymentResult['transaction_id'] ?? null
                        ]);
                    }
                    
                    $message = 'Pembayaran gagal. Silakan coba lagi.';
                    break;
                    
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Status pembayaran tidak valid'
                    ], 400);
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect_url' => route('orders.show', $order->id),
                'order_status' => $order->status,
                'payment_status' => $order->payment_status
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Payment status update error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status pembayaran'
            ], 500);
        }
    }
}

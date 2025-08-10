<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderOrigin;
use App\Models\OrderDestination;
use App\Models\OrderPayment;
use App\Models\BankAccount;
use App\Models\Address;
use App\Models\City;
use App\Models\Province;
use App\Models\Setting;
use Midtrans\Snap;
use Midtrans\Config;
use Midtrans\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        $this->middleware('auth')->except('midtransWebhook');
    }

    /**
     * Show checkout page from cart
     */
    public function index()
    {
        
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        // Get cart items from database
        $cartItems = Cart::where('user_id', Auth::id())
                        ->with('product')
                        ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }
        $settings = Setting::first();
            
            // Check if Midtrans is configured
            if (!$settings || !$settings->midtrans_secret_key || !$settings->midtrans_client_key) {
                return response()->json(['error' => 'Midtrans belum dikonfigurasi. Silakan hubungi admin.'], 400);
            }
            
            // Configure Midtrans
            Config::$serverKey = $settings->midtrans_secret_key;
            Config::$isProduction = $settings->midtrans_is_production ?? false;
            Config::$isSanitized = true;
            Config::$is3ds = true;
        
        $subtotal = 0;
        $totalWeight = 0;
        
        // Calculate subtotal and total weight
        foreach ($cartItems as $cartItem) {
            if ($cartItem->product) {
                $itemSubtotal = $cartItem->price * $cartItem->quantity;
                $itemWeight = ($cartItem->product->weight ?? 0) * $cartItem->quantity;
                
                // Add calculated fields to the cart item
                $cartItem->subtotal = $itemSubtotal;
                $cartItem->weight = $itemWeight;
                
                $subtotal += $itemSubtotal;
                $totalWeight += $itemWeight;
            }
        }
        
        // Get user addresses
        $addresses = Address::where('user_id', Auth::id())
                           ->with(['city', 'province'])
                           ->orderBy('is_default', 'desc')
                           ->get();
        
        // Get provinces for new address form
        $provinces = Province::orderBy('name')->get();
        
        // Get active bank accounts
        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('checkout.index', compact('cartItems', 'subtotal', 'totalWeight', 'addresses', 'provinces', 'bankAccounts'));
    }

    /**
     * Get cities by province ID
     */
    public function getCities(Request $request)
    {
        $cities = City::where('province_id', $request->province_id)
                     ->orderBy('name')
                     ->get(['id', 'name']);
        
        return response()->json($cities);
    }

    /**
     * Calculate shipping cost using RajaOngkir API
     */
    public function calculateShipping(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'courier' => 'required|string',
            'weight' => 'required|numeric|min:1'
        ]);

        try {
            // Get destination address
            $destinationAddress = Address::with('city')->findOrFail($request->address_id);
            
            // Get admin address as origin
            $adminAddress = Address::admin()->with('city')->first();
            if (!$adminAddress) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alamat asal pengiriman belum diatur. Silakan hubungi admin.'
                ], 400);
            }

            // Get RajaOngkir API settings
            $settings = Setting::first();
            if (!$settings->rajaongkir_api) {
                return response()->json([
                    'success' => false,
                    'message' => 'API RajaOngkir belum dikonfigurasi'
                ], 400);
            }

            // Calculate shipping cost
            $response = Http::withHeaders([
                'x-api-key' => $settings->rajaongkir_api
            ])->get($settings->rajaongkir_api_url ?? 'https://api-sandbox.collaborator.komerce.id/tariff/api/v1/calculate', [
                'shipper_destination_id' => $adminAddress->pos_code,
                'receiver_destination_id' => $destinationAddress->pos_code,
                'weight' => $request->weight / 1000,
                'item_value' => $request->item_value ?? 0,
                'cod' => 'no'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['calculate_reguler'])) {
                    $services = $this->processExpeditionServices($data['data']['calculate_reguler'], $request->courier);
                    
                    return response()->json([
                        'success' => true,
                        'services' => $services
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung ongkos kirim. Silakan coba lagi.'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process expedition services from API response
     */
    protected function processExpeditionServices($services, $selectedExpedition)
    {
        $filteredServices = collect($services)
            ->filter(fn($service) => $service['shipping_name'] === $selectedExpedition)
            ->map(function ($service) {
                return [
                    'service' => $service['service_name'],
                    'cost' => $service['shipping_cost_net'],
                    'etd' => $service['etd'],
                    'description' => $service['shipping_name'] . ' - ' . $service['service_name'] . ' (' . $service['etd'] . ')'
                ];
            })
            ->values()
            ->toArray();

        return $filteredServices;
    }

    /**
     * Get available expeditions
     */
    public function getExpeditions(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'weight' => 'required|numeric|min:1'
        ]);

        try {
            // Get destination address
            $destinationAddress = Address::with('city')->findOrFail($request->address_id);
            
            // Get admin address as origin
            $adminAddress = Address::admin()->with('city')->first();
            if (!$adminAddress) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alamat asal pengiriman belum diatur'
                ], 400);
            }

            // Get RajaOngkir API settings
            $settings = Setting::first();
            if (!$settings->rajaongkir_api) {
                return response()->json([
                    'success' => false,
                    'message' => 'API RajaOngkir belum dikonfigurasi'
                ], 400);
            }

            $response = Http::withHeaders([
                'x-api-key' => $settings->rajaongkir_api
            ])->get($settings->rajaongkir_api_url ?? 'https://api-sandbox.collaborator.komerce.id/tariff/api/v1/calculate', [
                'shipper_destination_id' => $adminAddress->pos_code,
                'receiver_destination_id' => $destinationAddress->pos_code,
                'weight' => $request->weight,
                'item_value' => $request->item_value ?? 0,
                'cod' => 'no'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['calculate_reguler'])) {
                    $expeditions = $this->processExpeditions($data['data']['calculate_reguler']);
                    
                    return response()->json([
                        'success' => true,
                        'expeditions' => $expeditions
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kurir'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process expeditions from API response
     */
    protected function processExpeditions($services)
    {
        $uniqueExpeditions = collect($services)
            ->unique('shipping_name')
            ->map(function ($service) {
                return [
                    'code' => $service['shipping_name'],
                    'name' => $service['shipping_name'],
                ];
            })
            ->values()
            ->toArray();

        return $uniqueExpeditions;
    }

    /**
     * Show checkout page for direct buy now
     */
    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $price = $product->discount_price ?? $product->price;
        $subtotal = $price * $request->quantity;

        $products = [[
            'product' => $product,
            'quantity' => $request->quantity,
            'price' => $price,
            'subtotal' => $subtotal
        ]];

        $total = $subtotal;
        $bankAccounts = BankAccount::where('is_active', true)->get();
        $settings = Setting::first();

        $cartItem = new Cart([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price' => $price,
            'subtotal' => $subtotal,
            'notes' => $request->notes,
        ]);

        $settings = Setting::first();
            
            // Check if Midtrans is configured
            if (!$settings || !$settings->midtrans_secret_key || !$settings->midtrans_client_key) {
                return response()->json(['error' => 'Midtrans belum dikonfigurasi. Silakan hubungi admin.'], 400);
            }
            
            // Configure Midtrans
            Config::$serverKey = $settings->midtrans_secret_key;
            Config::$isProduction = $settings->midtrans_is_production ?? false;
            Config::$isSanitized = true;
            Config::$is3ds = true;
        
        $subtotal = 0;
        $totalWeight = 0;
        
        $cartItems = [$cartItem];
        
        // Calculate subtotal and total weight
        foreach ($cartItems as $cartItem ) {
            if ($product) {
                $itemSubtotal = $product->price * 1;
                $itemWeight = ($product->weight ?? 0) * 1;
                
                // Add calculated fields to the cart item
                $cartItem->subtotal = $itemSubtotal;
                $cartItem->weight = $itemWeight;
                
                $subtotal += $itemSubtotal;
                $totalWeight += $itemWeight;
            }
        }
        
        // Get user addresses
        $addresses = Address::where('user_id', Auth::id())
                           ->with(['city', 'province'])
                           ->orderBy('is_default', 'desc')
                           ->get();
        
        // Get provinces for new address form
        $provinces = Province::orderBy('name')->get();
        
        // Get active bank accounts
        $bankAccounts = BankAccount::where('is_active', true)->get();

        $directCheckout = 1;
        $productDirectId = $product->id;

        return view('checkout.index', compact('cartItems', 'subtotal', 'totalWeight', 'addresses', 'provinces', 'bankAccounts', 'directCheckout', 'productDirectId'));
    }

    /**
     * Process checkout
     */
    public function process(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email|max:255',
            'delivery_method'  => 'required|in:delivery,pickup',
            'payment_method'   => 'required|in:manual,midtrans,cod',
            'bank_account_id'  => 'required_if:payment_method,manual|exists:bank_accounts,id',
            'address_id'       => 'required_if:delivery_method,delivery|exists:addresses,id',
            'courier'          => 'required_if:delivery_method,delivery',
            'shipping_service' => 'required_if:delivery_method,delivery|string',
            'shipping_cost'    => 'required_if:delivery_method,delivery|numeric|min:0',
            'notes'            => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();
        
        try {
            if($request->direct_checkout == 1){
                $productDirectId = $request->product_direct_id;
                $product = Product::findOrFail($productDirectId);
                $cartItem = new Cart([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => 1,
                    'price' => $product->price,
                    'subtotal' => $product->price,
                    'notes' => $request->notes,
                ]);

                $cartItems = collect([$cartItem]);
            }else{
                // Get cart items from database
                $cartItems = Cart::where('user_id', Auth::id())
                ->with('product')
                ->get();
            }
            
            
            if ($cartItems->isEmpty()) {
                throw new \Exception('Keranjang belanja kosong');
            }

            // Determine destination address based on delivery method
            if ($request->delivery_method === 'pickup') {
                // Use store/admin address as destination
                $address = Address::where('type', 'admin')->first();
                if (!$address) {
                    throw new \Exception('Alamat toko (admin) tidak ditemukan');
                }
            } else {
                // Use customer selected address
                $address = Address::where('user_id', Auth::id())
                                   ->where('id', $request->address_id)
                                   ->with(['city', 'province'])
                                   ->first();
                if (!$address) {
                    throw new \Exception('Alamat tidak ditemukan');
                }
            }

            // Calculate total and validate products
            $subtotal = 0;
            $totalWeight = 0;
            $orderItems = [];
            
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                
                if (!$product || $product->stock < $cartItem->quantity) {
                    throw new \Exception('Produk tidak tersedia atau stok tidak mencukupi: ' . ($product->name ?? 'Unknown'));
                }
                
                $price = $cartItem->price; // Use price from cart (price at time of adding)
                $itemSubtotal = $price * $cartItem->quantity;
                $itemWeight = ($product->weight ?? 0) * $cartItem->quantity;
                
                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal
                ];
                
                $subtotal += $itemSubtotal;
                $totalWeight += $itemWeight;
            }

            // Determine shipping cost & method based on delivery method
            $shippingCost = $request->delivery_method === 'pickup' ? 0 : $request->shipping_cost;
            $shippingMethod = $request->delivery_method === 'pickup' ? 'Ambil di Toko' : $request->shipping_service;
            
            $totalAmount = $subtotal + $shippingCost;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $totalAmount,
                'payment_status' => $request->payment_method === 'cod' ? 'cod' : 'pending',
                'payment_method' => $request->payment_method,
                'shipping_method' => $shippingMethod,
                'shipping_weight' => $totalWeight,
                'notes' => $request->notes
            ]);

            $setting = Setting::first();
            $addressToko = Address::where('type', 'admin')->first();
            // Create order origin
            OrderOrigin::create([
                'order_id' => $order->id,
                'city_id' => $addressToko->city_id,
                'province_id' => $addressToko->province_id,
                'postal_code' => $addressToko->pos_code,
                'name' => $addressToko->recipient_name,
                'address'=>$addressToko->detail,
                'phone'=>$addressToko->recipient_phone,
            ]);

            // Create order destination
            OrderDestination::create([
                'order_id' => $order->id,
                'city_id' => $address->city_id,
                'province_id' => $address->province_id,
                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->recipient_phone,
                'address' => $address->detail,
                'postal_code' => $address->pos_code,
                'label' => $address->label,
                'notes' => $request->notes
            ]);

            // Create order details and update stock
            foreach ($orderItems as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'product_sku' => $item['product']->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total_price' => $item['subtotal'],
                    'weight' => $item['product']->weight
                ]);

                // Update product stock
                $item['product']->decrement('stock', $item['quantity']);
            }

            // Get bank account details for manual payment
            $bankInfo = null;
            if ($request->payment_method === 'manual') {
                $bankAccount = BankAccount::find($request->bank_account_id);
                if ($bankAccount) {
                    $bankInfo = "Bank: {$bankAccount->bank_name}, A/N: {$bankAccount->account_name}, No. Rekening: {$bankAccount->account_number}";
                }
            }


            // Create order payment
            $paymentData = [
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'amount' => $order->total_amount,
                'notes' => $bankInfo,
                'status' => $request->payment_method === 'cod' ? 'cod' : 'pending'
            ];

            // Add bank account for manual payments
            if ($request->payment_method === 'manual') {
                $paymentData['bank_account_id'] = $request->bank_account_id;
                // Set expiration time (24 hours from now) only for manual payments
                $paymentData['expired_at'] = now()->addHours(24);
            }

            OrderPayment::create($paymentData);

            // Clear cart from database after successful order
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            // Redirect based on payment method
            if ($request->payment_method === 'manual') {
                return redirect()->route('checkout.payment', $order->id)
                    ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
            } elseif ($request->payment_method === 'cod') {
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Pesanan COD berhasil dibuat. Pesanan akan diproses setelah dikonfirmasi.');
            } else {
                return redirect()->route('checkout.midtrans', $order->id);
            }

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Show payment page for manual transfer
     */
    public function payment($orderId)
    {
        $order = Order::with(['orderDetails.product'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        if ($order->payment_method !== 'manual') {
            return redirect()->route('orders.show', $order->id);
        }

        return view('checkout.payment', compact('order'));
    }

    /**
     * Show Midtrans payment page
     */
    public function midtrans($orderId)
    {
        $order = Order::with('orderDetails.product', 'latestPayment')
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        if ($order->payment_method !== 'midtrans') {
            return redirect()->route('orders.show', $order->id);
        }

        $settings = Setting::first();
        return view('checkout.midtrans', compact('order', 'settings'));
    }

    /**
     * Generate Midtrans Snap Token
     */
    public function generateSnapToken(Request $request, $orderId)
    {
        try {
            $order = Order::with(['orderDetails.product', 'orderDestination.city', 'orderDestination.province'])
                ->where('user_id', Auth::id())
                ->findOrFail($orderId);

            if ($order->payment_method !== 'midtrans') {
                return response()->json(['error' => 'Invalid payment method'], 400);
            }

            $settings = Setting::first();
            
            // Check if Midtrans is configured
            if (!$settings || !$settings->midtrans_secret_key || !$settings->midtrans_client_key) {
                return response()->json(['error' => 'Midtrans belum dikonfigurasi. Silakan hubungi admin.'], 400);
            }
            
            // Configure Midtrans
            Config::$serverKey = $settings->midtrans_secret_key;
            Config::$isProduction = $settings->midtrans_is_production ?? false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            // Prepare transaction details
            $transactionDetails = [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ];

            // Prepare item details
            $itemDetails = [];
            foreach ($order->orderDetails as $detail) {
                $itemDetails[] = [
                    'id' => $detail->product_id,
                    'price' => (int) $detail->unit_price,
                    'quantity' => $detail->quantity,
                    'name' => $detail->product_name,
                ];
            }

            // Add shipping cost as item
            if ($order->shipping_cost > 0) {
                $itemDetails[] = [
                    'id' => 'shipping',
                    'price' => (int) $order->shipping_cost,
                    'quantity' => 1,
                    'name' => 'Ongkos Kirim - ' . $order->shipping_method,
                ];
            }

            // Customer details
            $customerDetails = [
                'first_name' => $order->orderDestination->recipient_name ?? $order->customer_name,
                'email' => $order->user->email,
                'phone' => $order->orderDestination->recipient_phone ?? '',
                'billing_address' => [
                    'first_name' => $order->orderDestination->recipient_name ?? $order->customer_name,
                    'address' => $order->orderDestination->address ?? '',
                    'city' => $order->orderDestination->city->name ?? '',
                    'postal_code' => $order->orderDestination->postal_code ?? '',
                    'phone' => $order->orderDestination->recipient_phone ?? '',
                    'country_code' => 'IDN'
                ],
                'shipping_address' => [
                    'first_name' => $order->orderDestination->recipient_name ?? $order->customer_name,
                    'address' => $order->orderDestination->address ?? '',
                    'city' => $order->orderDestination->city->name ?? '',
                    'postal_code' => $order->orderDestination->postal_code ?? '',
                    'phone' => $order->orderDestination->recipient_phone ?? '',
                    'country_code' => 'IDN'
                ]
            ];

            // Transaction data
            $transactionData = [
                'transaction_details' => $transactionDetails,
                'item_details' => $itemDetails,
                'customer_details' => $customerDetails,
                'enabled_payments' => $this->getEnabledPayments($request->payment_method),
                'callbacks' => [
                    'finish' => route('orders.show', $order->id) . '?payment=success'
                ]
            ];

            // Generate snap token
            $snapToken = Snap::getSnapToken($transactionData);

            // Update order payment with transaction_id (snap token)
            // Set expiration time based on payment channel
            $expirationTimes = [
                'gopay' => 15, // 15 minutes
                'ovo' => 60,   // 60 minutes
                'dana' => 24 * 60, // 24 hours
                'shopeepay' => 15, // 15 minutes
                'bca_va' => 24 * 60, // 24 hours
                'bni_va' => 24 * 60, // 24 hours
                'bri_va' => 24 * 60, // 24 hours
                'permata_va' => 24 * 60, // 24 hours
                'other_va' => 24 * 60, // 24 hours
                'credit_card' => 24 * 60, // 24 hours
            ];

            $minutes = $expirationTimes[$request->payment_method] ?? 24 * 60; // Default 24 hours
            $paymentData['expired_at'] = now()->addMinutes($minutes);

            $orderPayment = OrderPayment::where('order_id', $order->id)->first();
            if ($orderPayment) {
                $orderPayment->update([
                    'transaction_id' => $snapToken,
                    'payment_type' => $request->payment_method,
                    'payment_data' => json_encode($transactionData),
                    'expired_at' => $paymentData['expired_at']
                ]);
            }

            return response()->json([
                'snap_token' => $snapToken,
                'order_id' => $order->order_number
            ]);

        } catch (\Exception $e) {
            \Log::error('Midtrans Snap Token Error: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'payment_method' => $request->payment_method ?? 'not_provided',
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Gagal membuat token pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get enabled payments based on selected method
     */
    private function getEnabledPayments($paymentMethod)
    {
        $paymentMethods = [
            'gopay' => ['gopay'],
            'ovo' => ['ovo'],
            'dana' => ['dana'],
            'shopeepay' => ['shopeepay'],
            'bca_va' => ['bca_va'],
            'bni_va' => ['bni_va'],
            'bri_va' => ['bri_va'],
            'permata_va' => ['permata_va'],
            'other_va' => ['other_va'],
            'credit_card' => ['credit_card'],
        ];

        return $paymentMethods[$paymentMethod] ?? ['credit_card', 'bca_va', 'bni_va', 'gopay'];
    }

    /**
     * Handle payment confirmation upload
     */
    public function confirmPayment(Request $request, $orderId)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'sender_name' => 'required|string|max:255',
            'transfer_amount' => 'required|numeric|min:0'
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        if ($order->payment_status !== 'pending') {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi sebelumnya');
        }

        // Store payment proof
        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        $order->update([
            'payment_proof' => $paymentProofPath,
            'sender_name' => $request->sender_name,
            'transfer_amount' => $request->transfer_amount,
            'payment_status' => 'waiting_confirmation',
            'paid_at' => now()
        ]);

        // Notify all admin users about payment confirmation
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            \App\Models\Notification::create([
                'title'   => 'Konfirmasi Pembayaran',
                'message' => 'Bukti pembayaran telah diunggah untuk Order #' . $order->order_number,
                'type'    => 'info',
                'user_id' => $admin->id,
                'order_id'=> $order->id,
                'url'     => route('admin.orders.show', $order->id),
            ]);
        }

        


        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Pesanan akan diproses setelah pembayaran dikonfirmasi.');
    }

    /**
     * Handle Midtrans webhook notification
     */
    public function midtransWebhook(Request $request)
    {
        try {
            $settings = Setting::first();
            
            // Configure Midtrans
            Config::$serverKey = $settings->midtrans_secret_key;
            Config::$isProduction = $settings->midtrans_is_production ?? false;

            // Get notification from Midtrans
            $notification = new Notification();
            
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status ?? null;
            $orderId = $notification->order_id;
            $transactionId = $notification->transaction_id;
            $paymentType = $notification->payment_type;
            $grossAmount = $notification->gross_amount;

            // Find order by order_number
            $order = Order::where('order_number', $orderId)->first();
            
            if (!$order) {
                \Log::error('Midtrans Webhook: Order not found - ' . $orderId);
                return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
            }

            // Find order payment
            $orderPayment = OrderPayment::where('order_id', $order->id)->first();
            
            if (!$orderPayment) {
                \Log::error('Midtrans Webhook: Order payment not found - ' . $orderId);
                return response()->json(['status' => 'error', 'message' => 'Order payment not found'], 404);
            }

            // Update payment data
            $paymentData = json_decode($orderPayment->payment_data, true) ?? [];
            $paymentData['midtrans_notification'] = [
                'transaction_id' => $transactionId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $paymentType,
                'gross_amount' => $grossAmount,
                'notification_time' => now()->toISOString()
            ];

            // Handle different transaction statuses
            switch ($transactionStatus) {
                case 'capture':
                    if ($fraudStatus == 'challenge') {
                        // Transaction is challenged by FDS
                        $this->updatePaymentStatus($order, $orderPayment, 'pending', $paymentData, $transactionId);
                        \Log::info('Midtrans Webhook: Payment challenged - ' . $orderId);
                    } else if ($fraudStatus == 'accept') {
                        // Transaction is accepted
                        $this->updatePaymentStatus($order, $orderPayment, 'paid', $paymentData, $transactionId);
                        \Log::info('Midtrans Webhook: Payment success (capture) - ' . $orderId);
                    }
                    break;
                    
                case 'settlement':
                    // Transaction is settled
                    $this->updatePaymentStatus($order, $orderPayment, 'paid', $paymentData, $transactionId);
                    \Log::info('Midtrans Webhook: Payment success (settlement) - ' . $orderId);
                    break;
                    
                case 'pending':
                    // Transaction is pending
                    $this->updatePaymentStatus($order, $orderPayment, 'pending', $paymentData, $transactionId);
                    \Log::info('Midtrans Webhook: Payment pending - ' . $orderId);
                    break;
                    
                case 'deny':
                    // Transaction is denied
                    $this->updatePaymentStatus($order, $orderPayment, 'failed', $paymentData, $transactionId);
                    \Log::info('Midtrans Webhook: Payment denied - ' . $orderId);
                    break;
                    
                case 'expire':
                    // Transaction is expired
                    $this->updatePaymentStatus($order, $orderPayment, 'expired', $paymentData, $transactionId);
                    \Log::info('Midtrans Webhook: Payment expired - ' . $orderId);
                    break;
                    
                case 'cancel':
                    // Transaction is cancelled
                    $this->updatePaymentStatus($order, $orderPayment, 'cancelled', $paymentData, $transactionId);
                    \Log::info('Midtrans Webhook: Payment cancelled - ' . $orderId);
                    break;
                    
                default:
                    \Log::warning('Midtrans Webhook: Unknown transaction status - ' . $transactionStatus . ' for order ' . $orderId);
                    break;
            }

            return response()->json(['status' => 'success']);
            
        } catch (\Exception $e) {
            \Log::error('Midtrans Webhook Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update payment status
     */
    private function updatePaymentStatus($order, $orderPayment, $status, $paymentData, $transactionId)
    {
        // Update order payment
        $orderPayment->update([
            'status' => $status,
            'transaction_id' => $transactionId,
            'payment_data' => json_encode($paymentData),
            'paid_at' => $status === 'paid' ? now() : null
        ]);

        // Update order
        $order->update([
            'payment_status' => $status,
        ]);

        // If payment is successful, you might want to trigger other actions
        if ($status === 'paid') {
            // Send email notification, update inventory, etc.
            // You can dispatch jobs here for heavy operations
        }
    }
}

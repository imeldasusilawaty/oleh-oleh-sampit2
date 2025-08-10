<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the cart.
     */
    public function index()
    {
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $cartItems = Cart::with(['product', 'product.images'])
                        ->where('user_id', Auth::id())
                        ->get()
                        ->filter(function($cart) {
                            return $cart->product && $cart->product->is_active;
                        })
                        ->map(function($cart) {
                            return [
                                'id' => $cart->id,
                                'product' => $cart->product,
                                'quantity' => $cart->quantity,
                                'price' => $cart->product->price,
                                'subtotal' => $cart->product->price * $cart->quantity
                            ];
                        });

        $total = $cartItems->sum('subtotal');

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Silakan login terlebih dahulu'], 401);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 404);
        }
        if (!$product->is_active) {
            return response()->json(['error' => 'Produk tidak tersedia'], 404);
        }

        $quantity = $request->quantity;
        
        // Check existing cart item
        $existingCart = Cart::where('user_id', Auth::id())
                           ->where('product_id', $product->id)
                           ->first();

        if ($existingCart) {
            $newQuantity = $existingCart->quantity + $quantity;
            if ($product->stock < $newQuantity) {
                return response()->json(['error' => 'Stok tidak mencukupi'], 400);
            }
            $existingCart->update([
                'quantity' => $newQuantity,
                'price' => $product->price
            ]);
        } else {
            if ($product->stock < $quantity) {
                return response()->json(['error' => 'Stok tidak mencukupi'], 400);
            }
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price
            ]);
        }

        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Silakan login terlebih dahulu'], 401);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::where('user_id', Auth::id())
                       ->where('product_id', $id)
                       ->first();

        if (!$cartItem) {
            return response()->json(['error' => 'Item tidak ditemukan di keranjang'], 404);
        }

        $product = $cartItem->product;
        if (!$product || !$product->is_active) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 404);
        }

        if ($product->stock < $request->quantity) {
            return response()->json(['error' => 'Stok tidak mencukupi'], 400);
        }

        $cartItem->update([
            'quantity' => $request->quantity,
            'price' => $product->price
        ]);

        $subtotal = $product->price * $request->quantity;
        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
        
        // Calculate new total
        $total = Cart::where('user_id', Auth::id())
                    ->with('product')
                    ->get()
                    ->sum(function($cart) {
                        return $cart->product->price * $cart->quantity;
                    });

        return response()->json([
            'success' => true,
            'subtotal' => number_format($subtotal, 0, ',', '.'),
            'total' => number_format($total, 0, ',', '.'),
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function remove($id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Silakan login terlebih dahulu'], 401);
        }

        $cartItem = Cart::where('user_id', Auth::id())
                       ->where('product_id', $id)
                       ->first();

        if (!$cartItem) {
            return response()->json(['error' => 'Item tidak ditemukan'], 404);
        }

        $cartItem->delete();
        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang',
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Clear all items from cart.
     */
    public function clear()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Silakan login terlebih dahulu'], 401);
        }

        Cart::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan'
        ]);
    }

    /**
     * Get cart count for navbar.
     */
    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $count = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json(['count' => $count]);
    }
}

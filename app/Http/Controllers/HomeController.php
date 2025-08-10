<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Get featured categories (limit to 6)
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        // Get featured products (limit to 4)
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->with(['categories', 'images'])
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        // If no featured products, get latest products
        if ($featuredProducts->count() < 4) {
            $featuredProducts = Product::where('is_active', true)
                ->with(['categories', 'images'])
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();
        }

        // Get website settings
        $settings = Setting::first();

        return view('home', compact('categories', 'featuredProducts', 'settings'));
    }
}

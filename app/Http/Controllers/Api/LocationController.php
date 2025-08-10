<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Get cities by province ID
     */
    public function getCities($provinceId)
    {
        try {
            $cities = City::where('province_id', $provinceId)
                         ->orderBy('name')
                         ->get(['id', 'name']);
            
            return response()->json($cities);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to load cities',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{
    /**
     * Store a new address
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'label' => 'required|string|max:255',
                'recipient_name' => 'required|string|max:255',
                'recipient_phone' => 'required|string|max:20',
                'province_id' => 'required|exists:provinces,id',
                'city_id' => 'required|exists:cities,id',
                'pos_code' => 'required|string|max:10',
                'detail' => 'required|string',
                'is_default' => 'boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $address = Address::create([
                'user_id' => Auth::id(),
                'label' => $request->label,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'province_id' => $request->province_id,
                'city_id' => $request->city_id,
                'pos_code' => $request->pos_code,
                'detail' => $request->detail,
                'is_default' => $request->boolean('is_default', false)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Alamat berhasil disimpan',
                'data' => $address->load(['city', 'province'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan alamat: ' . $e->getMessage()
            ], 500);
        }
    }
}

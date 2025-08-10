<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    /**
     * Calculate shipping cost using RajaOngkir API
     */
    public function calculate(Request $request)
    {
        try {
            $request->validate([
                'address_id' => 'required|exists:addresses,id',
                'courier' => 'required|in:jne,pos,tiki',
                'weight' => 'required|numeric|min:1'
            ]);

            // Get user's selected address
            $address = Address::where('id', $request->address_id)
                             ->where('user_id', Auth::id())
                             ->with('city')
                             ->first();

            if (!$address) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alamat tidak ditemukan'
                ], 404);
            }

            // Get RajaOngkir API key from settings
            $apiKey = Setting::where('key', 'rajaongkir_api_key')->value('value');
            if (!$apiKey) {
                return response()->json([
                    'success' => false,
                    'message' => 'RajaOngkir API key tidak dikonfigurasi'
                ], 500);
            }

            // Get origin city from settings (default to Sampit if not set)
            $originCityId = Setting::where('key', 'origin_city_id')->value('value') ?? '149'; // Sampit city ID

            // Calculate shipping cost via RajaOngkir
            $response = Http::withHeaders([
                'key' => $apiKey
            ])->post('https://api.rajaongkir.com/starter/cost', [
                'origin' => $originCityId,
                'destination' => $address->city_id,
                'weight' => (int) ($request->weight / 1000),
                'courier' => $request->courier
            ]);

            if (!$response->successful()) {
                Log::error('RajaOngkir API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghitung ongkos kirim'
                ], 500);
            }

            $data = $response->json();
            
            if ($data['rajaongkir']['status']['code'] !== 200) {
                return response()->json([
                    'success' => false,
                    'message' => $data['rajaongkir']['status']['description']
                ], 400);
            }

            $results = $data['rajaongkir']['results'][0] ?? null;
            if (!$results || empty($results['costs'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada layanan pengiriman tersedia'
                ], 404);
            }

            // Format services for frontend
            $services = [];
            foreach ($results['costs'] as $cost) {
                $services[] = [
                    'service' => $cost['service'],
                    'description' => $cost['description'],
                    'cost' => $cost['cost'][0]['value'],
                    'etd' => $cost['cost'][0]['etd'] . ' hari'
                ];
            }

            return response()->json([
                'success' => true,
                'services' => $services,
                'courier' => strtoupper($request->courier),
                'destination' => $address->city->name
            ]);

        } catch (\Exception $e) {
            Log::error('Shipping calculation error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghitung ongkos kirim'
            ], 500);
        }
    }
}

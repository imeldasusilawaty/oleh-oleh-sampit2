<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Address;
use App\Models\Province;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show the settings form.
     */
    public function index()
    {
        $settings = Setting::first();
        
        // Create default settings if none exist
        if (!$settings) {
            $settings = Setting::create([
                'website_name' => 'Oleh-Oleh Sampit',
            ]);
        }

        // Get admin address (origin address for shipping)
        $adminAddress = Address::admin()->with(['province', 'city'])->first();
        
        // Get provinces for dropdown
        $provinces = Province::orderBy('name')->get();
        
        // Get cities if admin address exists
        $cities = [];
        if ($adminAddress && $adminAddress->province_id) {
            $cities = City::where('province_id', $adminAddress->province_id)
                         ->orderBy('name')
                         ->get();
        }

        return view('admin.settings.index', compact('settings', 'adminAddress', 'provinces', 'cities'));
    }

    /**
     * Update the settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'website_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'maps' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rajaongkir_api' => 'nullable|string|max:255',
            'midtrans_secret_key' => 'nullable|string|max:255',
            'midtrans_client_key' => 'nullable|string|max:255',
            'midtrans_is_production' => 'boolean',
            // Admin address validation
            'admin_province_id' => 'required|exists:provinces,id',
            'admin_city_id' => 'required|exists:cities,id',
            'admin_pos_code' => 'required|string|max:10',
            'admin_detail' => 'required|string|max:500',
            'admin_recipient_name' => 'required|string|max:255',
            'admin_recipient_phone' => 'required|string|max:20',
        ], [
            'website_name.required' => 'Nama website wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'facebook.url' => 'Format URL Facebook tidak valid.',
            'instagram.url' => 'Format URL Instagram tidak valid.',
            'logo.image' => 'File harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
            // Admin address validation messages
            'admin_province_id.required' => 'Provinsi alamat asal wajib dipilih.',
            'admin_province_id.exists' => 'Provinsi yang dipilih tidak valid.',
            'admin_city_id.required' => 'Kota/Kabupaten alamat asal wajib dipilih.',
            'admin_city_id.exists' => 'Kota/Kabupaten yang dipilih tidak valid.',
            'admin_pos_code.required' => 'Kode pos alamat asal wajib diisi.',
            'admin_detail.required' => 'Alamat lengkap asal wajib diisi.',
            'admin_recipient_name.required' => 'Nama pengirim wajib diisi.',
            'admin_recipient_phone.required' => 'Nomor telepon pengirim wajib diisi.',
        ]);

        $settings = Setting::first();
        
        if (!$settings) {
            $settings = new Setting();
        }

        $data = $request->only([
            'website_name', 'email', 'phone', 'address', 'facebook', 
            'instagram', 'maps', 'rajaongkir_api', 'midtrans_secret_key', 
            'midtrans_client_key', 'midtrans_is_production'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($settings->exists) {
            $settings->update($data);
        } else {
            $settings->fill($data);
            $settings->save();
        }

        // Handle admin address (origin address for shipping)
        $adminAddress = Address::admin()->first();
        
        $addressData = [
            'province_id' => $request->admin_province_id,
            'city_id' => $request->admin_city_id,
            'pos_code' => $request->admin_pos_code,
            'detail' => $request->admin_detail,
            'recipient_name' => $request->admin_recipient_name,
            'recipient_phone' => $request->admin_recipient_phone,
            'type' => 'admin',
            'label' => 'Alamat Asal Pengiriman',
            'is_default' => true,
            'user_id' => auth()->user()->id
        ];
        
        if ($adminAddress) {
            // Update existing admin address
            $adminAddress->update($addressData);
        } else {
            // Create new admin address
            Address::create($addressData);
        }

        return redirect()->route('admin.settings')
            ->with('success', 'Pengaturan dan alamat asal pengiriman berhasil diperbarui.');
    }
}

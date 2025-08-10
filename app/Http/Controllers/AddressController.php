<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Province;
use App\Models\City;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the user's addresses.
     */
    public function index()
    {
        $addresses = auth()->user()->addresses()->with(['province', 'city'])->get();
        
        return view('addresses.index', compact('addresses'));
    }

    /**
     * Show the form for creating a new address.
     */
    public function create()
    {
        $provinces = Province::orderBy('name')->get();
        
        return view('addresses.create', compact('provinces'));
    }

    /**
     * Store a newly created address in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'province_id' => 'required|exists:provinces,id',
            'city_id' => 'required|exists:cities,id',
            'pos_code' => 'required|string|max:10',
            'detail' => 'required|string',
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'is_default' => 'boolean',
        ], [
            'province_id.required' => 'Provinsi wajib dipilih.',
            'city_id.required' => 'Kota wajib dipilih.',
            'pos_code.required' => 'Kode pos wajib diisi.',
            'detail.required' => 'Alamat detail wajib diisi.',
            'label.required' => 'Label alamat wajib diisi.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon wajib diisi.',
        ]);

        // If this is set as default, remove default from other addresses
        if ($request->is_default) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        auth()->user()->addresses()->create($request->all());

        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified address.
     */
    public function edit(Address $address)
    {
        // dd($address->user_id, auth()->id());
        // Ensure user can only edit their own addresses
        if (strval($address->user_id) !== strval(auth()->id())) {
            abort(403);
        }

        $provinces = Province::orderBy('name')->get();
        $cities = City::where('province_id', $address->province_id)->orderBy('name')->get();
        
        return view('addresses.edit', compact('address', 'provinces', 'cities'));
    }

    /**
     * Update the specified address in storage.
     */
    public function update(Request $request, Address $address)
    {
        // Ensure user can only update their own addresses
        if (strval($address->user_id) !== strval(auth()->id())) {
            abort(403);
        }

        $request->validate([
            'province_id' => 'required|exists:provinces,id',
            'city_id' => 'required|exists:cities,id',
            'pos_code' => 'required|string|max:10',
            'detail' => 'required|string',
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'is_default' => 'boolean',
        ], [
            'province_id.required' => 'Provinsi wajib dipilih.',
            'city_id.required' => 'Kota wajib dipilih.',
            'pos_code.required' => 'Kode pos wajib diisi.',
            'detail.required' => 'Alamat detail wajib diisi.',
            'label.required' => 'Label alamat wajib diisi.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon wajib diisi.',
        ]);

        // If this is set as default, remove default from other addresses
        if ($request->is_default) {
            auth()->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($request->all());

        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil diperbarui.');
    }

    /**
     * Remove the specified address from storage.
     */
    public function destroy(Address $address)
    {
        // Ensure user can only delete their own addresses
        if (strval($address->user_id) !== strval(auth()->id())) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil dihapus.');
    }

    /**
     * Set the specified address as default.
     */
    public function setDefault(Address $address)
    {
        // dd($address->user_id, auth()->id());
        // Ensure user can only modify their own addresses
        if (strval($address->user_id) !== strval(auth()->id())) {
            abort(403);
        }

        // Remove default from all user addresses
        auth()->user()->addresses()->update(['is_default' => false]);
        
        // Set this address as default
        $address->update(['is_default' => true]);

        return redirect()->route('addresses.index')->with('success', 'Alamat utama berhasil diperbarui.');
    }

    /**
     * Get cities by province (AJAX endpoint).
     */
    public function getCities(Request $request)
    {
        $cities = City::where('province_id', $request->province_id)
                     ->orderBy('name')
                     ->get(['id', 'name']);
        
        return response()->json($cities);
    }
}

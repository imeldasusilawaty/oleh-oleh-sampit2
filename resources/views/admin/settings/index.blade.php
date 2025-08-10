@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page-title', 'Pengaturan Website')
@section('page-description', 'Kelola konfigurasi dan pengaturan website')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Settings -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Website Information -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Informasi Website</h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Website Name -->
                    <div>
                        <label for="website_name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Website <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="website_name" 
                               id="website_name"
                               value="{{ old('website_name', $settings->website_name ?? '') }}"
                               required
                               class="input @error('website_name') border-red-300 @enderror"
                               placeholder="Masukkan nama website">
                        @error('website_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>



                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor Telepon
                            </label>
                            <input type="text" 
                                   name="phone" 
                                   id="phone"
                                   value="{{ old('phone', $settings->phone ?? '') }}"
                                   class="input @error('phone') border-red-300 @enderror"
                                   placeholder="Masukkan nomor telepon">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Email
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   value="{{ old('email', $settings->email ?? '') }}"
                                   class="input @error('email') border-red-300 @enderror"
                                   placeholder="Masukkan email">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat
                        </label>
                        <textarea name="address" 
                                  id="address"
                                  rows="3"
                                  class="input @error('address') border-red-300 @enderror"
                                  placeholder="Masukkan alamat lengkap">{{ old('address', $settings->address ?? '') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Media Sosial</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="facebook" class="block text-sm font-medium text-gray-700 mb-1">
                            <i data-lucide="facebook" class="h-4 w-4 inline mr-1"></i>
                            Facebook URL
                        </label>
                        <input type="url" 
                               name="facebook" 
                               id="facebook"
                               value="{{ old('facebook', $settings->facebook ?? '') }}"
                               class="input @error('facebook') border-red-300 @enderror"
                               placeholder="https://facebook.com/username">
                        @error('facebook')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="instagram" class="block text-sm font-medium text-gray-700 mb-1">
                            <i data-lucide="instagram" class="h-4 w-4 inline mr-1"></i>
                            Instagram URL
                        </label>
                        <input type="url" 
                               name="instagram" 
                               id="instagram"
                               value="{{ old('instagram', $settings->instagram ?? '') }}"
                               class="input @error('instagram') border-red-300 @enderror"
                               placeholder="https://instagram.com/username">
                        @error('instagram')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- API Configuration -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Konfigurasi API</h3>
                
                <div class="space-y-6">
                    <!-- RajaOngkir API -->
                    <div>
                        <h4 class="text-md font-medium text-gray-800 mb-4">RajaOngkir API (Ongkos Kirim)</h4>
                        <div>
                            <label for="rajaongkir_api" class="block text-sm font-medium text-gray-700 mb-1">
                                API Key
                            </label>
                            <input type="text" 
                                   name="rajaongkir_api" 
                                   id="rajaongkir_api"
                                   value="{{ old('rajaongkir_api', $settings->rajaongkir_api ?? '') }}"
                                   class="input @error('rajaongkir_api') border-red-300 @enderror"
                                   placeholder="Masukkan RajaOngkir API Key">
                            @error('rajaongkir_api')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Midtrans API -->
                    <div>
                        <h4 class="text-md font-medium text-gray-800 mb-4">Midtrans API (Payment Gateway)</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="midtrans_secret_key" class="block text-sm font-medium text-gray-700 mb-1">
                                    Secret Key
                                </label>
                                <input type="text" 
                                       name="midtrans_secret_key" 
                                       id="midtrans_secret_key"
                                       value="{{ old('midtrans_secret_key', $settings->midtrans_secret_key ?? '') }}"
                                       class="input @error('midtrans_secret_key') border-red-300 @enderror"
                                       placeholder="Masukkan Midtrans Secret Key">
                                @error('midtrans_secret_key')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="midtrans_client_key" class="block text-sm font-medium text-gray-700 mb-1">
                                    Client Key
                                </label>
                                <input type="text" 
                                       name="midtrans_client_key" 
                                       id="midtrans_client_key"
                                       value="{{ old('midtrans_client_key', $settings->midtrans_client_key ?? '') }}"
                                       class="input @error('midtrans_client_key') border-red-300 @enderror"
                                       placeholder="Masukkan Midtrans Client Key">
                                @error('midtrans_client_key')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="midtrans_is_production" 
                                       id="midtrans_is_production"
                                       value="1"
                                       {{ old('midtrans_is_production', $settings->midtrans_is_production ?? false) ? 'checked' : '' }}
                                       class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                <label for="midtrans_is_production" class="ml-2 block text-sm text-gray-900">
                                    Mode Produksi Midtrans
                                </label>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">
                                Aktifkan untuk menggunakan Midtrans production environment
                            </p>
                            @error('midtrans_is_production')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Website Logo -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Logo Website</h3>
                
                @if($settings && $settings->logo)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $settings->logo) }}" 
                             alt="Current Logo" 
                             class="h-20 w-auto mx-auto">
                    </div>
                @endif
                
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
                    <div class="space-y-1 text-center">
                        <div id="logo-preview" class="hidden">
                            <img id="preview-logo" class="mx-auto h-20 w-auto" src="" alt="Preview">
                        </div>
                        <div id="logo-upload-placeholder">
                            <i data-lucide="upload" class="mx-auto h-12 w-12 text-gray-400"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="logo" class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                    <span>{{ $settings && $settings->logo ? 'Ganti logo' : 'Upload logo' }}</span>
                                    <input id="logo" name="logo" type="file" accept="image/*" class="sr-only" onchange="previewLogo(this)">
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, SVG hingga 2MB</p>
                        </div>
                    </div>
                </div>
                @error('logo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Google Maps -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Google Maps</h3>
                
                <div>
                    <label for="maps" class="block text-sm font-medium text-gray-700 mb-1">
                        Google Maps Embed URL
                    </label>
                    <textarea name="maps" 
                              id="maps"
                              rows="4"
                              class="input @error('maps') border-red-300 @enderror"
                              placeholder="Masukkan URL embed Google Maps">{{ old('maps', $settings->maps ?? '') }}</textarea>
                    @error('maps')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">
                        Dapatkan URL embed dari Google Maps → Share → Embed a map
                    </p>
                </div>
            </div>



           
        </div>
        
    </div>
 <!-- Admin Address (Origin Address) -->
 <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">
                    <i data-lucide="map-pin" class="h-5 w-5 inline mr-2"></i>
                    Alamat Asal Pengiriman
                </h3>
                <p class="text-sm text-gray-600 mb-4">
                    Alamat ini akan digunakan sebagai titik asal untuk perhitungan ongkos kirim RajaOngkir.
                </p>
                
                <div class="space-y-4">
                    <!-- Province -->
                    <div>
                        <label for="admin_province_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Provinsi <span class="text-red-500">*</span>
                        </label>
                        <select name="admin_province_id" 
                                id="admin_province_id"
                                onchange="loadCities(this.value)"
                                class="input @error('admin_province_id') border-red-300 @enderror" required>
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}" 
                                        {{ old('admin_province_id', $adminAddress->province_id ?? '') == $province->id ? 'selected' : '' }}>
                                    {{ $province->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('admin_province_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label for="admin_city_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Kota/Kabupaten <span class="text-red-500">*</span>
                        </label>
                        <select name="admin_city_id" 
                                id="admin_city_id"
                                class="input @error('admin_city_id') border-red-300 @enderror" required>
                            <option value="">Pilih Kota/Kabupaten</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" 
                                        {{ old('admin_city_id', $adminAddress->city_id ?? '') == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('admin_city_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Postal Code -->
                    <div>
                        <label for="admin_pos_code" class="block text-sm font-medium text-gray-700 mb-1">
                            Kode Pos <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="admin_pos_code" 
                               id="admin_pos_code"
                               value="{{ old('admin_pos_code', $adminAddress->pos_code ?? '') }}"
                               maxlength="10"
                               class="input @error('admin_pos_code') border-red-300 @enderror"
                               placeholder="Masukkan kode pos" required>
                        @error('admin_pos_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Detail Address -->
                    <div>
                        <label for="admin_detail" class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="admin_detail" 
                                  id="admin_detail"
                                  rows="3"
                                  class="input @error('admin_detail') border-red-300 @enderror"
                                  placeholder="Masukkan alamat lengkap (jalan, nomor, RT/RW, kelurahan, kecamatan)" required>{{ old('admin_detail', $adminAddress->detail ?? '') }}</textarea>
                        @error('admin_detail')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Recipient Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="admin_recipient_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Pengirim <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="admin_recipient_name" 
                                   id="admin_recipient_name"
                                   value="{{ old('admin_recipient_name', $adminAddress->recipient_name ?? '') }}"
                                   class="input @error('admin_recipient_name') border-red-300 @enderror"
                                   placeholder="Nama toko/pengirim" required>
                            @error('admin_recipient_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="admin_recipient_phone" class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor Telepon <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" 
                                   name="admin_recipient_phone" 
                                   id="admin_recipient_phone"
                                   value="{{ old('admin_recipient_phone', $adminAddress->recipient_phone ?? '') }}"
                                   class="input @error('admin_recipient_phone') border-red-300 @enderror"
                                   placeholder="08xxxxxxxxxx" required>
                            @error('admin_recipient_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Last Updated -->
            @if($settings && $settings->updated_at)
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Update</h3>
                    <div class="text-sm text-gray-600">
                        <p>Terakhir diperbarui:</p>
                        <p class="font-medium text-gray-900">{{ $settings->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            @endif
    <!-- Submit Button -->
    <div class="flex justify-end">
        <button type="submit" class="btn bg-primary-600 hover:bg-primary-700 text-white">
            <i data-lucide="save" class="h-4 w-4 mr-2"></i>
            Simpan Pengaturan
        </button>
    </div>
</form>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Preview uploaded logo
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('preview-logo').src = e.target.result;
                document.getElementById('logo-preview').classList.remove('hidden');
                document.getElementById('logo-upload-placeholder').classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }



    // Load cities based on selected province
    async function loadCities(provinceId) {
        const citySelect = document.getElementById('admin_city_id');
        
        // Clear existing options
        citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
        
        if (!provinceId) return;
        
        try {
            const response = await fetch(`/api/cities/${provinceId}`);
            const cities = await response.json();
            
            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.id;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error loading cities:', error);
        }
    }

    // Format phone number
    document.getElementById('phone').addEventListener('input', function() {
        // Allow numbers, spaces, hyphens, parentheses, and plus sign
        this.value = this.value.replace(/[^0-9\s\-\(\)\+]/g, '');
    });
    
    // Format admin recipient phone number
    document.getElementById('admin_recipient_phone').addEventListener('input', function() {
        // Allow only numbers for Indonesian phone format
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endpush
@endsection

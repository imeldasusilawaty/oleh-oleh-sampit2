@extends('layouts.app')

@section('title', 'Edit Alamat')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center mb-4">
                <a href="{{ route('addresses.index') }}" 
                   class="text-gray-400 hover:text-gray-600 mr-4">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Edit Alamat</h1>
            </div>
            <p class="text-gray-600">Perbarui informasi alamat pengiriman</p>
        </div>

        <!-- Form -->
        <div class="bg-white shadow rounded-lg">
            <form method="POST" action="{{ route('addresses.update', $address) }}" class="p-6 space-y-6">
                @csrf
                @method('PATCH')

                <!-- Label -->
                <div>
                    <label for="label" class="block text-sm font-medium text-gray-700 mb-2">
                        Label Alamat <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="label" 
                           id="label"
                           value="{{ old('label', $address->label) }}"
                           placeholder="Contoh: Rumah, Kantor, Kos"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('label') border-red-300 @enderror"
                           required>
                    @error('label')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Recipient Name -->
                <div>
                    <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Penerima <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="recipient_name" 
                           id="recipient_name"
                           value="{{ old('recipient_name', $address->recipient_name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('recipient_name') border-red-300 @enderror"
                           required>
                    @error('recipient_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Recipient Phone -->
                <div>
                    <label for="recipient_phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" 
                           name="recipient_phone" 
                           id="recipient_phone"
                           value="{{ old('recipient_phone', $address->recipient_phone) }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('recipient_phone') border-red-300 @enderror"
                           required>
                    @error('recipient_phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Province -->
                <div>
                    <label for="province_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Provinsi <span class="text-red-500">*</span>
                    </label>
                    <select name="province_id" 
                            id="province_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('province_id') border-red-300 @enderror"
                            required>
                        <option value="">Pilih Provinsi</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}" {{ old('province_id', $address->province_id) == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('province_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- City -->
                <div>
                    <label for="city_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kota/Kabupaten <span class="text-red-500">*</span>
                    </label>
                    <select name="city_id" 
                            id="city_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('city_id') border-red-300 @enderror"
                            required>
                        <option value="">Pilih Kota/Kabupaten</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ old('city_id', $address->city_id) == $city->id ? 'selected' : '' }}>
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('city_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Postal Code -->
                <div>
                    <label for="pos_code" class="block text-sm font-medium text-gray-700 mb-2">
                        Kode Pos <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="pos_code" 
                           id="pos_code"
                           value="{{ old('pos_code', $address->pos_code) }}"
                           placeholder="12345"
                           maxlength="10"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('pos_code') border-red-300 @enderror"
                           required>
                    @error('pos_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Detail Address -->
                <div>
                    <label for="detail" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="detail" 
                              id="detail"
                              rows="3"
                              placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('detail') border-red-300 @enderror"
                              required>{{ old('detail', $address->detail) }}</textarea>
                    @error('detail')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Set as Default -->
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="is_default" 
                           id="is_default"
                           value="1"
                           {{ old('is_default', $address->is_default) ? 'checked' : '' }}
                           class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                    <label for="is_default" class="ml-2 block text-sm text-gray-900">
                        Jadikan sebagai alamat utama
                    </label>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('addresses.index') }}" 
                       class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                        Perbarui Alamat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Load cities when province changes
    document.getElementById('province_id').addEventListener('change', function() {
        const provinceId = this.value;
        const citySelect = document.getElementById('city_id');
        const currentCityId = citySelect.value;
        
        // Clear city options except current selection
        citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
        
        if (provinceId) {
            fetch(`/addresses/cities?province_id=${provinceId}`)
                .then(response => response.json())
                .then(cities => {
                    cities.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city.id;
                        option.textContent = city.name;
                        if (city.id == currentCityId) {
                            option.selected = true;
                        }
                        citySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading cities:', error);
                });
        }
    });
</script>
@endsection

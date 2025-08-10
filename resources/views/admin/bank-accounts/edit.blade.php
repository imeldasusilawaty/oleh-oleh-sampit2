@extends('layouts.admin')

@section('title', 'Edit Akun Bank')
@section('page-title', 'Edit Akun Bank')
@section('page-description', 'Perbarui informasi akun bank')

@section('page-actions')
<a href="{{ route('admin.bank-accounts.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white">
    <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i>
    Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.bank-accounts.update', $bankAccount) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Informasi Akun Bank</h3>
            
            <div class="grid grid-cols-1 gap-6">
                <!-- Bank Name -->
                <div>
                    <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Bank <span class="text-red-500">*</span>
                    </label>
                    <select name="bank_name" 
                            id="bank_name" 
                            required
                            class="input @error('bank_name') border-red-300 @enderror">
                        <option value="">Pilih bank...</option>
                        <option value="BCA" {{ old('bank_name', $bankAccount->bank_name) == 'BCA' ? 'selected' : '' }}>Bank Central Asia (BCA)</option>
                        <option value="BNI" {{ old('bank_name', $bankAccount->bank_name) == 'BNI' ? 'selected' : '' }}>Bank Negara Indonesia (BNI)</option>
                        <option value="BRI" {{ old('bank_name', $bankAccount->bank_name) == 'BRI' ? 'selected' : '' }}>Bank Rakyat Indonesia (BRI)</option>
                        <option value="Mandiri" {{ old('bank_name', $bankAccount->bank_name) == 'Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                        <option value="CIMB Niaga" {{ old('bank_name', $bankAccount->bank_name) == 'CIMB Niaga' ? 'selected' : '' }}>CIMB Niaga</option>
                        <option value="Danamon" {{ old('bank_name', $bankAccount->bank_name) == 'Danamon' ? 'selected' : '' }}>Bank Danamon</option>
                        <option value="Permata" {{ old('bank_name', $bankAccount->bank_name) == 'Permata' ? 'selected' : '' }}>Bank Permata</option>
                        <option value="OCBC NISP" {{ old('bank_name', $bankAccount->bank_name) == 'OCBC NISP' ? 'selected' : '' }}>OCBC NISP</option>
                        <option value="Maybank" {{ old('bank_name', $bankAccount->bank_name) == 'Maybank' ? 'selected' : '' }}>Maybank Indonesia</option>
                        <option value="BSI" {{ old('bank_name', $bankAccount->bank_name) == 'BSI' ? 'selected' : '' }}>Bank Syariah Indonesia (BSI)</option>
                        <option value="BTN" {{ old('bank_name', $bankAccount->bank_name) == 'BTN' ? 'selected' : '' }}>Bank Tabungan Negara (BTN)</option>
                        <option value="Bukopin" {{ old('bank_name', $bankAccount->bank_name) == 'Bukopin' ? 'selected' : '' }}>Bank Bukopin</option>
                        <option value="Lainnya" {{ old('bank_name', $bankAccount->bank_name) == 'Lainnya' || !in_array($bankAccount->bank_name, ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB Niaga', 'Danamon', 'Permata', 'OCBC NISP', 'Maybank', 'BSI', 'BTN', 'Bukopin']) ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('bank_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Custom Bank Name (if "Lainnya" selected) -->
                <div id="custom-bank-name" class="{{ old('bank_name', $bankAccount->bank_name) == 'Lainnya' || !in_array($bankAccount->bank_name, ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB Niaga', 'Danamon', 'Permata', 'OCBC NISP', 'Maybank', 'BSI', 'BTN', 'Bukopin']) ? '' : 'hidden' }}">
                    <label for="custom_bank_name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Bank Lainnya <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="custom_bank_name" 
                           id="custom_bank_name"
                           value="{{ old('custom_bank_name', !in_array($bankAccount->bank_name, ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB Niaga', 'Danamon', 'Permata', 'OCBC NISP', 'Maybank', 'BSI', 'BTN', 'Bukopin']) ? $bankAccount->bank_name : '') }}"
                           class="input @error('custom_bank_name') border-red-300 @enderror"
                           placeholder="Masukkan nama bank">
                    @error('custom_bank_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Account Number -->
                <div>
                    <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">
                        Nomor Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="account_number" 
                           id="account_number"
                           value="{{ old('account_number', $bankAccount->account_number) }}"
                           required
                           class="input font-mono @error('account_number') border-red-300 @enderror"
                           placeholder="Masukkan nomor rekening">
                    @error('account_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Account Holder -->
                <div>
                    <label for="account_holder" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Pemegang Rekening <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="account_holder" 
                           id="account_holder"
                           value="{{ old('account_holder', $bankAccount->account_holder) }}"
                           required
                           class="input @error('account_holder') border-red-300 @enderror"
                           placeholder="Masukkan nama pemegang rekening">
                    @error('account_holder')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Branch -->
                <div>
                    <label for="branch" class="block text-sm font-medium text-gray-700 mb-1">
                        Cabang
                    </label>
                    <input type="text" 
                           name="branch" 
                           id="branch"
                           value="{{ old('branch', $bankAccount->branch) }}"
                           class="input @error('branch') border-red-300 @enderror"
                           placeholder="Masukkan nama cabang (opsional)">
                    @error('branch')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <div class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               id="is_active"
                               value="1"
                               {{ old('is_active', $bankAccount->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            Aktifkan akun bank
                        </label>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Akun bank yang tidak aktif tidak akan ditampilkan sebagai opsi pembayaran</p>
                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Tambahan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-700">Dibuat:</span>
                    <span class="text-gray-900">{{ $bankAccount->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Diperbarui:</span>
                    <span class="text-gray-900">{{ $bankAccount->updated_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                Batal
            </a>
            <button type="submit" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="save" class="h-4 w-4 mr-2"></i>
                Perbarui Akun Bank
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Show/hide custom bank name field
    document.getElementById('bank_name').addEventListener('change', function() {
        const customBankDiv = document.getElementById('custom-bank-name');
        const customBankInput = document.getElementById('custom_bank_name');
        
        if (this.value === 'Lainnya') {
            customBankDiv.classList.remove('hidden');
            customBankInput.required = true;
        } else {
            customBankDiv.classList.add('hidden');
            customBankInput.required = false;
            customBankInput.value = '';
        }
    });

    // Initialize on page load
    const currentBankName = '{{ old('bank_name', $bankAccount->bank_name) }}';
    const standardBanks = ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB Niaga', 'Danamon', 'Permata', 'OCBC NISP', 'Maybank', 'BSI', 'BTN', 'Bukopin'];
    
    if (currentBankName === 'Lainnya' || !standardBanks.includes(currentBankName)) {
        document.getElementById('custom-bank-name').classList.remove('hidden');
        document.getElementById('custom_bank_name').required = true;
    }

    // Format account number input (remove non-numeric characters)
    document.getElementById('account_number').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endpush
@endsection

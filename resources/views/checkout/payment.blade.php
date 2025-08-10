@extends('layouts.app')

@section('title', 'Pembayaran - ' . $order->order_number)

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('orders.show', $order->id) }}" class="text-gray-600 hover:text-primary-600 mr-4">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Pembayaran</h1>
                        <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                    </div>
                </div>
                
                <!-- Status Badge -->
                <div class="flex items-center space-x-2">
                    @if($order->payment_status === 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">
                            Menunggu Pembayaran
                        </span>
                    @elseif($order->payment_status === 'waiting_confirmation')
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            Menunggu Konfirmasi
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($order->payment_status === 'pending')
            <!-- Payment Instructions -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-start space-x-3 mb-4">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i data-lucide="info" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">Instruksi Pembayaran</h2>
                        <p class="text-gray-600 mb-4">Silakan transfer sesuai dengan nominal yang tertera ke rekening berikut:</p>
                    </div>
                </div>

                <!-- Bank Account Info -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bank</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $order->bankAccount->bank_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening</label>
                            <div class="flex items-center space-x-2">
                                <p class="text-lg font-semibold text-gray-900" id="account-number">{{ $order->bankAccount->account_number }}</p>
                                <button type="button" onclick="copyAccountNumber()" 
                                        class="text-primary-600 hover:text-primary-700 p-1">
                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Atas Nama</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $order->bankAccount->account_holder }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Transfer</label>
                            <div class="flex items-center space-x-2">
                                <p class="text-xl font-bold text-primary-600" id="transfer-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                <button type="button" onclick="copyAmount()" 
                                        class="text-primary-600 hover:text-primary-700 p-1">
                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start space-x-2">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0"></i>
                        <div>
                            <h3 class="font-medium text-yellow-800 mb-2">Penting!</h3>
                            <ul class="text-sm text-yellow-700 space-y-1">
                                <li>• Transfer sesuai dengan nominal yang tertera ({{ number_format($order->total_amount, 0, ',', '.') }})</li>
                                <li>• Simpan bukti transfer untuk konfirmasi pembayaran</li>
                                <li>• Pesanan akan diproses setelah pembayaran dikonfirmasi</li>
                                <li>• Batas waktu pembayaran: 24 jam setelah pesanan dibuat</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Payment Confirmation Form -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Konfirmasi Pembayaran</h3>
                    
                    <form action="{{ route('checkout.confirm-payment', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="sender_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Pengirim *</label>
                                <input type="text" id="sender_name" name="sender_name" 
                                       value="{{ old('sender_name') }}" 
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500" 
                                       placeholder="Nama sesuai rekening pengirim" required>
                                @error('sender_name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="transfer_amount" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Transfer *</label>
                                <input type="number" id="transfer_amount" name="transfer_amount" 
                                       value="{{ old('transfer_amount', $order->total_amount) }}" 
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-primary-500 focus:border-primary-500"  readonly
                                       placeholder="Nominal yang ditransfer" required>
                                @error('transfer_amount')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-1">Bukti Transfer *</label>
                            <div id="upload-area" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-primary-400 transition-colors">
                                <div id="upload-content" class="space-y-1 text-center">
                                    <i data-lucide="upload" class="mx-auto h-12 w-12 text-gray-400"></i>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="payment_proof" class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                            <span>Upload bukti transfer</span>
                                            <input id="payment_proof" name="payment_proof" type="file" 
                                                   accept="image/jpeg,image/png,image/jpg" class="sr-only" required>
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, JPEG hingga 2MB</p>
                                </div>
                                
                                <!-- Image Preview -->
                                <div id="image-preview" class="hidden">
                                    <div class="relative">
                                        <img id="preview-image" src="" alt="Preview" class="max-w-full max-h-64 rounded-lg shadow-md">
                                        <button type="button" id="remove-image" 
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-colors">
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                    <p id="file-name" class="text-sm text-gray-600 mt-2 text-center"></p>
                                    <p class="text-xs text-gray-500 mt-1 text-center">Klik tombol X untuk mengganti gambar</p>
                                </div>
                            </div>
                            @error('payment_proof')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium">
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        @else
            <!-- Payment Confirmed -->
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle" class="w-8 h-8 text-green-600"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900 mb-2">Bukti Pembayaran Telah Diterima</h2>
                <p class="text-gray-600 mb-6">Terima kasih! Bukti pembayaran Anda sedang dalam proses verifikasi. Kami akan mengonfirmasi pembayaran dalam 1x24 jam.</p>
                
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('orders.show', $order->id) }}" 
                       class="bg-primary-600 text-white px-6 py-2 rounded-md hover:bg-primary-700 transition-colors duration-200">
                        Lihat Detail Pesanan
                    </a>
                    <a href="{{ route('orders.index') }}" 
                       class="bg-gray-200 text-gray-800 px-6 py-2 rounded-md hover:bg-gray-300 transition-colors duration-200">
                        Daftar Pesanan
                    </a>
                </div>
            </div>
        @endif

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h3>
            
            <div class="space-y-3">
                @foreach($order->orderDetails as $detail)
                    <div class="flex items-center space-x-3 py-2">
                        <img src="{{ $detail->product->image }}" 
                             alt="{{ $detail->product->name }}" 
                             class="w-12 h-12 object-cover rounded-lg">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $detail->product->name }}</p>
                            <p class="text-sm text-gray-600">{{ $detail->quantity }}x @ Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-semibold text-gray-900">
                            Rp {{ number_format($detail->total_price, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
                
                <div class="border-t border-gray-200 pt-3">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600">Ongkos Kirim ({{ $order->shipping_method }})</span>
                        <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span class="text-primary-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyAccountNumber() {
    const accountNumber = document.getElementById('account-number').textContent;
    navigator.clipboard.writeText(accountNumber).then(() => {
        showNotification('Nomor rekening berhasil disalin!');
    });
}

function copyAmount() {
    const amount = '{{ $order->total_amount }}';
    navigator.clipboard.writeText(amount).then(() => {
        showNotification('Nominal transfer berhasil disalin!');
    });
}

function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    const bgColor = type === 'error' ? 'bg-red-500' : 'bg-green-500';
    notification.className = `fixed top-4 right-4 ${bgColor} text-white px-4 py-2 rounded-md shadow-lg z-50 transition-all duration-300`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// File upload preview and validation
document.getElementById('payment_proof').addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (file) {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            showNotification('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.', 'error');
            this.value = '';
            return;
        }
        
        // Validate file size (2MB = 2 * 1024 * 1024 bytes)
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            showNotification('Ukuran file terlalu besar. Maksimal 2MB.', 'error');
            this.value = '';
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('file-name').textContent = file.name;
            document.getElementById('upload-content').classList.add('hidden');
            document.getElementById('image-preview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Remove image functionality
document.getElementById('remove-image').addEventListener('click', function() {
    document.getElementById('payment_proof').value = '';
    document.getElementById('preview-image').src = '';
    document.getElementById('file-name').textContent = '';
    document.getElementById('upload-content').classList.remove('hidden');
    document.getElementById('image-preview').classList.add('hidden');
});

// Drag and drop functionality
const uploadArea = document.getElementById('upload-area');

uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('border-primary-400', 'bg-primary-50');
});

uploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('border-primary-400', 'bg-primary-50');
});

uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('border-primary-400', 'bg-primary-50');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('payment_proof').files = files;
        document.getElementById('payment_proof').dispatchEvent(new Event('change'));
    }
});
</script>
@endsection

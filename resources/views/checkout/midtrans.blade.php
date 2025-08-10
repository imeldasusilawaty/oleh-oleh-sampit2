@extends('layouts.app')

@section('title', 'Pembayaran Digital - ' . $order->order_number)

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
                        <h1 class="text-2xl font-bold text-gray-900">Pembayaran Digital</h1>
                        <p class="text-sm text-gray-600">{{ $order->order_number }}</p>
                    </div>
                </div>
                
                <!-- Status Badge -->
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">
                    Menunggu Pembayaran
                </span>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Payment Options -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="smartphone" class="w-8 h-8 text-primary-600"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900 mb-2">Pilih Metode Pembayaran</h2>
                <p class="text-gray-600">Total pembayaran: <span class="font-bold text-primary-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span></p>
            </div>

            @if($order->payment_method === 'midtrans' && !$order->latestPayment->expired_at)
            <!-- Payment Methods Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                <!-- E-Wallets -->
                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('gopay')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-blue-600 font-bold text-sm">GP</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">GoPay</h3>
                            <p class="text-sm text-gray-600">Bayar dengan GoPay</p>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('ovo')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-purple-600 font-bold text-sm">OVO</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">OVO</h3>
                            <p class="text-sm text-gray-600">Bayar dengan OVO</p>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('dana')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-blue-600 font-bold text-sm">DANA</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">DANA</h3>
                            <p class="text-sm text-gray-600">Bayar dengan DANA</p>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('shopeepay')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <span class="text-orange-600 font-bold text-sm">SP</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">ShopeePay</h3>
                            <p class="text-sm text-gray-600">Bayar dengan ShopeePay</p>
                        </div>
                    </div>
                </div>

                <!-- Virtual Account -->
                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('bca_va')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-blue-600 font-bold text-sm">BCA</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">BCA Virtual Account</h3>
                            <p class="text-sm text-gray-600">Transfer via ATM/Mobile Banking</p>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('bni_va')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <span class="text-orange-600 font-bold text-sm">BNI</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">BNI Virtual Account</h3>
                            <p class="text-sm text-gray-600">Transfer via ATM/Mobile Banking</p>
                        </div>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('bri_va')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-blue-600 font-bold text-sm">BRI</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">BRI Virtual Account</h3>
                            <p class="text-sm text-gray-600">Transfer via ATM/Mobile Banking</p>
                        </div>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('permata_va')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <span class="text-red-600 font-bold text-sm">PRM</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Permata Virtual Account</h3>
                            <p class="text-sm text-gray-600">Transfer via ATM/Mobile Banking</p>
                        </div>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:border-primary-300 cursor-pointer transition-colors" onclick="selectPayment('credit_card')">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="credit-card" class="w-6 h-6 text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Kartu Kredit/Debit</h3>
                            <p class="text-sm text-gray-600">Visa, Mastercard, JCB</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start space-x-2">
                    <i data-lucide="info" class="w-5 h-5 text-blue-600 mt-0.5"></i>
                    <div>
                        <h4 class="font-medium text-blue-800 mb-1">Cara Pembayaran</h4>
                        <p class="text-sm text-blue-700">
                            Pilih metode pembayaran di atas, lalu klik "Bayar Sekarang" untuk melanjutkan ke halaman pembayaran.
                        </p>
                    </div>
                </div>
            </div>
            <!-- Action Buttons -->
            <div class="flex space-x-4">
                <button type="button" onclick="processPayment()" id="payButton"
                        class="flex-1 bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium disabled:bg-gray-400 disabled:cursor-not-allowed">
                    <span id="payButtonText">Bayar Sekarang</span>
                    <div id="payButtonLoader" class="hidden inline-flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </div>
                </button>
                <a href="{{ route('orders.show', $order->id) }}" 
                   class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-md hover:bg-gray-300 transition-colors duration-200 font-medium text-center">
                    Kembali ke Pesanan
                </a>
            </div>
            @elseif($order->latestPayment->expired_at && $order->latestPayment->expired_at < now())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex items-start space-x-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mt-0.5"></i>
                    <div>
                        <h4 class="font-medium text-red-800 mb-1">Pembayaran Tidak Valid</h4>
                        <p class="text-sm text-red-700">
                            Transaksi ini sudah tidak valid karena melebihi batas waktu pembayaran.
                        </p>
                    </div>
                </div>
            </div>
            @else
                <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="credit-card" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-2">Status Pembayaran</h3>
                            <p class="text-sm text-gray-600 mb-3">
                                Pembayaran sudah dibuat. Sisa waktu pembayaran Anda sampai {{ $order->latestPayment->expired_at->format('d M Y, H:i') }}.
                            </p>
                            <p class="text-sm text-gray-600">
                                Silahkan klik tombol di bawah untuk melanjutkan proses pembayaran.
                            </p>
                            <p class="text-sm text-yellow-600 mt-3">
                                <i data-lucide="clock" class="w-4 h-4 inline mr-1"></i>
                                Batas waktu pembayaran: {{ $order->latestPayment->expired_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Action Buttons -->
                <div class="flex space-x-4">
                    <button type="button" data-snap-token="{{ $order->latestPayment->transaction_id }}" onclick="handleRepayment()" id="repaymentButton"
                            class="flex-1 bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 transition-colors duration-200 font-medium disabled:bg-gray-400 disabled:cursor-not-allowed">
                        <span id="repaymentButtonText">Bayar Sekarang</span>
                        <div id="repaymentButtonLoader" class="hidden inline-flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </div>
                    </button>
                    <a href="{{ route('orders.show', $order->id) }}" 
                       class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-md hover:bg-gray-300 transition-colors duration-200 font-medium text-center">
                        Kembali ke Pesanan
                    </a>
                </div>
            @endif


            
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h3>
            
            <div class="space-y-3">
                @foreach($order->orderDetails as $detail)
                    <div class="flex items-center space-x-3 py-2">
                        <img src="{{ $detail->product->image }}" 
                             alt="{{ $detail->product_name }}" 
                             class="w-12 h-12 object-cover rounded-lg">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $detail->product_name }}</p>
                            <p class="text-sm text-gray-600">{{ $detail->quantity }}x @ Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-semibold text-gray-900">
                            Rp {{ number_format($detail->total_price, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
                
                @if($order->shipping_cost > 0)
                    <div class="flex justify-between py-2 text-sm">
                        <span class="text-gray-600">Ongkos Kirim ({{ $order->shipping_method }})</span>
                        <span class="text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                @endif
                
                <div class="border-t border-gray-200 pt-3">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span>
                        <span class="text-primary-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $settings->midtrans_client_key }}"></script>
<script>
let selectedPaymentMethod = null;

function selectPayment(method) {
    // Remove previous selection
    document.querySelectorAll('.payment-method').forEach(el => {
        el.classList.remove('border-primary-300', 'bg-primary-50');
        el.classList.add('border-gray-200');
    });
    
    // Add selection to clicked element
    event.currentTarget.classList.remove('border-gray-200');
    event.currentTarget.classList.add('border-primary-300', 'bg-primary-50');
    
    selectedPaymentMethod = method;
    
    // Enable pay button
    const payButton = document.getElementById('payButton');
    payButton.disabled = false;
    payButton.classList.remove('bg-gray-400', 'cursor-not-allowed');
    payButton.classList.add('bg-primary-600', 'hover:bg-primary-700');
}

function processPayment() {
    if (!selectedPaymentMethod) {
        showAlert('Silakan pilih metode pembayaran terlebih dahulu', 'warning');
        return;
    }
    
    // Show loading state
    const payButton = document.getElementById('payButton');
    const payButtonText = document.getElementById('payButtonText');
    const payButtonLoader = document.getElementById('payButtonLoader');
    
    payButton.disabled = true;
    payButtonText.classList.add('hidden');
    payButtonLoader.classList.remove('hidden');
    
    // Get snap token from backend
    fetch('{{ route("midtrans.snap-token", $order->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            payment_method: selectedPaymentMethod
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(errorData => {
                throw new Error(errorData.error || `HTTP ${response.status}: ${response.statusText}`);
            }).catch(() => {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.error) {
            throw new Error(data.error);
        }
        
        // Reset button state
        resetPayButton();
        
        // Open Midtrans Snap
        snap.pay(data.snap_token, {
            onSuccess: function(result) {
                console.log('Payment success:', result);
                updatePaymentStatus('success', result);
            },
            onPending: function(result) {
                console.log('Payment pending:', result);
                updatePaymentStatus('pending', result);
            },
            onError: function(result) {
                console.log('Payment error:', result);
                updatePaymentStatus('failed', result);
            },
            onClose: function() {
                console.log('Payment popup closed');
                // User closed the popup without completing payment
            }
        });
    })
    .catch(error => {
        console.error('Error:', error);
        resetPayButton();
        showAlert('Terjadi kesalahan: ' + error.message, 'error');
    });
}

// Function to update payment status via AJAX
function updatePaymentStatus(status, paymentResult) {
    // Show loading state
    showAlert('Memperbarui status pembayaran...', 'info');
    
    // Prepare data to send
    const data = {
        status: status,
        payment_result: paymentResult,
        _token: '{{ csrf_token() }}'
    };
    
    // Send AJAX request
    fetch('{{ route("orders.payment-status", $order->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showAlert(data.message, status === 'success' ? 'success' : status === 'pending' ? 'info' : 'error');
            
            // Redirect after a short delay to show the message
            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 2000);
        } else {
            // Show error message
            showAlert(data.message || 'Terjadi kesalahan saat memperbarui status pembayaran', 'error');
            
            // Reset payment button state
            resetPayButton();
        }
    })
    .catch(error => {
        console.error('Error updating payment status:', error);
        showAlert('Terjadi kesalahan saat memperbarui status pembayaran', 'error');
        
        // Reset payment button state
        resetPayButton();
    });
}

function resetPayButton() {
    const payButton = document.getElementById('payButton');
    const payButtonText = document.getElementById('payButtonText');
    const payButtonLoader = document.getElementById('payButtonLoader');
    
    payButton.disabled = false;
    payButtonText.classList.remove('hidden');
    payButtonLoader.classList.add('hidden');
}

function showAlert(message, type = 'info') {
    const alertColors = {
        'success': 'bg-green-50 border-green-200 text-green-800',
        'error': 'bg-red-50 border-red-200 text-red-800',
        'warning': 'bg-yellow-50 border-yellow-200 text-yellow-800',
        'info': 'bg-blue-50 border-blue-200 text-blue-800'
    };
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `fixed top-4 right-4 z-50 p-4 rounded-lg border ${alertColors[type]} max-w-sm`;
    alertDiv.innerHTML = `
        <div class="flex items-start space-x-2">
            <i data-lucide="${type === 'error' ? 'x-circle' : type === 'success' ? 'check-circle' : 'info'}" class="w-5 h-5 mt-0.5"></i>
            <p class="text-sm">${message}</p>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Initialize Lucide icons for the new element
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // Remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Initialize payment method selection
document.addEventListener('DOMContentLoaded', function() {
    // Add payment-method class to all payment options
    document.querySelectorAll('[onclick^="selectPayment"]').forEach(el => {
        el.classList.add('payment-method');
    });
    
    // Disable pay button initially
    const payButton = document.getElementById('payButton');
    payButton.disabled = true;
    payButton.classList.add('bg-gray-400', 'cursor-not-allowed');
    payButton.classList.remove('bg-primary-600', 'hover:bg-primary-700');
});



// Handle repayment with existing snap token
function handleRepayment() {
    // Show loading state
    const repaymentButton = document.getElementById('repaymentButton');
    repaymentButton.disabled = true;
    repaymentButton.innerHTML = '<i data-lucide="loader" class="animate-spin h-5 w-5 mr-2"></i> Memproses...';
    
    // Get the snap token from the data attribute
    const snapToken = repaymentButton.getAttribute('data-snap-token');
    
    if (!snapToken) {
        showAlert('Token pembayaran tidak ditemukan.', 'error');
        resetRepaymentButton();
        return;
    }
    
    // Reset button state
    function resetRepaymentButton() {
        repaymentButton.disabled = false;
        repaymentButton.innerHTML = 'Bayar Sekarang';
        repaymentButton.classList.remove('bg-gray-400', 'cursor-not-allowed');
        repaymentButton.classList.add('bg-primary-600', 'hover:bg-primary-700');
    }
    
    try {
        snap.pay(snapToken, {
            onSuccess: function(result) {
                window.location.href = window.location.href + '?payment=success';
            },
            onPending: function(result) {
                window.location.href = window.location.href + '?payment=pending';
            },
            onError: function(result) {
                // If error due to invalid token, try to get new one
                if (result.error_messages && 
                    result.error_messages.some(msg => msg.includes('not found') || msg.includes('expired'))) {
                    
                    console.log('Token invalid, creating new one...');
                    createNewPaymentToken(orderId, resetRepaymentButton);
                } else {
                    showAlert('Pembayaran gagal: ' + (result.status_message || 'Silakan coba lagi'), 'error');
                    resetRepaymentButton();
                }
            },
            onClose: function() {
                resetRepaymentButton();
            }
        });
    } catch (error) {
        console.error('Snap.pay error:', error);
        showAlert('Terjadi kesalahan pada sistem pembayaran.', 'error');
        resetRepaymentButton();
    }
}

</script>

@push('scripts')

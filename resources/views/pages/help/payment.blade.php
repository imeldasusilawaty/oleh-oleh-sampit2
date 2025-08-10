@extends('layouts.app')

@section('title', 'Bantuan Pembayaran - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Bantuan Pembayaran</h1>
                <p class="text-xl text-primary-100">Panduan lengkap metode pembayaran yang tersedia</p>
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Metode Pembayaran</h2>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Midtrans -->
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="text-xl font-semibold mb-4">Midtrans Payment Gateway</h3>
                        <ul class="space-y-2 text-gray-600">
                            <li>• Transfer Bank (BCA, Mandiri, BNI, BRI)</li>
                            <li>• Kartu Kredit/Debit</li>
                            <li>• E-wallet (GoPay, OVO, DANA)</li>
                            <li>• Virtual Account</li>
                            <li>• Indomaret/Alfamart</li>
                        </ul>
                    </div>

                    <!-- Bank Transfer -->
                    <div class="border border-gray-200 rounded-lg p-6">
                        <h3 class="text-xl font-semibold mb-4">Transfer Bank Manual</h3>
                        <p class="text-gray-600 mb-3">Transfer ke rekening:</p>
                        
                        @forelse($bankAccounts as $account)
                            <div class="bg-gray-50 p-4 rounded mb-3 last:mb-0">
                                <p class="font-medium">Bank {{ $account->bank_name }}</p>
                                <p class="font-mono">No. Rek: {{ $account->account_number }}</p>
                                <p>A.n: {{ $account->account_holder }}</p>
                                @if($account->branch)
                                    <p class="text-sm text-gray-500">Cabang: {{ $account->branch }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="bg-gray-50 p-4 rounded text-center">
                                <p class="text-gray-500">Belum ada akun bank yang tersedia</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Payment Process -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Cara Pembayaran</h2>
                
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-primary-600">1</span>
                        </div>
                        <h3 class="font-semibold mb-2">Pilih Produk</h3>
                        <p class="text-gray-600 text-sm">Tambahkan produk ke keranjang dan checkout</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-secondary-600">2</span>
                        </div>
                        <h3 class="font-semibold mb-2">Pilih Pembayaran</h3>
                        <p class="text-gray-600 text-sm">Pilih metode pembayaran yang diinginkan</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-accent-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-accent-600">3</span>
                        </div>
                        <h3 class="font-semibold mb-2">Bayar</h3>
                        <p class="text-gray-600 text-sm">Lakukan pembayaran sesuai instruksi</p>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-lg p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Butuh Bantuan Pembayaran?</h3>
                <p class="text-lg mb-6">Tim kami siap membantu proses pembayaran Anda</p>
                <a href="{{ route('contact') }}" 
                   class="inline-flex items-center px-6 py-3 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100">
                    <i data-lucide="mail" class="w-5 h-5 mr-2"></i>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

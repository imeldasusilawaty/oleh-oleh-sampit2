@extends('layouts.app')

@section('title', 'FAQ - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Frequently Asked Questions</h1>
                <p class="text-xl text-primary-100">Jawaban untuk pertanyaan yang sering ditanyakan</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="space-y-6">
                    <!-- FAQ Item 1 -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Bagaimana cara memesan produk?</h3>
                        <p class="text-gray-600">Pilih produk yang diinginkan, tambahkan ke keranjang, isi data pengiriman, pilih metode pembayaran, dan lakukan checkout.</p>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Berapa lama proses pengiriman?</h3>
                        <p class="text-gray-600">Proses pengiriman memakan waktu 1-5 hari kerja tergantung lokasi dan ekspedisi yang dipilih.</p>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Apakah ada garansi untuk produk?</h3>
                        <p class="text-gray-600">Kami memberikan garansi kualitas produk. Jika ada masalah, hubungi customer service dalam 24 jam setelah barang diterima.</p>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Bagaimana cara melacak pesanan?</h3>
                        <p class="text-gray-600">Login ke akun Anda, masuk ke halaman "Pesanan Saya", dan klik "Lacak Pesanan" untuk melihat status pengiriman.</p>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Apakah bisa COD (Cash on Delivery)?</h3>
                        <p class="text-gray-600">Saat ini kami belum melayani COD. Pembayaran dapat dilakukan melalui transfer bank atau payment gateway Midtrans.</p>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="mt-12 bg-gradient-to-r from-primary-600 to-secondary-600 rounded-lg p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Tidak Menemukan Jawaban?</h3>
                <p class="text-lg mb-6">Hubungi customer service kami untuk bantuan lebih lanjut</p>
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

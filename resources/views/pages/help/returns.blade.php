@extends('layouts.app')

@section('title', 'Bantuan Pengembalian - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Bantuan Pengembalian</h1>
                <p class="text-xl text-primary-100">Kebijakan dan prosedur pengembalian barang</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Return Policy -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Kebijakan Pengembalian</h2>
                
                <div class="space-y-6">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-3">Syarat Pengembalian</h3>
                        <ul class="space-y-2 text-green-800">
                            <li>• Barang dalam kondisi asli dan belum dibuka</li>
                            <li>• Maksimal 7 hari setelah barang diterima</li>
                            <li>• Menyertakan bukti pembelian</li>
                            <li>• Kemasan masih utuh dan lengkap</li>
                        </ul>
                    </div>

                    <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-red-900 mb-3">Barang yang Tidak Dapat Dikembalikan</h3>
                        <ul class="space-y-2 text-red-800">
                            <li>• Produk makanan yang sudah dibuka</li>
                            <li>• Barang dengan tanggal kadaluarsa pendek</li>
                            <li>• Produk custom atau pesanan khusus</li>
                            <li>• Barang yang rusak karena kelalaian pembeli</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Return Process -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Proses Pengembalian</h2>
                
                <div class="grid md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-primary-600">1</span>
                        </div>
                        <h3 class="font-semibold mb-2">Hubungi CS</h3>
                        <p class="text-gray-600 text-sm">Laporkan masalah melalui customer service</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-secondary-600">2</span>
                        </div>
                        <h3 class="font-semibold mb-2">Verifikasi</h3>
                        <p class="text-gray-600 text-sm">Tim kami akan memverifikasi keluhan Anda</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-accent-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-accent-600">3</span>
                        </div>
                        <h3 class="font-semibold mb-2">Kirim Barang</h3>
                        <p class="text-gray-600 text-sm">Kirim barang ke alamat yang diberikan</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-brown-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-brown-600">4</span>
                        </div>
                        <h3 class="font-semibold mb-2">Refund</h3>
                        <p class="text-gray-600 text-sm">Dana dikembalikan dalam 3-7 hari kerja</p>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-lg p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Ingin Mengembalikan Barang?</h3>
                <p class="text-lg mb-6">Hubungi customer service kami untuk bantuan pengembalian</p>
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

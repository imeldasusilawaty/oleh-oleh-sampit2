@extends('layouts.app')

@section('title', 'Bantuan Pengiriman - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))
@section('meta_description', 'Pelajari informasi lengkap tentang pengiriman, ongkos kirim, estimasi waktu, dan kebijakan pengiriman di ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Bantuan Pengiriman</h1>
                <p class="text-xl md:text-2xl text-primary-100 leading-relaxed">
                    Informasi lengkap tentang pengiriman pesanan Anda
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Shipping Methods -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="truck" class="w-6 h-6 text-primary-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Metode Pengiriman</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i data-lucide="zap" class="w-5 h-5 text-blue-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">JNE Express</h3>
                        </div>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center">
                                <i data-lucide="clock" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Estimasi: 1-3 hari kerja
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="map-pin" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Seluruh Indonesia
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="shield-check" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Asuransi tersedia
                            </li>
                        </ul>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <i data-lucide="package" class="w-5 h-5 text-green-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">JNE Regular</h3>
                        </div>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center">
                                <i data-lucide="clock" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Estimasi: 2-5 hari kerja
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="map-pin" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Seluruh Indonesia
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="dollar-sign" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Ongkir ekonomis
                            </li>
                        </ul>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <i data-lucide="rocket" class="w-5 h-5 text-red-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">J&T Express</h3>
                        </div>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center">
                                <i data-lucide="clock" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Estimasi: 1-3 hari kerja
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="map-pin" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Kota besar Indonesia
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="smartphone" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Tracking real-time
                            </li>
                        </ul>
                    </div>

                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <i data-lucide="send" class="w-5 h-5 text-purple-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">SiCepat</h3>
                        </div>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center">
                                <i data-lucide="clock" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Estimasi: 1-4 hari kerja
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="map-pin" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Jawa, Sumatera, Bali
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="star" class="w-4 h-4 mr-2 text-gray-400"></i>
                                Layanan prima
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Shipping Costs -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="calculator" class="w-6 h-6 text-secondary-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Ongkos Kirim</h2>
                </div>

                <div class="space-y-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-blue-900 mb-3">
                            <i data-lucide="info" class="w-5 h-5 inline mr-2"></i>
                            Perhitungan Ongkir Otomatis
                        </h3>
                        <p class="text-blue-800 mb-4">
                            Ongkos kirim dihitung secara otomatis berdasarkan:
                        </p>
                        <ul class="space-y-2 text-blue-700">
                            <li class="flex items-center">
                                <i data-lucide="weight" class="w-4 h-4 mr-2"></i>
                                Berat total pesanan
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="map-pin" class="w-4 h-4 mr-2"></i>
                                Alamat tujuan pengiriman
                            </li>
                            <li class="flex items-center">
                                <i data-lucide="truck" class="w-4 h-4 mr-2"></i>
                                Metode pengiriman yang dipilih
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- Processing Time -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-accent-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="clock" class="w-6 h-6 text-accent-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Waktu Proses</h2>
                </div>

                <div class="space-y-6">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="text-center p-6 border border-gray-200 rounded-lg">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="shopping-cart" class="w-8 h-8 text-green-600"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2">Pemesanan</h3>
                            <p class="text-sm text-gray-600">
                                Pesanan diterima dan diverifikasi dalam 1-2 jam
                            </p>
                        </div>

                        <div class="text-center p-6 border border-gray-200 rounded-lg">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="package" class="w-8 h-8 text-blue-600"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2">Pengemasan</h3>
                            <p class="text-sm text-gray-600">
                                Produk dikemas dengan hati-hati dalam 1-2 hari kerja
                            </p>
                        </div>

                        <div class="text-center p-6 border border-gray-200 rounded-lg">
                            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="truck" class="w-8 h-8 text-purple-600"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2">Pengiriman</h3>
                            <p class="text-sm text-gray-600">
                                Paket dikirim dan nomor resi diberikan
                            </p>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-3">
                            <i data-lucide="alert-triangle" class="w-5 h-5 inline mr-2"></i>
                            Catatan Penting
                        </h3>
                        <ul class="space-y-2 text-yellow-800">
                            <li class="flex items-start">
                                <i data-lucide="calendar" class="w-4 h-4 mr-2 mt-0.5"></i>
                                Pesanan yang masuk setelah jam 15:00 WIB akan diproses hari kerja berikutnya
                            </li>
                            <li class="flex items-start">
                                <i data-lucide="calendar-x" class="w-4 h-4 mr-2 mt-0.5"></i>
                                Tidak ada pengiriman pada hari Minggu dan tanggal merah
                            </li>
                            <li class="flex items-start">
                                <i data-lucide="thermometer" class="w-4 h-4 mr-2 mt-0.5"></i>
                                Produk makanan memerlukan pengemasan khusus untuk menjaga kesegaran
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tracking -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-brown-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="search" class="w-6 h-6 text-brown-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Lacak Pesanan</h2>
                </div>

                <div class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Cara Melacak Pesanan</h3>
                            <ol class="space-y-3">
                                <li class="flex items-start">
                                    <span class="flex items-center justify-center w-6 h-6 bg-primary-600 text-white text-sm font-bold rounded-full mr-3 mt-0.5">1</span>
                                    <span class="text-gray-700">Login ke akun Anda</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="flex items-center justify-center w-6 h-6 bg-primary-600 text-white text-sm font-bold rounded-full mr-3 mt-0.5">2</span>
                                    <span class="text-gray-700">Masuk ke halaman "Pesanan Saya"</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="flex items-center justify-center w-6 h-6 bg-primary-600 text-white text-sm font-bold rounded-full mr-3 mt-0.5">3</span>
                                    <span class="text-gray-700">Klik "Lacak Pesanan" pada pesanan yang ingin dilacak</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="flex items-center justify-center w-6 h-6 bg-primary-600 text-white text-sm font-bold rounded-full mr-3 mt-0.5">4</span>
                                    <span class="text-gray-700">Lihat status pengiriman real-time</span>
                                </li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Status Pengiriman</h3>
                            <div class="space-y-3">
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700"><strong>Diproses:</strong> Pesanan sedang disiapkan</span>
                                </div>
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700"><strong>Dikirim:</strong> Paket dalam perjalanan</span>
                                </div>
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700"><strong>Terkirim:</strong> Paket sudah sampai</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h4 class="font-semibold text-blue-900 mb-3">
                            <i data-lucide="smartphone" class="w-5 h-5 inline mr-2"></i>
                            Notifikasi Otomatis
                        </h4>
                        <p class="text-blue-800">
                            Kami akan mengirimkan notifikasi via email dan SMS untuk setiap update status pengiriman pesanan Anda.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Shipping Policy -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="file-text" class="w-6 h-6 text-primary-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Kebijakan Pengiriman</h2>
                </div>

                <div class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ketentuan Umum</h3>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 mr-2 mt-1 text-green-600"></i>
                                    Pengiriman hanya ke alamat di Indonesia
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 mr-2 mt-1 text-green-600"></i>
                                    Alamat pengiriman harus lengkap dan jelas
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 mr-2 mt-1 text-green-600"></i>
                                    Penerima harus dapat dihubungi saat pengiriman
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="check" class="w-4 h-4 mr-2 mt-1 text-green-600"></i>
                                    Barang akan dikemas dengan aman dan rapi
                                </li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tanggung Jawab</h3>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-start">
                                    <i data-lucide="shield" class="w-4 h-4 mr-2 mt-1 text-blue-600"></i>
                                    Kami bertanggung jawab hingga barang diterima kurir
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="shield" class="w-4 h-4 mr-2 mt-1 text-blue-600"></i>
                                    Kerusakan saat pengiriman ditanggung ekspedisi
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="shield" class="w-4 h-4 mr-2 mt-1 text-blue-600"></i>
                                    Asuransi tersedia untuk barang bernilai tinggi
                                </li>
                                <li class="flex items-start">
                                    <i data-lucide="shield" class="w-4 h-4 mr-2 mt-1 text-blue-600"></i>
                                    Komplain maksimal 3x24 jam setelah diterima
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-lg p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Masih Ada Pertanyaan?</h3>
                <p class="text-lg mb-6 text-primary-100">
                    Tim customer service kami siap membantu Anda dengan pertanyaan seputar pengiriman
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i data-lucide="mail" class="w-5 h-5 mr-2"></i>
                        Hubungi Kami
                    </a>
                    <a href="{{ route('help.faq') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-primary-600 transition-colors duration-200">
                        <i data-lucide="help-circle" class="w-5 h-5 mr-2"></i>
                        Lihat FAQ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

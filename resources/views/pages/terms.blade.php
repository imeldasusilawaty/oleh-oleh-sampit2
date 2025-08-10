@extends('layouts.app')

@section('title', 'Syarat dan Ketentuan - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Syarat dan Ketentuan</h1>
                <p class="text-xl text-primary-100">Ketentuan penggunaan layanan kami</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="prose max-w-none">
                    <h2>Penerimaan Syarat</h2>
                    <p>Dengan menggunakan website ini, Anda menyetujui untuk terikat oleh syarat dan ketentuan yang berlaku.</p>

                    <h2>Penggunaan Website</h2>
                    <ul>
                        <li>Website ini hanya untuk penggunaan yang sah dan sesuai hukum</li>
                        <li>Dilarang menggunakan website untuk tujuan yang merugikan</li>
                        <li>Informasi yang diberikan harus akurat dan benar</li>
                    </ul>

                    <h2>Pemesanan dan Pembayaran</h2>
                    <ul>
                        <li>Semua pesanan tunduk pada ketersediaan produk</li>
                        <li>Harga dapat berubah sewaktu-waktu tanpa pemberitahuan</li>
                        <li>Pembayaran harus dilakukan sesuai metode yang tersedia</li>
                        <li>Pesanan yang tidak dibayar akan dibatalkan otomatis</li>
                    </ul>

                    <h2>Pengiriman</h2>
                    <ul>
                        <li>Estimasi waktu pengiriman tidak mengikat</li>
                        <li>Risiko kerusakan selama pengiriman ditanggung ekspedisi</li>
                        <li>Alamat pengiriman harus lengkap dan benar</li>
                    </ul>

                    <h2>Pengembalian dan Penukaran</h2>
                    <ul>
                        <li>Pengembalian hanya untuk produk yang memenuhi syarat</li>
                        <li>Biaya pengiriman pengembalian ditanggung pembeli</li>
                        <li>Proses pengembalian maksimal 7 hari setelah barang diterima</li>
                    </ul>

                    <h2>Batasan Tanggung Jawab</h2>
                    <p>Kami tidak bertanggung jawab atas kerugian tidak langsung yang timbul dari penggunaan website atau produk kami.</p>

                    <h2>Perubahan Syarat</h2>
                    <p>Kami berhak mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan berlaku setelah dipublikasikan di website.</p>

                    <h2>Hukum yang Berlaku</h2>
                    <p>Syarat dan ketentuan ini tunduk pada hukum Republik Indonesia.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

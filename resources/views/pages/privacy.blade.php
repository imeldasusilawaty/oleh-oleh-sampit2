@extends('layouts.app')

@section('title', 'Kebijakan Privasi - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Kebijakan Privasi</h1>
                <p class="text-xl text-primary-100">Komitmen kami dalam melindungi data pribadi Anda</p>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="prose max-w-none">
                    <h2>Informasi yang Kami Kumpulkan</h2>
                    <p>Kami mengumpulkan informasi yang Anda berikan secara langsung kepada kami, seperti nama, email, alamat, dan nomor telepon saat Anda mendaftar atau melakukan pemesanan.</p>

                    <h2>Bagaimana Kami Menggunakan Informasi</h2>
                    <ul>
                        <li>Memproses dan mengirimkan pesanan Anda</li>
                        <li>Memberikan layanan pelanggan</li>
                        <li>Mengirimkan informasi produk dan promosi</li>
                        <li>Meningkatkan layanan kami</li>
                    </ul>

                    <h2>Perlindungan Data</h2>
                    <p>Kami menggunakan langkah-langkah keamanan yang sesuai untuk melindungi informasi pribadi Anda dari akses, penggunaan, atau pengungkapan yang tidak sah.</p>

                    <h2>Berbagi Informasi</h2>
                    <p>Kami tidak akan menjual, menyewakan, atau membagikan informasi pribadi Anda kepada pihak ketiga tanpa persetujuan Anda, kecuali diperlukan untuk memproses pesanan atau diwajibkan oleh hukum.</p>

                    <h2>Hak Anda</h2>
                    <p>Anda memiliki hak untuk mengakses, memperbarui, atau menghapus informasi pribadi Anda. Hubungi kami jika Anda ingin menggunakan hak-hak tersebut.</p>

                    <h2>Kontak</h2>
                    <p>Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami melalui halaman kontak.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

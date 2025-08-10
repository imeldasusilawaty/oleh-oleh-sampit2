@extends('layouts.app')

@section('title', 'Tentang Kami - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))
@section('meta_description', 'Pelajari lebih lanjut tentang ' . ($settings->website_name ?? 'Oleh-Oleh Sampit') . ', toko online terpercaya untuk oleh-oleh khas Sampit dan Kalimantan Tengah.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Tentang Kami</h1>
                <p class="text-xl md:text-2xl text-primary-100 leading-relaxed">
                    Menyajikan cita rasa autentik Sampit dan Kalimantan Tengah untuk seluruh Indonesia
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Our Story -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="heart" class="w-6 h-6 text-primary-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Cerita Kami</h2>
                </div>
                <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                    <p class="mb-6">
                        {{ $settings->website_name ?? 'Oleh-Oleh Sampit' }} lahir dari kecintaan mendalam terhadap kekayaan kuliner Sampit dan Kalimantan Tengah. 
                        Kami memulai perjalanan ini dengan misi sederhana namun mulia: membawa cita rasa autentik daerah kami ke seluruh pelosok Indonesia.
                    </p>
                    <p class="mb-6">
                        Berawal dari usaha keluarga kecil, kami memahami betul pentingnya menjaga kualitas dan keaslian setiap produk yang kami tawarkan. 
                        Setiap oleh-oleh yang tersedia di toko kami dipilih langsung dari produsen lokal terpercaya yang telah berpengalaman puluhan tahun 
                        dalam mengolah makanan tradisional Kalimantan Tengah.
                    </p>
                    <p>
                        Kini, dengan dukungan teknologi modern dan tim yang berdedikasi, kami bangga dapat melayani ribuan pelanggan di seluruh Indonesia, 
                        menghadirkan kelezatan Sampit langsung ke rumah Anda.
                    </p>
                </div>
            </div>

            <!-- Our Mission & Vision -->
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <!-- Mission -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center mr-4">
                            <i data-lucide="target" class="w-6 h-6 text-secondary-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Misi Kami</h3>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Melestarikan dan memperkenalkan kekayaan kuliner Sampit dan Kalimantan Tengah kepada masyarakat Indonesia, 
                        sambil mendukung ekonomi lokal dan memberdayakan UMKM di daerah kami.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-accent-100 rounded-lg flex items-center justify-center mr-4">
                            <i data-lucide="eye" class="w-6 h-6 text-accent-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Visi Kami</h3>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Menjadi platform e-commerce terdepan untuk oleh-oleh khas Kalimantan Tengah, 
                        yang dikenal karena kualitas produk, pelayanan prima, dan komitmen terhadap pelestarian budaya kuliner lokal.
                    </p>
                </div>
            </div>

            <!-- Our Values -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-brown-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="star" class="w-6 h-6 text-brown-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Nilai-Nilai Kami</h2>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="shield-check" class="w-8 h-8 text-primary-600"></i>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Kualitas Terjamin</h4>
                        <p class="text-gray-600">
                            Setiap produk melalui seleksi ketat untuk memastikan kualitas dan kesegaran terbaik sampai ke tangan Anda.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="users" class="w-8 h-8 text-secondary-600"></i>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Pelayanan Prima</h4>
                        <p class="text-gray-600">
                            Tim customer service kami siap membantu Anda 24/7 untuk pengalaman berbelanja yang menyenangkan.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-accent-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="leaf" class="w-8 h-8 text-accent-600"></i>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-3">Ramah Lingkungan</h4>
                        <p class="text-gray-600">
                            Kami berkomitmen menggunakan kemasan ramah lingkungan dan mendukung praktik bisnis berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                        <i data-lucide="users" class="w-6 h-6 text-primary-600"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Tim Kami</h2>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-white">AS</span>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-2">Ahmad Suharto</h4>
                        <p class="text-primary-600 font-medium mb-3">Founder & CEO</p>
                        <p class="text-gray-600 text-sm">
                            Memiliki pengalaman 15 tahun di bidang kuliner dan passionate dalam melestarikan makanan tradisional Kalimantan.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-secondary-400 to-secondary-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-white">SR</span>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-2">Siti Rahmawati</h4>
                        <p class="text-secondary-600 font-medium mb-3">Head of Operations</p>
                        <p class="text-gray-600 text-sm">
                            Ahli dalam manajemen rantai pasok dan quality control, memastikan setiap produk sampai dalam kondisi prima.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-accent-400 to-accent-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-white">BP</span>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 mb-2">Budi Prasetyo</h4>
                        <p class="text-accent-600 font-medium mb-3">Customer Relations Manager</p>
                        <p class="text-gray-600 text-sm">
                            Berdedikasi memberikan pengalaman pelanggan terbaik dan membangun hubungan jangka panjang dengan setiap customer.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-lg p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Ingin Tahu Lebih Lanjut?</h3>
                <p class="text-lg mb-6 text-primary-100">
                    Kami senang mendengar dari Anda! Hubungi kami untuk pertanyaan, saran, atau kerjasama.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i data-lucide="mail" class="w-5 h-5 mr-2"></i>
                        Hubungi Kami
                    </a>
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-primary-600 transition-colors duration-200">
                        <i data-lucide="shopping-bag" class="w-5 h-5 mr-2"></i>
                        Mulai Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

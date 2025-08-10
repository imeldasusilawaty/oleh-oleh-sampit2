@extends('layouts.app')

@section('title', 'Hubungi Kami - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))
@section('meta_description', 'Hubungi tim customer service ' . ($settings->website_name ?? 'Oleh-Oleh Sampit') . ' untuk pertanyaan, saran, atau bantuan terkait pesanan Anda.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Hubungi Kami</h1>
                <p class="text-xl md:text-2xl text-primary-100 leading-relaxed">
                    Kami siap membantu Anda dengan pertanyaan, saran, atau bantuan apapun
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                            <i data-lucide="mail" class="w-6 h-6 text-primary-600"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900">Kirim Pesan</h2>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <div class="flex items-start space-x-2">
                                <i data-lucide="check-circle" class="w-5 h-5 text-green-600 mt-0.5"></i>
                                <p class="text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name"
                                       value="{{ old('name') }}"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('name') border-red-300 @enderror"
                                       placeholder="Masukkan nama lengkap Anda">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email"
                                       value="{{ old('email') }}"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('email') border-red-300 @enderror"
                                       placeholder="nama@email.com">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Subjek <span class="text-red-500">*</span>
                            </label>
                            <select name="subject" 
                                    id="subject"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('subject') border-red-300 @enderror">
                                <option value="">Pilih subjek pesan</option>
                                <option value="Pertanyaan Produk" {{ old('subject') == 'Pertanyaan Produk' ? 'selected' : '' }}>Pertanyaan Produk</option>
                                <option value="Status Pesanan" {{ old('subject') == 'Status Pesanan' ? 'selected' : '' }}>Status Pesanan</option>
                                <option value="Keluhan Produk" {{ old('subject') == 'Keluhan Produk' ? 'selected' : '' }}>Keluhan Produk</option>
                                <option value="Pengiriman" {{ old('subject') == 'Pengiriman' ? 'selected' : '' }}>Pengiriman</option>
                                <option value="Pembayaran" {{ old('subject') == 'Pembayaran' ? 'selected' : '' }}>Pembayaran</option>
                                <option value="Kerjasama Bisnis" {{ old('subject') == 'Kerjasama Bisnis' ? 'selected' : '' }}>Kerjasama Bisnis</option>
                                <option value="Saran & Masukan" {{ old('subject') == 'Saran & Masukan' ? 'selected' : '' }}>Saran & Masukan</option>
                                <option value="Lainnya" {{ old('subject') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('subject')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Pesan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="message" 
                                      id="message"
                                      rows="6"
                                      required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('message') border-red-300 @enderror"
                                      placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" 
                                class="w-full bg-primary-600 text-white py-3 px-6 rounded-lg hover:bg-primary-700 transition-colors duration-200 font-semibold flex items-center justify-center">
                            <i data-lucide="send" class="w-5 h-5 mr-2"></i>
                            Kirim Pesan
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Contact Details -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center mr-4">
                                <i data-lucide="map-pin" class="w-6 h-6 text-secondary-600"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Informasi Kontak</h3>
                        </div>

                        <div class="space-y-6">
                            @if($settings && $settings->address)
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="map-pin" class="w-5 h-5 text-primary-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Alamat</h4>
                                    <p class="text-gray-600">{{ $settings->address }}</p>
                                </div>
                            </div>
                            @endif

                            @if($settings && $settings->phone)
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-secondary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="phone" class="w-5 h-5 text-secondary-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Telepon</h4>
                                    <p class="text-gray-600">{{ $settings->phone }}</p>
                                    <a href="tel:{{ $settings->phone }}" class="text-primary-600 hover:text-primary-700 text-sm">
                                        Klik untuk menelepon
                                    </a>
                                </div>
                            </div>
                            @endif

                            @if($settings && $settings->email)
                            <div class="flex items-start space-x-4">
                                <div class="w-10 h-10 bg-accent-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="mail" class="w-5 h-5 text-accent-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Email</h4>
                                    <p class="text-gray-600">{{ $settings->email }}</p>
                                    <a href="mailto:{{ $settings->email }}" class="text-primary-600 hover:text-primary-700 text-sm">
                                        Kirim email
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Business Hours -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-brown-100 rounded-lg flex items-center justify-center mr-4">
                                <i data-lucide="clock" class="w-6 h-6 text-brown-600"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Jam Operasional</h3>
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-medium text-gray-900">Senin - Jumat</span>
                                <span class="text-gray-600">08:00 - 17:00 WIB</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-medium text-gray-900">Sabtu</span>
                                <span class="text-gray-600">08:00 - 15:00 WIB</span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="font-medium text-gray-900">Minggu</span>
                                <span class="text-red-600 font-medium">Tutup</span>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                                <strong>Catatan:</strong> Respon email dan chat customer service dalam 1-2 jam pada jam operasional.
                            </p>
                        </div>
                    </div>

                    <!-- Social Media -->
                    @if(($settings && $settings->facebook) || ($settings && $settings->instagram))
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                                <i data-lucide="share-2" class="w-6 h-6 text-primary-600"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Ikuti Kami</h3>
                        </div>

                        <div class="flex space-x-4">
                            @if($settings && $settings->facebook)
                            <a href="{{ $settings->facebook }}" 
                               target="_blank"
                               class="flex items-center justify-center w-12 h-12 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                <i data-lucide="facebook" class="w-6 h-6"></i>
                            </a>
                            @endif

                            @if($settings && $settings->instagram)
                            <a href="{{ $settings->instagram }}" 
                               target="_blank"
                               class="flex items-center justify-center w-12 h-12 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors duration-200">
                                <i data-lucide="instagram" class="w-6 h-6"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- FAQ Quick Links -->
            <div class="mt-16 bg-gradient-to-r from-primary-600 to-secondary-600 rounded-lg p-8 text-center text-white">
                <h3 class="text-2xl font-bold mb-4">Butuh Bantuan Cepat?</h3>
                <p class="text-lg mb-6 text-primary-100">
                    Cek halaman bantuan kami untuk jawaban instan atas pertanyaan umum
                </p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('help.faq') }}" 
                       class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 transition-all duration-200">
                        <i data-lucide="help-circle" class="w-8 h-8 mx-auto mb-2"></i>
                        <span class="text-sm font-medium">FAQ</span>
                    </a>
                    <a href="{{ route('help.shipping') }}" 
                       class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 transition-all duration-200">
                        <i data-lucide="truck" class="w-8 h-8 mx-auto mb-2"></i>
                        <span class="text-sm font-medium">Pengiriman</span>
                    </a>
                    <a href="{{ route('help.payment') }}" 
                       class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 transition-all duration-200">
                        <i data-lucide="credit-card" class="w-8 h-8 mx-auto mb-2"></i>
                        <span class="text-sm font-medium">Pembayaran</span>
                    </a>
                    <a href="{{ route('help.returns') }}" 
                       class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 transition-all duration-200">
                        <i data-lucide="rotate-ccw" class="w-8 h-8 mx-auto mb-2"></i>
                        <span class="text-sm font-medium">Pengembalian</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<footer class="bg-gray-900 text-white">
    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Brand Section -->
            <div class="lg:col-span-1">
                <div class="flex items-center space-x-3 mb-2">
                    <div class="w-10 h-10 bg-gradient-primary rounded-lg flex items-center justify-center">
                        <i data-lucide="shopping-bag" class="w-6 h-6 text-white"></i>
                    </div>
                    <div class="mb-6">
                        <div class="flex items-center mb-4">
                            @if(isset($settings) && $settings->logo)
                                <img src="{{ asset('storage/' . $settings->logo) }}" alt="{{ $settings->website_name ?? 'Oleh-Oleh Sampit' }}" class="h-8 w-auto mr-3">
                            @else
                                <img src="{{ asset('images/logo.png') }}" alt="Oleh-Oleh Sampit" class="h-8 w-auto mr-3">
                            @endif
                            <span class="text-xl font-bold text-white">{{ $settings->website_name ?? 'Oleh-Oleh Sampit' }}</span>
                        </div>
                        <p class="text-gray-300 mb-4 leading-relaxed">
                            {{ $settings->description ?? 'Toko online terpercaya untuk oleh-oleh khas Sampit dan Kalimantan Tengah. Kami menyediakan berbagai produk berkualitas dengan harga terjangkau.' }}
                        </p>
                        <div class="flex space-x-4">
                            @if(isset($settings) && $settings->facebook_url)
                                <a href="{{ $settings->facebook_url }}" target="_blank" class="text-gray-300 hover:text-white transition-colors duration-200">
                                    <i data-lucide="facebook" class="w-5 h-5"></i>
                                </a>
                            @endif
                            @if(isset($settings) && $settings->instagram_url)
                                <a href="{{ $settings->instagram_url }}" target="_blank" class="text-gray-300 hover:text-white transition-colors duration-200">
                                    <i data-lucide="instagram" class="w-5 h-5"></i>
                                </a>
                            @endif
                            @if(isset($settings) && $settings->twitter_url)
                                <a href="{{ $settings->twitter_url }}" target="_blank" class="text-gray-300 hover:text-white transition-colors duration-200">
                                    <i data-lucide="twitter" class="w-5 h-5"></i>
                                </a>
                            @endif
                            @if(isset($settings) && $settings->youtube_url)
                                <a href="{{ $settings->youtube_url }}" target="_blank" class="text-gray-300 hover:text-white transition-colors duration-200">
                                    <i data-lucide="youtube" class="w-5 h-5"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Tautan Cepat</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Semua Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Kategori
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Hubungi Kami
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Layanan Pelanggan</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('help.shipping') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Info Pengiriman
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('help.payment') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Cara Pembayaran
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('help.returns') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Kebijakan Pengembalian
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('help.faq') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            FAQ
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('privacy') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Kebijakan Privasi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('terms') }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                            Syarat & Ketentuan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <div class="mb-2">
                    <h3 class="text-lg font-semibold text-white mb-4">Hubungi Kami</h3>
                    <div class="space-y-3">
                        @if(isset($settings) && $settings->address)
                            <div class="flex items-start space-x-3">
                                <i data-lucide="map-pin" class="w-5 h-5 text-primary-400 mt-0.5 flex-shrink-0"></i>
                                <div>
                                    <p class="text-gray-300 text-sm leading-relaxed">
                                        {{ $settings->address }}
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if(isset($settings) && $settings->phone)
                            <div class="flex items-center space-x-3">
                                <i data-lucide="phone" class="w-5 h-5 text-primary-400 flex-shrink-0"></i>
                                <a href="tel:{{ $settings->phone }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                                    {{ $settings->phone }}
                                </a>
                            </div>
                        @endif
                        @if(isset($settings) && $settings->email)
                            <div class="flex items-center space-x-3">
                                <i data-lucide="mail" class="w-5 h-5 text-primary-400 flex-shrink-0"></i>
                                <a href="mailto:{{ $settings->email }}" class="text-gray-300 hover:text-white transition-colors duration-200 text-sm">
                                    {{ $settings->email }}
                                </a>
                            </div>
                        @endif
                        <div class="flex items-center space-x-3">
                            <i data-lucide="clock" class="w-5 h-5 text-primary-400 flex-shrink-0"></i>
                            <p class="text-gray-300 text-sm">
                                Senin - Sabtu: 08:00 - 17:00 WIB
                            </p>
                        </div>
                        @if(isset($settings) && $settings->maps)
                            <div class="mt-4 mb-4">
                                <div class="w-full h-48 rounded-lg overflow-hidden">
                                    <iframe src="{{ $settings->maps }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
   

    <!-- Bottom Footer -->
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="md:flex md:items-center md:justify-between">
                <div class="text-center md:text-left">
                    <p class="text-gray-400 text-sm">
                        &copy; {{ date('Y') }} {{ $settings->website_name ?? 'Oleh-Oleh Sampit' }}. Semua hak dilindungi.
                    </p>
                </div>
                <div class="mt-2 md:mt-0 text-center md:text-right">
                    <p class="text-gray-400 text-sm">
                        Dibuat dengan <i data-lucide="heart" class="w-4 h-4 inline text-red-500"></i> untuk Kalimantan Tengah
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

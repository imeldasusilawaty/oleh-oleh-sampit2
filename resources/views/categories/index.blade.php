@extends('layouts.app')

@section('title', 'Semua Kategori - ' . ($settings->website_name ?? 'Oleh-Oleh Sampit'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-display font-bold text-gray-900 mb-4">
                    Semua Kategori
                </h1>
                <p class="text-xl text-gray-600">
                    Jelajahi berbagai kategori produk oleh-oleh khas Sampit
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($categories->count() > 0)
            <!-- Categories Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="group">
                        <div class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            @if($category->image)
                                <div class="w-20 h-20 rounded-xl overflow-hidden mx-auto mb-4">
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                         alt="{{ $category->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                            @else
                                <div class="w-20 h-20 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:bg-primary-200 transition-colors duration-300">
                                    <i data-lucide="package" class="w-10 h-10 text-primary-600"></i>
                                </div>
                            @endif
                            
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors duration-300">
                                {{ $category->name }}
                            </h3>
                            
                            @if($category->description)
                                <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                    {{ $category->description }}
                                </p>
                            @endif
                            
                            <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                                <i data-lucide="package" class="w-4 h-4"></i>
                                <span>{{ $category->product_count }} produk</span>
                            </div>
                            
                            <div class="mt-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="bg-primary-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Lihat Produk
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($categories->hasPages())
                <div class="flex justify-center">
                    {{ $categories->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="grid-3x3" class="w-12 h-12 text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Kategori</h3>
                <p class="text-gray-600 mb-4">Kategori produk akan segera tersedia</p>
                <a href="{{ route('home') }}" class="bg-primary-600 text-white px-6 py-2 rounded-md hover:bg-primary-700 transition-colors duration-200">
                    Kembali ke Beranda
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

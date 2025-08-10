@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page-title', 'Produk')
@section('page-description', 'Kelola produk toko')

@section('page-actions')
<a href="{{ route('admin.products.create') }}" class="btn bg-primary-600 hover:bg-primary-700 text-white">
    <i data-lucide="plus" class="h-4 w-4 mr-2"></i>
    Tambah Produk
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-6">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" 
                       name="search" 
                       id="search"
                       value="{{ request('search') }}"
                       placeholder="Nama produk atau SKU..."
                       class="input">
            </div>
            
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category" id="category" class="input">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" id="status" class="input">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            
            <div>
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                <select name="stock" id="stock" class="input">
                    <option value="">Semua Stok</option>
                    <option value="in_stock" {{ request('stock') === 'in_stock' ? 'selected' : '' }}>Tersedia</option>
                    <option value="low_stock" {{ request('stock') === 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="out_of_stock" {{ request('stock') === 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            
            <div class="flex items-end space-x-2">
                <button type="submit" class="btn bg-gray-600 hover:bg-gray-700 text-white">
                    <i data-lucide="search" class="h-4 w-4 mr-2"></i>
                    Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                    <i data-lucide="x" class="h-4 w-4 mr-2"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($products->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Produk
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kategori
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Harga
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stok
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if($product->primaryImage)
                                            <img class="h-10 w-10 rounded-md object-cover mr-3" 
                                                 src="{{ $product->primaryImageUrl }}" 
                                                 alt="{{ $product->name }}">
                                        @else
                                            <div class="h-10 w-10 bg-gray-200 rounded-md flex items-center justify-center mr-3">
                                                <i data-lucide="package" class="h-5 w-5 text-gray-400"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500">SKU: {{ $product->sku }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $product->category->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : 
                                           ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $product->stock }} unit
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <button type="button" 
                                                onclick="showProductModal({{ $product->id }})"
                                                class="inline-flex items-center justify-center p-1.5 rounded-md text-primary-600 hover:text-primary-900 hover:bg-primary-50 transition-colors">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </button>
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="inline-flex items-center justify-center p-1.5 rounded-md text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 transition-colors">
                                            <i data-lucide="edit" class="h-4 w-4"></i>
                                        </a>
                                        <button type="button" 
                                                onclick="deleteProduct({{ $product->id }})"
                                                class="inline-flex items-center justify-center p-1.5 rounded-md text-red-600 hover:text-red-900 hover:bg-red-50 transition-colors">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden">
                @foreach($products as $product)
                    <div class="border-b border-gray-200 p-4">
                        <div class="flex items-start space-x-3">
                            @if($product->primaryImage)
                                <img class="h-12 w-12 rounded-md object-cover" 
                                     src="{{ $product->primaryImageUrl }}" 
                                     alt="{{ $product->name }}">
                            @else
                                <div class="h-12 w-12 bg-gray-200 rounded-md flex items-center justify-center">
                                    <i data-lucide="package" class="h-6 w-6 text-gray-400"></i>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</h3>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">{{ $product->category->name ?? '-' }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <div class="text-xs text-gray-500">
                                        <span class="font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <span class="mx-1">•</span>
                                        <span>Stok: {{ $product->stock }}</span>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button type="button" 
                                                onclick="showProductModal({{ $product->id }})"
                                                class="text-primary-600 hover:text-primary-900">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </button>
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="text-indigo-600 hover:text-indigo-900">
                                            <i data-lucide="edit" class="h-4 w-4"></i>
                                        </a>
                                        <button type="button" 
                                                onclick="deleteProduct({{ $product->id }})"
                                                class="text-red-600 hover:text-red-900">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $products->links('vendor.pagination.custom') }}
            </div>
        @else
            <div class="text-center py-12">
                <i data-lucide="package" class="mx-auto h-12 w-12 text-gray-400"></i>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada produk</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan produk pertama untuk toko Anda.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.products.create') }}" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                        <i data-lucide="plus" class="h-4 w-4 mr-2"></i>
                        Tambah Produk
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Product Detail Modal -->
<div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full hidden z-50 p-4">
    <div class="relative min-h-screen flex items-center justify-center">
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl mx-auto transform transition-all">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900">Detail Produk</h3>
                <button type="button" onclick="closeProductModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-2 transition-colors">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            
            <!-- Modal Content -->
            <div id="productModalContent" class="p-6">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div id="imagePreviewModal" class="fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button type="button" onclick="closeImagePreview()" class="absolute top-4 right-4 text-white hover:text-gray-300 bg-black bg-opacity-50 rounded-full p-2 transition-colors z-10">
            <i data-lucide="x" class="h-6 w-6"></i>
        </button>
        <img id="previewImage" src="" alt="" class="max-w-full max-h-full rounded-lg shadow-2xl">
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Product data for modal
    const productData = {
        @foreach($products as $product)
        {{ $product->id }}: {
            id: {{ $product->id }},
            name: '{{ addslashes($product->name) }}',
            sku: '{{ $product->sku }}',
            description: '{{ addslashes($product->description ?? '') }}',
            price: {{ $product->price }},
            stock: {{ $product->stock }},
            weight: {{ $product->weight ?? 0 }},
            image: '{{ $product->primaryImageUrl }}',
            images: [
                @foreach($product->images as $image)
                {
                    url: '{{ $image->image_url }}',
                    alt: '{{ addslashes($image->alt_text ?? $product->name) }}',
                    is_primary: {{ $image->is_primary ? 'true' : 'false' }}
                },
                @endforeach
            ],
            category: '{{ $product->category->name ?? '' }}',
            is_active: {{ $product->is_active ? 'true' : 'false' }},
            created_at: '{{ $product->created_at->format('d/m/Y H:i') }}',
            updated_at: '{{ $product->updated_at->format('d/m/Y H:i') }}'
        },
        @endforeach
    };

    // Show product detail modal
    function showProductModal(productId) {
        const product = productData[productId];
        
        if (!product) {
            document.getElementById('productModalContent').innerHTML = `
                <div class="text-center py-8">
                    <i data-lucide="alert-circle" class="mx-auto h-12 w-12 text-red-400 mb-4"></i>
                    <p class="text-gray-500">Produk tidak ditemukan</p>
                </div>
            `;
            document.getElementById('productModal').classList.remove('hidden');
            lucide.createIcons();
            return;
        }

        const stockStatus = product.stock > 10 ? 'Tersedia' : (product.stock > 0 ? 'Stok Menipis' : 'Habis');
        const stockColor = product.stock > 10 ? 'text-green-600' : (product.stock > 0 ? 'text-yellow-600' : 'text-red-600');

        document.getElementById('productModalContent').innerHTML = `
            <div class="space-y-6">
                <!-- Product Image and Basic Info -->
                <div class="flex flex-col sm:flex-row sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                    <div class="flex-shrink-0">
                        ${product.image ? 
                            `<img src="${product.image}" alt="${product.name}" class="h-32 w-32 sm:h-40 sm:w-40 rounded-lg object-cover shadow-md">` :
                            `<div class="h-32 w-32 sm:h-40 sm:w-40 bg-gray-200 rounded-lg flex items-center justify-center shadow-md">
                                <i data-lucide="package" class="h-12 w-12 sm:h-16 sm:w-16 text-gray-400"></i>
                            </div>`
                        }
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2">
                            <h4 class="text-xl font-semibold text-gray-900">${product.name}</h4>
                            <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full mt-2 sm:mt-0 ${product.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${product.is_active ? 'Aktif' : 'Tidak Aktif'}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            <span class="font-medium">SKU:</span> ${product.sku}
                        </p>
                        <p class="text-sm text-gray-600 mb-2">
                            <span class="font-medium">Kategori:</span> ${product.category || '-'}
                        </p>
                        ${product.description ? 
                            `<p class="text-gray-700 leading-relaxed">${product.description}</p>` :
                            `<p class="text-gray-500 italic">Tidak ada deskripsi</p>`
                        }
                    </div>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-primary-600">Rp ${new Intl.NumberFormat('id-ID').format(product.price)}</div>
                        <div class="text-sm text-gray-600">Harga</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold ${stockColor}">${product.stock}</div>
                        <div class="text-sm text-gray-600">Stok</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-secondary-600">${product.weight}g</div>
                        <div class="text-sm text-gray-600">Berat</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-lg font-bold ${stockColor}">
                            <i data-lucide="${product.stock > 0 ? 'check-circle' : 'x-circle'}" class="h-5 w-5 inline mr-1"></i>
                        </div>
                        <div class="text-sm text-gray-600">${stockStatus}</div>
                    </div>
                </div>

                <!-- Product Images Gallery -->
                ${product.images && product.images.length > 1 ? `
                <div class="border-t border-gray-200 pt-4">
                    <h5 class="text-sm font-medium text-gray-900 mb-3">Galeri Gambar (${product.images.length} gambar)</h5>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                        ${product.images.map(img => `
                            <div class="relative group">
                                <img src="${img.url}" alt="${img.alt}" 
                                     class="h-20 w-20 sm:h-24 sm:w-24 rounded-lg object-cover shadow-sm hover:shadow-md transition-shadow cursor-pointer"
                                     onclick="openImagePreview('${img.url}', '${img.alt}')">
                            </div>
                        `).join('')}
                    </div>
                </div>
                ` : ''}

                <!-- Timestamps -->
                <div class="border-t border-gray-200 pt-4">
                    <h5 class="text-sm font-medium text-gray-900 mb-3">Informasi Waktu</h5>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Dibuat:</span>
                            <div class="text-gray-600 mt-1">
                                <i data-lucide="calendar" class="h-4 w-4 inline mr-1"></i>
                                ${product.created_at}
                            </div>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Diperbarui:</span>
                            <div class="text-gray-600 mt-1">
                                <i data-lucide="clock" class="h-4 w-4 inline mr-1"></i>
                                ${product.updated_at}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeProductModal()" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700 w-full sm:w-auto">
                        Tutup
                    </button>
                    <a href="/admin/products/${product.id}/edit" class="btn bg-primary-600 hover:bg-primary-700 text-white w-full sm:w-auto text-center">
                        <i data-lucide="edit" class="h-4 w-4 mr-2"></i>
                        Edit Produk
                    </a>
                </div>
            </div>
        `;
        
        document.getElementById('productModal').classList.remove('hidden');
        lucide.createIcons();
    }

    // Close product modal
    function closeProductModal() {
        document.getElementById('productModal').classList.add('hidden');
    }

    // Delete product with confirmation
    function deleteProduct(productId) {
        const product = productData[productId];
        const productName = product ? product.name : 'produk ini';
        
        if (confirm(`Apakah Anda yakin ingin menghapus produk "${productName}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/products/${productId}`;
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = '{{ csrf_token() }}';
            
            form.appendChild(methodInput);
            form.appendChild(tokenInput);
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Open image preview
    function openImagePreview(imageUrl, altText) {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('previewImage');
        
        img.src = imageUrl;
        img.alt = altText;
        modal.classList.remove('hidden');
    }

    // Close image preview
    function closeImagePreview() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
    }

    // Close modal when clicking outside or pressing Escape
    document.getElementById('productModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeProductModal();
        }
    });

    document.getElementById('imagePreviewModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeImagePreview();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!document.getElementById('productModal').classList.contains('hidden')) {
                closeProductModal();
            }
            if (!document.getElementById('imagePreviewModal').classList.contains('hidden')) {
                closeImagePreview();
            }
        }
    });
</script>
@endpush
@endsection

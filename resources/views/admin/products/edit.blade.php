@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-description', 'Perbarui informasi produk')

@section('page-actions')
<a href="{{ route('admin.products.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white">
    <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i>
    Kembali
</a>
@endsection

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Product Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">Informasi Produk</h3>
                    
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   value="{{ old('name', $product->name) }}"
                                   required
                                   class="input @error('name') border-red-300 @enderror"
                                   placeholder="Masukkan nama produk">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Short Description -->
                        <div>
                            <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">
                                Deskripsi Singkat
                            </label>
                            <textarea name="short_description" 
                                      id="short_description"
                                      rows="2"
                                      maxlength="500"
                                      class="input @error('short_description') border-red-300 @enderror"
                                      placeholder="Deskripsi singkat produk (maksimal 500 karakter)...">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Deskripsi Lengkap
                            </label>
                            <textarea name="description" 
                                      id="description"
                                      rows="4"
                                      class="input @error('description') border-red-300 @enderror"
                                      placeholder="Deskripsi lengkap produk...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price & Discount Price -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">
                                    Harga Normal <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                    <input type="number" 
                                           name="price" 
                                           id="price"
                                           value="{{ old('price', $product->price) }}"
                                           required
                                           min="0"
                                           step="1000"
                                           class="input pl-10 @error('price') border-red-300 @enderror"
                                           placeholder="0">
                                </div>
                                @error('price')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="discount_price" class="block text-sm font-medium text-gray-700 mb-1">
                                    Harga Diskon
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                    <input type="number" 
                                           name="discount_price" 
                                           id="discount_price"
                                           value="{{ old('discount_price', $product->discount_price) }}"
                                           min="0"
                                           step="1000"
                                           class="input pl-10 @error('discount_price') border-red-300 @enderror"
                                           placeholder="0">
                                </div>
                                @error('discount_price')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Stock & Weight -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                                    Stok <span class="text-red-500">*</span>
                                </label>
                                <input type="number" 
                                       name="stock" 
                                       id="stock"
                                       value="{{ old('stock', $product->stock) }}"
                                       required
                                       min="0"
                                       class="input @error('stock') border-red-300 @enderror"
                                       placeholder="0">
                                @error('stock')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">
                                    Berat (gram)
                                </label>
                                <input type="number" 
                                       name="weight" 
                                       id="weight"
                                       value="{{ old('weight', $product->weight) }}"
                                       min="0"
                                       class="input @error('weight') border-red-300 @enderror"
                                       placeholder="0">
                                @error('weight')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Dimensions -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Dimensi Produk (cm)
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="length" class="block text-xs font-medium text-gray-600 mb-1">
                                        Panjang
                                    </label>
                                    <input type="number" 
                                           name="length" 
                                           id="length"
                                           value="{{ old('length', $product->length) }}"
                                           min="0"
                                           step="0.1"
                                           class="input @error('length') border-red-300 @enderror"
                                           placeholder="0">
                                    @error('length')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="width" class="block text-xs font-medium text-gray-600 mb-1">
                                        Lebar
                                    </label>
                                    <input type="number" 
                                           name="width" 
                                           id="width"
                                           value="{{ old('width', $product->width) }}"
                                           min="0"
                                           step="0.1"
                                           class="input @error('width') border-red-300 @enderror"
                                           placeholder="0">
                                    @error('width')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="height" class="block text-xs font-medium text-gray-600 mb-1">
                                        Tinggi
                                    </label>
                                    <input type="number" 
                                           name="height" 
                                           id="height"
                                           value="{{ old('height', $product->height) }}"
                                           min="0"
                                           step="0.1"
                                           class="input @error('height') border-red-300 @enderror"
                                           placeholder="0">
                                    @error('height')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SKU -->
                        <div>
                            <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">
                                SKU (Stock Keeping Unit)
                            </label>
                            <input type="text" 
                                   name="sku" 
                                   id="sku"
                                   value="{{ old('sku', $product->sku) }}"
                                   class="input @error('sku') border-red-300 @enderror"
                                   placeholder="Kosongkan untuk generate otomatis">
                            <p class="mt-1 text-xs text-gray-500">Kosongkan untuk generate SKU otomatis</p>
                            @error('sku')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Categories -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Kategori</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Kategori <span class="text-red-500">*</span>
                        </label>
                        <div class="space-y-2 max-h-48 overflow-y-auto border border-gray-300 rounded-md p-3">
                            @foreach($categories as $category)
                                <label class="flex items-center">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           value="{{ $category->id }}"
                                           {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <span class="ml-2 text-sm text-gray-900">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('categories')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('categories.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                

                <!-- Status -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Status</h3>
                    
                    <div class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               id="is_active"
                               value="1"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            Aktifkan produk
                        </label>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Produk yang tidak aktif tidak akan ditampilkan di website</p>
                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Featured -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Featured</h3>
                    
                    <div class="flex items-center">
                        <input type="checkbox" 
                               name="is_featured"   
                               id="is_featured"
                               value="1"
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                            Tampilkan di halaman utama
                        </label>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Produk yang direkomendasikan akan ditampilkan di bagian khusus website</p>
                    @error('is_featured')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <div class="p-6 space-y-6">
            <!-- Current Images -->
            @if($product->images->count() > 0)
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Gambar Saat Ini</h3>
                            <button type="button" 
                                    onclick="deleteAllImages()" 
                                    class="text-sm text-red-600 hover:text-red-800 font-medium">
                                <i data-lucide="trash-2" class="h-4 w-4 inline mr-1"></i>
                                Hapus Semua
                            </button>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($product->images as $image)
                                <div class="relative group" id="image-{{ $image->id }}">
                                    <img src="{{ $image->image_url }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-24 object-cover rounded-md">
                                    @if($image->is_primary)
                                        <span class="absolute top-1 left-1 bg-primary-600 text-white text-xs px-2 py-1 rounded">
                                            Utama
                                        </span>
                                    @endif
                                    <button type="button" 
                                            onclick="deleteImage({{ $image->id }})" 
                                            class="absolute top-1 right-1 bg-red-600 text-white p-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <i data-lucide="x" class="h-3 w-3"></i>
                                    </button>
                                    <input type="hidden" name="delete_images[]" id="delete-{{ $image->id }}" disabled>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Add New Images -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Gambar Baru</h3>
                    
                    <div class="mt-1">
                        <div class="flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <div id="images-preview" class="hidden grid grid-cols-2 gap-2 mb-4"></div>
                                <div id="upload-placeholder">
                                    <i data-lucide="upload" class="mx-auto h-12 w-12 text-gray-400"></i>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="images" class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary-500">
                                            <span>Upload gambar</span>
                                            <input id="images" name="images[]" type="file" accept="image/*" multiple class="sr-only" onchange="previewImages(this)">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB per file. Pilih beberapa file sekaligus.</p>
                                </div>
                            </div>
                        </div>
                        @error('images')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('images.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <!-- Product Info -->
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Tambahan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">SKU:</span>
                            <span class="text-gray-900">{{ $product->sku }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Slug:</span>
                            <span class="text-gray-900">{{ $product->slug }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Dibuat:</span>
                            <span class="text-gray-900">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Diperbarui:</span>
                            <span class="text-gray-900">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
        </div>
        <!-- Submit Buttons -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.products.index') }}" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                Batal
            </a>
            <button type="submit" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="save" class="h-4 w-4 mr-2"></i>
                Perbarui Produk
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Preview multiple uploaded images
    function previewImages(input) {
        const previewContainer = document.getElementById('images-preview');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        
        if (input.files && input.files.length > 0) {
            previewContainer.innerHTML = '';
            previewContainer.classList.remove('hidden');
            
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const imageDiv = document.createElement('div');
                    imageDiv.className = 'relative';
                    imageDiv.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-20 object-cover rounded-md" alt="Preview ${index + 1}">
                        <button type="button" onclick="removePreview(this)" class="absolute top-1 right-1 bg-red-600 text-white p-1 rounded-full text-xs">
                            <i data-lucide="x" class="h-3 w-3"></i>
                        </button>
                    `;
                    previewContainer.appendChild(imageDiv);
                    lucide.createIcons();
                }
                
                reader.readAsDataURL(file);
            });
        } else {
            previewContainer.classList.add('hidden');
        }
    }
    
    // Remove preview image
    function removePreview(button) {
        button.parentElement.remove();
        const previewContainer = document.getElementById('images-preview');
        if (previewContainer.children.length === 0) {
            previewContainer.classList.add('hidden');
            document.getElementById('images').value = '';
        }
    }
    
    // Mark image for deletion
    function deleteImage(imageId) {
        if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
            const imageElement = document.getElementById('image-' + imageId);
            const deleteInput = document.getElementById('delete-' + imageId);
            
            // Mark for deletion
            deleteInput.disabled = false;
            deleteInput.value = imageId;
            
            // Hide the image with fade effect
            imageElement.style.opacity = '0.5';
            imageElement.style.pointerEvents = 'none';
            
            // Add deleted indicator
            const deletedIndicator = document.createElement('div');
            deletedIndicator.className = 'absolute inset-0 bg-red-600 bg-opacity-75 flex items-center justify-center rounded-md';
            deletedIndicator.innerHTML = '<span class="text-white text-xs font-medium">Akan Dihapus</span>';
            imageElement.appendChild(deletedIndicator);
        }
    }
    
    // Mark all images for deletion
    function deleteAllImages() {
        if (confirm('Apakah Anda yakin ingin menghapus semua gambar?')) {
            const imageElements = document.querySelectorAll('[id^="image-"]');
            imageElements.forEach(element => {
                const imageId = element.id.replace('image-', '');
                const deleteInput = document.getElementById('delete-' + imageId);
                
                // Mark for deletion
                deleteInput.disabled = false;
                deleteInput.value = imageId;
                
                // Hide the image with fade effect
                element.style.opacity = '0.5';
                element.style.pointerEvents = 'none';
                
                // Add deleted indicator
                const deletedIndicator = document.createElement('div');
                deletedIndicator.className = 'absolute inset-0 bg-red-600 bg-opacity-75 flex items-center justify-center rounded-md';
                deletedIndicator.innerHTML = '<span class="text-white text-xs font-medium">Akan Dihapus</span>';
                element.appendChild(deletedIndicator);
            });
        }
    }
</script>
@endpush
@endsection

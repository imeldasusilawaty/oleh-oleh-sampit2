@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kategori')
@section('page-description', 'Kelola kategori produk')

@section('page-actions')
<a href="{{ route('admin.categories.create') }}" class="btn bg-primary-600 hover:bg-primary-700 text-white">
    <i data-lucide="plus" class="h-4 w-4 mr-2"></i>
    Tambah Kategori
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-6">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" 
                       name="search" 
                       id="search"
                       value="{{ request('search') }}"
                       placeholder="Nama atau deskripsi kategori..."
                       class="input">
            </div>
            
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" id="status" class="input">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            
            <div class="flex items-end space-x-2">
                <button type="submit" class="btn bg-gray-600 hover:bg-gray-700 text-white">
                    <i data-lucide="search" class="h-4 w-4 mr-2"></i>
                    Filter
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                    <i data-lucide="x" class="h-4 w-4 mr-2"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Categories Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($categories->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kategori
                            </th>
                            
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Urutan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Produk
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if($category->image)
                                            <img class="h-10 w-10 rounded-md object-cover mr-3" 
                                                 src="{{ asset('storage/' . $category->image) }}" 
                                                 alt="{{ $category->name }}">
                                        @else
                                            <div class="h-10 w-10 bg-gray-200 rounded-md flex items-center justify-center mr-3">
                                                <i data-lucide="image" class="h-5 w-5 text-gray-400"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                            @if($category->description)
                                                <div class="text-sm text-gray-500">{{ Str::limit($category->description, 30) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $category->sort_order }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $category->products_count ?? 0 }} produk
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <button type="button" 
                                                onclick="showCategoryModal({{ $category->id }})"
                                                class="inline-flex items-center justify-center p-1.5 rounded-md text-primary-600 hover:text-primary-900 hover:bg-primary-50 transition-colors">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </button>
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="inline-flex items-center justify-center p-1.5 rounded-md text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 transition-colors">
                                            <i data-lucide="edit" class="h-4 w-4"></i>
                                        </a>
                                        <button type="button" 
                                                onclick="deleteCategory({{ $category->id }})"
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
                @foreach($categories as $category)
                    <div class="border-b border-gray-200 p-4">
                        <div class="flex items-start space-x-3">
                            @if($category->image)
                                <img class="h-12 w-12 rounded-md object-cover" 
                                     src="{{ asset('storage/' . $category->image) }}" 
                                     alt="{{ $category->name }}">
                            @else
                                <div class="h-12 w-12 bg-gray-200 rounded-md flex items-center justify-center">
                                    <i data-lucide="image" class="h-6 w-6 text-gray-400"></i>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">{{ $category->name }}</h3>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </div>
                                @if($category->description)
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($category->description, 80) }}</p>
                                @endif
                                <div class="flex items-center justify-between mt-2">
                                    <div class="text-xs text-gray-500">
                                        <span>{{ $category->products_count ?? 0 }} produk</span>
                                        <span class="mx-1">•</span>
                                        <span>Urutan: {{ $category->sort_order }}</span>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button type="button" 
                                                onclick="showCategoryModal({{ $category->id }})"
                                                class="text-primary-600 hover:text-primary-900">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </button>
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="text-indigo-600 hover:text-indigo-900">
                                            <i data-lucide="edit" class="h-4 w-4"></i>
                                        </a>
                                        <button type="button" 
                                                onclick="deleteCategory({{ $category->id }})"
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
                {{ $categories->links('vendor.pagination.custom') }}
            </div>
        @else
            <div class="text-center py-12">
                <i data-lucide="folder" class="mx-auto h-12 w-12 text-gray-400"></i>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada kategori</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat kategori pertama untuk produk Anda.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.categories.create') }}" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                        <i data-lucide="plus" class="h-4 w-4 mr-2"></i>
                        Tambah Kategori
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Category Detail Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full hidden z-50 p-4">
    <div class="relative min-h-screen flex items-center justify-center">
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl mx-auto transform transition-all">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900">Detail Kategori</h3>
                <button type="button" onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-2 transition-colors">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            
            <!-- Modal Content -->
            <div id="categoryModalContent" class="p-6">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Category data for modal (in real app, this would come from server)
    const categoryData = {
        @foreach($categories as $category)
        {{ $category->id }}: {
            id: {{ $category->id }},
            name: '{{ addslashes($category->name) }}',
            slug: '{{ $category->slug }}',
            description: '{{ addslashes($category->description ?? '') }}',
            image: '{{ $category->image ? asset('storage/' . $category->image) : '' }}',
            is_active: {{ $category->is_active ? 'true' : 'false' }},
            sort_order: {{ $category->sort_order }},
            products_count: {{ $category->products_count ?? 0 }},
            created_at: '{{ $category->created_at->format('d/m/Y H:i') }}',
            updated_at: '{{ $category->updated_at->format('d/m/Y H:i') }}'
        },
        @endforeach
    };

    // Show category detail modal
    function showCategoryModal(categoryId) {
        const category = categoryData[categoryId];
        
        if (!category) {
            document.getElementById('categoryModalContent').innerHTML = `
                <div class="text-center py-8">
                    <i data-lucide="alert-circle" class="mx-auto h-12 w-12 text-red-400 mb-4"></i>
                    <p class="text-gray-500">Kategori tidak ditemukan</p>
                </div>
            `;
            document.getElementById('categoryModal').classList.remove('hidden');
            lucide.createIcons();
            return;
        }

        document.getElementById('categoryModalContent').innerHTML = `
            <div class="space-y-6">
                <!-- Category Image and Basic Info -->
                <div class="flex flex-col sm:flex-row sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                    <div class="flex-shrink-0">
                        ${category.image ? 
                            `<img src="${category.image}" alt="${category.name}" class="h-24 w-24 sm:h-32 sm:w-32 rounded-lg object-cover shadow-md">` :
                            `<div class="h-24 w-24 sm:h-32 sm:w-32 bg-gray-200 rounded-lg flex items-center justify-center shadow-md">
                                <i data-lucide="image" class="h-8 w-8 sm:h-12 sm:w-12 text-gray-400"></i>
                            </div>`
                        }
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2">
                            <h4 class="text-xl font-semibold text-gray-900 truncate">${category.name}</h4>
                            <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full mt-2 sm:mt-0 ${category.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${category.is_active ? 'Aktif' : 'Tidak Aktif'}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">
                            <span class="font-medium">Slug:</span> ${category.slug}
                        </p>
                        ${category.description ? 
                            `<p class="text-gray-700 leading-relaxed">${category.description}</p>` :
                            `<p class="text-gray-500 italic">Tidak ada deskripsi</p>`
                        }
                    </div>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-primary-600">${category.products_count}</div>
                        <div class="text-sm text-gray-600">Produk</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-secondary-600">${category.sort_order}</div>
                        <div class="text-sm text-gray-600">Urutan</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center col-span-2 sm:col-span-1">
                        <div class="text-lg font-bold ${category.is_active ? 'text-green-600' : 'text-red-600'}">
                            <i data-lucide="${category.is_active ? 'check-circle' : 'x-circle'}" class="h-5 w-5 inline mr-1"></i>
                        </div>
                        <div class="text-sm text-gray-600">Status</div>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="border-t border-gray-200 pt-4">
                    <h5 class="text-sm font-medium text-gray-900 mb-3">Informasi Waktu</h5>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Dibuat:</span>
                            <div class="text-gray-600 mt-1">
                                <i data-lucide="calendar" class="h-4 w-4 inline mr-1"></i>
                                ${category.created_at}
                            </div>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Diperbarui:</span>
                            <div class="text-gray-600 mt-1">
                                <i data-lucide="clock" class="h-4 w-4 inline mr-1"></i>
                                ${category.updated_at}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeCategoryModal()" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700 w-full sm:w-auto">
                        Tutup
                    </button>
                    <a href="/admin/categories/${category.id}/edit" class="btn bg-primary-600 hover:bg-primary-700 text-white w-full sm:w-auto text-center">
                        <i data-lucide="edit" class="h-4 w-4 mr-2"></i>
                        Edit Kategori
                    </a>
                </div>
            </div>
        `;
        
        document.getElementById('categoryModal').classList.remove('hidden');
        lucide.createIcons();
    }

    // Close category modal
    function closeCategoryModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }

    // Delete category with better confirmation
    function deleteCategory(categoryId) {
        const category = categoryData[categoryId];
        const categoryName = category ? category.name : 'kategori ini';
        
        if (confirm(`Apakah Anda yakin ingin menghapus kategori "${categoryName}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
            // Create and submit delete form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/categories/${categoryId}`;
            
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

    // Close modal when clicking outside or pressing Escape
    document.getElementById('categoryModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCategoryModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('categoryModal').classList.contains('hidden')) {
            closeCategoryModal();
        }
    });
</script>
@endpush
@endsection

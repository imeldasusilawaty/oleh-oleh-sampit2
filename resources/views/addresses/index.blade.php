@extends('layouts.app')

@section('title', 'Alamat Saya')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Alamat Saya</h1>
                <p class="mt-2 text-gray-600">Kelola alamat pengiriman Anda</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="{{ route('addresses.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Tambah Alamat
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($addresses->count() > 0)
            <!-- Address Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($addresses as $address)
                    <div class="bg-white shadow rounded-lg overflow-hidden {{ $address->is_default ? 'ring-2 ring-primary-500' : '' }}">
                        <!-- Card Header -->
                        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                            <div class="flex items-center">
                                <h3 class="text-lg font-medium text-gray-900">{{ $address->label }}</h3>
                                @if($address->is_default)
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                        Utama
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('addresses.edit', $address) }}" 
                                   class="text-gray-400 hover:text-primary-600 transition-colors">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>
                                <form method="POST" action="{{ route('addresses.destroy', $address) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')"
                                            class="text-gray-400 hover:text-red-600 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="px-6 py-4">
                            <div class="space-y-3">
                                <!-- Recipient Info -->
                                <div>
                                    <p class="font-medium text-gray-900">{{ $address->recipient_name }}</p>
                                    <p class="text-sm text-gray-600">{{ $address->recipient_phone }}</p>
                                </div>

                                <!-- Address Details -->
                                <div class="text-sm text-gray-600">
                                    <p>{{ $address->detail }}</p>
                                    <p>{{ $address->city->name }}, {{ $address->province->name }}</p>
                                    <p>{{ $address->pos_code }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        @if(!$address->is_default)
                            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
                                <form method="POST" action="{{ route('addresses.set-default', $address) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                                        Jadikan Alamat Utama
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="map-pin" class="w-12 h-12 text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada alamat</h3>
                <p class="text-gray-600 mb-6">Tambahkan alamat pengiriman untuk memudahkan proses checkout</p>
                <a href="{{ route('addresses.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Tambah Alamat Pertama
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    // Initialize Lucide icons
    lucide.createIcons();
</script>
@endsection

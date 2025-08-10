@extends('layouts.admin')

@section('title', 'Akun Bank')
@section('page-title', 'Akun Bank')
@section('page-description', 'Kelola akun bank untuk pembayaran manual')

@section('page-actions')
<a href="{{ route('admin.bank-accounts.create') }}" class="btn bg-primary-600 hover:bg-primary-700 text-white">
    <i data-lucide="plus" class="h-4 w-4 mr-2"></i>
    Tambah Akun Bank
</a>
@endsection

@section('content')
<!-- Filters -->
<div class="bg-white shadow rounded-lg p-6 mb-6">
    <form method="GET" action="{{ route('admin.bank-accounts.index') }}" class="space-y-4 md:space-y-0 md:flex md:items-end md:space-x-4">
        <div class="flex-1">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
            <input type="text" 
                   name="search" 
                   id="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama bank, nomor rekening, atau pemegang..."
                   class="input">
        </div>
        
        <div class="w-full md:w-48">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="input">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        
        <div class="flex space-x-2">
            <button type="submit" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="search" class="h-4 w-4 mr-2"></i>
                Cari
            </button>
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                <i data-lucide="x" class="h-4 w-4 mr-2"></i>
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Desktop Table -->
<div class="hidden md:block bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Bank
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nomor Rekening
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Pemegang
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Cabang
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
            @forelse($bankAccounts as $account)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $account->bank_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900 font-mono">{{ $account->account_number }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $account->account_holder }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">{{ $account->branch ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($account->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i data-lucide="check-circle" class="h-3 w-3 mr-1"></i>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i data-lucide="x-circle" class="h-3 w-3 mr-1"></i>
                                Tidak Aktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button onclick="showBankAccountDetail({{ $account->id }})" 
                                    class="text-primary-600 hover:text-primary-900">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                            <a href="{{ route('admin.bank-accounts.edit', $account) }}" 
                               class="text-indigo-600 hover:text-indigo-900">
                                <i data-lucide="edit" class="h-4 w-4"></i>
                            </a>
                            <button onclick="deleteBankAccount({{ $account->id }})" 
                                    class="text-red-600 hover:text-red-900">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <i data-lucide="credit-card" class="h-12 w-12 mx-auto mb-4 text-gray-400"></i>
                            <p class="text-lg font-medium">Belum ada akun bank</p>
                            <p class="mt-1">Tambahkan akun bank pertama untuk menerima pembayaran manual</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Cards -->
<div class="md:hidden space-y-4">
    @forelse($bankAccounts as $account)
        <div class="bg-white shadow rounded-lg p-4">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-lg font-medium text-gray-900">{{ $account->bank_name }}</h3>
                    <p class="text-sm text-gray-600 font-mono">{{ $account->account_number }}</p>
                    <p class="text-sm text-gray-600">{{ $account->account_holder }}</p>
                    @if($account->branch)
                        <p class="text-sm text-gray-500">Cabang: {{ $account->branch }}</p>
                    @endif
                </div>
                <div class="ml-4">
                    @if($account->is_active)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i data-lucide="check-circle" class="h-3 w-3 mr-1"></i>
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i data-lucide="x-circle" class="h-3 w-3 mr-1"></i>
                            Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="mt-4 flex justify-end space-x-2">
                <button onclick="showBankAccountDetail({{ $account->id }})" 
                        class="btn bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm">
                    <i data-lucide="eye" class="h-4 w-4 mr-1"></i>
                    Detail
                </button>
                <a href="{{ route('admin.bank-accounts.edit', $account) }}" 
                   class="btn bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-sm">
                    <i data-lucide="edit" class="h-4 w-4 mr-1"></i>
                    Edit
                </a>
                <button onclick="deleteBankAccount({{ $account->id }})" 
                        class="btn bg-red-100 hover:bg-red-200 text-red-700 text-sm">
                    <i data-lucide="trash-2" class="h-4 w-4 mr-1"></i>
                    Hapus
                </button>
            </div>
        </div>
    @empty
        <div class="bg-white shadow rounded-lg p-8 text-center">
            <i data-lucide="credit-card" class="h-12 w-12 mx-auto mb-4 text-gray-400"></i>
            <p class="text-lg font-medium text-gray-900">Belum ada akun bank</p>
            <p class="mt-1 text-gray-500">Tambahkan akun bank pertama untuk menerima pembayaran manual</p>
            <a href="{{ route('admin.bank-accounts.create') }}" 
               class="mt-4 inline-flex items-center btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="plus" class="h-4 w-4 mr-2"></i>
                Tambah Akun Bank
            </a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($bankAccounts->hasPages())
    <div class="mt-6">
        {{ $bankAccounts->links('vendor.pagination.custom') }}
    </div>
@endif

<!-- Bank Account Detail Modal -->
<div id="bankAccountModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Detail Akun Bank</h3>
            <button onclick="closeBankAccountModal()" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="h-6 w-6"></i>
            </button>
        </div>
        
        <div id="bankAccountModalContent">
            <!-- Content will be loaded here -->
        </div>
        
        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="closeBankAccountModal()" class="btn bg-gray-300 hover:bg-gray-400 text-gray-700">
                Tutup
            </button>
            <button id="editBankAccountBtn" class="btn bg-primary-600 hover:bg-primary-700 text-white">
                <i data-lucide="edit" class="h-4 w-4 mr-2"></i>
                Edit
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Bank account data for modal
    const bankAccountsData = @json($bankAccounts->keyBy('id'));

    // Show bank account detail modal
    function showBankAccountDetail(accountId) {
        const account = bankAccountsData[accountId];
        if (!account) return;

        const modalContent = document.getElementById('bankAccountModalContent');
        const editBtn = document.getElementById('editBankAccountBtn');
        
        modalContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Informasi Bank</h4>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">Nama Bank:</span>
                            <p class="text-sm font-medium text-gray-900">${account.bank_name}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Nomor Rekening:</span>
                            <p class="text-sm font-medium text-gray-900 font-mono">${account.account_number}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Pemegang Rekening:</span>
                            <p class="text-sm font-medium text-gray-900">${account.account_holder}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Cabang:</span>
                            <p class="text-sm font-medium text-gray-900">${account.branch || '-'}</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Status & Info</h4>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-500">Status:</span>
                            <div class="mt-1">
                                ${account.is_active 
                                    ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><i data-lucide="check-circle" class="h-3 w-3 mr-1"></i>Aktif</span>'
                                    : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"><i data-lucide="x-circle" class="h-3 w-3 mr-1"></i>Tidak Aktif</span>'
                                }
                            </div>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Dibuat:</span>
                            <p class="text-sm font-medium text-gray-900">${new Date(account.created_at).toLocaleDateString('id-ID', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Diperbarui:</span>
                            <p class="text-sm font-medium text-gray-900">${new Date(account.updated_at).toLocaleDateString('id-ID', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;

        editBtn.onclick = () => {
            window.location.href = `/admin/bank-accounts/${account.id}/edit`;
        };

        document.getElementById('bankAccountModal').classList.remove('hidden');
        lucide.createIcons();
    }

    // Close bank account modal
    function closeBankAccountModal() {
        document.getElementById('bankAccountModal').classList.add('hidden');
    }

    // Delete bank account
    function deleteBankAccount(accountId) {
        const account = bankAccountsData[accountId];
        if (!account) return;

        if (confirm(`Apakah Anda yakin ingin menghapus akun bank ${account.bank_name} - ${account.account_number}?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/bank-accounts/${accountId}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Close modal when clicking outside
    document.getElementById('bankAccountModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeBankAccountModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBankAccountModal();
        }
    });
</script>
@endpush
@endsection

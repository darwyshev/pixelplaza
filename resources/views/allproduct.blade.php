@extends('sidebar2')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
    
    <!-- Success/Error Notifications -->
    @if(session('success'))
        <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 sm:mt-6 mb-4">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 relative">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            {{ session('success') }}
                        </p>
                    </div>
                    <div class="ml-auto pl-3">
                        <button type="button" class="inline-flex text-green-400 hover:text-green-600" onclick="this.parentElement.parentElement.parentElement.remove()">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 sm:mt-6 mb-4">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 relative">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">
                            {{ session('error') }}
                        </p>
                    </div>
                    <div class="ml-auto pl-3">
                        <button type="button" class="inline-flex text-red-400 hover:text-red-600" onclick="this.parentElement.parentElement.parentElement.remove()">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-purple-700 text-white p-6 sm:p-8 mb-6 sm:mb-8 rounded-2xl mx-4 sm:mx-6 lg:mx-8 mt-4 sm:mt-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Semua Produk</h1>
                <p class="text-blue-100 text-lg">Kelola semua produk dalam sistem</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8">
        <!-- Search Section -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-6">
            <form action="{{ route('allproduct') }}" method="GET" class="space-y-4">
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1 relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-slate-400" 
                               placeholder="Cari produk atau penjual..."
                               autocomplete="off"
                               id="searchInput">
                        <!-- Search suggestions dropdown -->
                        <div class="absolute top-full left-0 right-0 bg-white border border-slate-200 rounded-lg shadow-lg z-10 hidden mt-1" id="searchSuggestions">
                            <div class="p-2 text-xs text-slate-500 border-b">
                                Saran pencarian:
                            </div>
                            <div class="max-h-48 overflow-y-auto">
                                <!-- Suggestions will be populated here -->
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-200 font-medium shadow-sm" 
                                id="searchBtn">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span id="searchBtnText">Cari</span>
                        </button>
                        @if(request('search'))
                            <a href="{{ route('allproduct') }}" 
                               class="px-6 py-3 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-all duration-200 font-medium">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Stats Info -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
            <div class="text-sm text-slate-600">
                <span class="font-medium">Menampilkan {{ $produk->count() }}</span> dari 
                <span class="font-medium text-blue-600">{{ $produk->total() }}</span> produk
                @if(request('search'))
                    untuk pencarian "<span class="font-medium text-purple-600">{{ request('search') }}</span>"
                @endif
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
                            <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-sm font-semibold text-slate-700">Foto</th>
                            <th class="px-4 py-3 sm:px-6 sm:py-4 text-left text-sm font-semibold text-slate-700">Nama Produk</th>
                            <th class="hidden sm:table-cell px-4 py-3 sm:px-6 sm:py-4 text-left text-sm font-semibold text-slate-700">Harga</th>
                            <th class="hidden sm:table-cell px-4 py-3 sm:px-6 sm:py-4 text-left text-sm font-semibold text-slate-700">Penjual</th>
                            <th class="hidden sm:table-cell px-4 py-3 sm:px-6 sm:py-4 text-left text-sm font-semibold text-slate-700">Tanggal</th>
                            <th class="px-4 py-3 sm:px-6 sm:py-4 text-center text-sm font-semibold text-slate-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($produk as $item)
                            <tr class="hover:bg-slate-50 transition-colors duration-150">
                                <td class="px-4 py-3 sm:px-6 sm:py-4">
                                    @if($item->foto_produk)
                                        <img src="{{ asset('uploads/' . $item->foto_produk) }}" 
                                             alt="{{ $item->judul_produk }}" 
                                             class="w-14 h-14 object-cover rounded-lg border border-slate-200 shadow-sm">
                                    @else
                                        <div class="w-14 h-14 bg-gradient-to-br from-slate-100 to-slate-200 rounded-lg border border-slate-200 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 sm:px-6 sm:py-4">
                                    <div class="max-w-xs">
                                        <h3 class="font-semibold text-slate-900 mb-1">{{ $item->judul_produk }}</h3>
                                        @if($item->deskripsi)
                                            <p class="text-sm text-slate-500 line-clamp-2">
                                                {{ Str::limit($item->deskripsi, 50) }}
                                            </p>
                                        @endif
                                    </div>
                                </td>
                                <td class="hidden sm:table-cell px-4 py-3 sm:px-6 sm:py-4">
                                    <span class="text-lg font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="hidden sm:table-cell px-4 py-3 sm:px-6 sm:py-4">
                                    <a href="{{ route('katalog.username', $item->user->name) }}" 
                                       class="text-blue-600 hover:text-purple-600 font-medium transition-colors duration-200">
                                        {{ $item->user->name }}
                                    </a>
                                </td>
                                <td class="hidden sm:table-cell px-4 py-3 sm:px-6 sm:py-4">
                                    <span class="text-sm text-slate-600">
                                        {{ $item->created_at->format('d/m/Y') }}
                                    </span>
                                    <br>
                                    <span class="text-xs text-slate-400">
                                        {{ $item->created_at->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 sm:px-6 sm:py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('detailproduk', $item->id) }}" 
                                           class="inline-flex items-center px-3 py-2 text-xs font-medium text-blue-700 bg-blue-50 rounded-lg border border-blue-200 hover:bg-blue-100 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            Lihat
                                        </a>
                                        @if($item->link)
                                            <a href="{{ $item->link }}" 
                                               target="_blank" 
                                               class="inline-flex items-center px-3 py-2 text-xs font-medium text-green-700 bg-green-50 rounded-lg border border-green-200 hover:bg-green-100 transition-colors duration-200">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                                Link
                                            </a>
                                        @endif
                                        <button type="button" 
                                                class="inline-flex items-center px-3 py-2 text-xs font-medium text-red-700 bg-red-50 rounded-lg border border-red-200 hover:bg-red-100 transition-colors duration-200"
                                                onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->judul_produk) }}')">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="text-slate-400">
                                        <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-slate-100 to-slate-200 rounded-full flex items-center justify-center">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                        </div>
                                        @if(request('search'))
                                            <h3 class="text-lg font-medium text-slate-600 mb-2">Tidak ada produk yang ditemukan</h3>
                                            <p class="text-slate-500 mb-4">Coba gunakan kata kunci yang berbeda</p>
                                            <a href="{{ route('allproduct') }}" 
                                               class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                                                Lihat semua produk
                                            </a>
                                        @else
                                            <h3 class="text-lg font-medium text-slate-600 mb-2">Belum ada produk</h3>
                                            <p class="text-slate-500">Belum ada produk yang terdaftar dalam sistem</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($produk->hasPages())
            <div class="flex flex-col sm:flex-row justify-between items-center mt-8 gap-4">
                <!-- Info -->
                <div class="text-sm text-gray-600">
                    Menampilkan {{ $produk->firstItem() ?? 0 }} sampai {{ $produk->lastItem() ?? 0 }} 
                    dari {{ $produk->total() }} produk
                </div>

                <!-- Pagination Links -->
                <nav class="flex items-center space-x-1">
                    {{-- Previous Page Link --}}
                    @if ($produk->onFirstPage())
                        <span class="px-3 py-2 text-gray-400 cursor-not-allowed rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $produk->appends(request()->query())->previousPageUrl() }}" 
                           class="px-3 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($produk->appends(request()->query())->getUrlRange(1, $produk->lastPage()) as $page => $url)
                        @if ($page == $produk->currentPage())
                            <span class="px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl font-medium shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" 
                               class="px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-xl transition-all duration-200 border border-gray-200">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($produk->hasMorePages())
                        <a href="{{ $produk->appends(request()->query())->nextPageUrl() }}" 
                           class="px-3 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <span class="px-3 py-2 text-gray-400 cursor-not-allowed rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    @endif
                </nav>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden" id="deleteModal">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6 border-b border-slate-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Konfirmasi Hapus</h3>
                    <p class="text-sm text-slate-600">Tindakan ini tidak dapat dibatalkan</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <p class="text-slate-700 mb-4">
                Apakah Anda yakin ingin menghapus produk 
                <strong class="text-slate-900" id="productName"></strong>?
            </p>
            
            <div class="flex gap-3 justify-end">
                <button type="button" 
                        class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors duration-200"
                        onclick="closeDeleteModal()">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors duration-200">
                        Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Delete functionality
function confirmDelete(productId, productName) {
    document.getElementById('productName').textContent = productName;
    document.getElementById('deleteForm').action = `/admin/product/${productId}/delete`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});

// Enhanced search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const searchForm = searchInput.closest('form');
    const searchBtn = document.getElementById('searchBtn');
    const searchBtnText = document.getElementById('searchBtnText');
    const searchSuggestions = document.getElementById('searchSuggestions');
    
    // Loading state for search button
    function setSearchLoading(loading) {
        if (loading) {
            searchBtnText.textContent = 'Mencari...';
            searchBtn.disabled = true;
            searchBtn.classList.add('opacity-75', 'cursor-not-allowed');
        } else {
            searchBtnText.textContent = 'Cari';
            searchBtn.disabled = false;
            searchBtn.classList.remove('opacity-75', 'cursor-not-allowed');
        }
    }
    
    // Form submission with loading state
    searchForm.addEventListener('submit', function() {
        setSearchLoading(true);
    });
    
    // Auto-submit on Enter key
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchForm.submit();
        }
    });
    
    // Clear search with double click
    searchInput.addEventListener('dblclick', function() {
        this.value = '';
        this.focus();
        hideSuggestions();
    });
    
    // Focus search input with Ctrl+F or Cmd+F
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
    });
    
    // Search suggestions functionality
    const commonSuggestions = [
        'elektronik', 'fashion', 'makanan', 'minuman', 'olahraga', 
        'kesehatan', 'kecantikan', 'rumah tangga', 'otomotif', 'gadget'
    ];
    
    let debounceTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const query = this.value.trim().toLowerCase();
            
            if (query.length >= 2) {
                showSuggestions(query);
            } else {
                hideSuggestions();
            }
        }, 300);
    });
    
    function showSuggestions(query) {
        const suggestions = commonSuggestions.filter(item => 
            item.toLowerCase().includes(query)
        ).slice(0, 5);
        
        if (suggestions.length > 0) {
            const suggestionsList = suggestions.map(suggestion => 
                `<div class="px-3 py-2 hover:bg-slate-50 cursor-pointer text-sm suggestion-item" data-suggestion="${suggestion}">
                    <svg class="w-4 h-4 inline mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    ${suggestion}
                </div>`
            ).join('');
            
            searchSuggestions.querySelector('.max-h-48').innerHTML = suggestionsList;
            searchSuggestions.classList.remove('hidden');
            
            // Add click handlers to suggestions
            searchSuggestions.querySelectorAll('.suggestion-item').forEach(item => {
                item.addEventListener('click', function() {
                    searchInput.value = this.dataset.suggestion;
                    hideSuggestions();
                    searchForm.submit();
                });
            });
        } else {
            hideSuggestions();
        }
    }
    
    function hideSuggestions() {
        searchSuggestions.classList.add('hidden');
    }
    
    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
            hideSuggestions();
        }
    });
    
    // Highlight search terms in results
    const searchTerm = searchInput.value.trim();
    if (searchTerm) {
        highlightSearchTerms(searchTerm);
    }
    
    // Auto-focus search input when page loads if no search term
    const urlParams = new URLSearchParams(window.location.search);
    if (!urlParams.has('search') || !urlParams.get('search')) {
        setTimeout(() => {
            searchInput.focus();
        }, 500);
    }
});

// Function to highlight search terms in the table
function highlightSearchTerms(searchTerm) {
    const tableBody = document.querySelector('tbody');
    if (!tableBody) return;
    
    const regex = new RegExp(`(${escapeRegExp(searchTerm)})`, 'gi');
    
    // Highlight in product names and seller names
    tableBody.querySelectorAll('h3, a[href*="katalog"]').forEach(element => {
        if (element.textContent.toLowerCase().includes(searchTerm.toLowerCase())) {
            element.innerHTML = element.textContent.replace(regex, '<span class="bg-yellow-200 px-1 rounded">$1</span>');
        }
    });
}

// Escape special regex characters
function escapeRegExp(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}
</script>
@endsection
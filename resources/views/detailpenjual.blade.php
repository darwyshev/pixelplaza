@extends('sidebar2')

@section('title', 'Detail Penjual')
@section('page-title', 'Detail Penjual')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="p-6 relative z-10">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <!-- Breadcrumb -->
                    <nav class="flex mb-4" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="{{ route('admin.daftarpenjuals') }}" class="inline-flex items-center text-sm font-medium text-blue-100 hover:text-white transition-colors duration-200">
                                    Daftar Penjual
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="w-3 h-3 text-blue-200 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                    </svg>
                                    <span class="ml-1 text-sm font-medium text-blue-200">Detail Penjual</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    
                    <h2 class="text-3xl font-bold text-white mb-2">Detail Penjual</h2>
                    <p class="text-blue-100">Informasi lengkap dan aktivitas penjual</p>
                </div>
                
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.daftarpenjuals') }}" class="inline-flex items-center px-4 py-2 border-2 border-white border-opacity-30 rounded-lg text-sm font-medium text-white bg-white bg-opacity-10 hover:bg-opacity-20 hover:border-opacity-50 transition-all duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                    
                    <div class="relative inline-block text-left">
                        <button type="button" onclick="toggleDropdown()" class="inline-flex items-center px-4 py-2 border-2 border-white rounded-lg text-sm font-medium text-gray-900 bg-white hover:bg-gray-50 transition-all duration-200" id="menu-button">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Kelola
                        </button>

                        <div id="dropdown-menu" class="hidden fixed top-20 right-6 w-56 rounded-xl shadow-xl bg-white border border-gray-200 z-[9999]">
                            <div class="py-1">

                                
                                @if($user->is_suspended ?? false)
                                    <form action="{{ route('admin.unsuspend', $user->id) }}" method="POST" class="block">
                                        @csrf
                                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-green-700 hover:bg-green-50 hover:text-green-900 transition-all duration-200">
                                            <svg class="w-4 h-4 mr-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Cabut Suspend
                                        </button>
                                    </form>
                                @else
                                    <a href="#" onclick="openSuspendModal()" class="flex items-center px-4 py-2 text-sm text-yellow-700 hover:bg-yellow-50 hover:text-yellow-900 transition-all duration-200">
                                        <svg class="w-4 h-4 mr-3 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"/>
                                        </svg>
                                        Suspend
                                    </a>
                                @endif
                                
                                <div class="border-t border-gray-100"></div>
                                <a href="#" onclick="openDeleteModal()" class="flex items-center px-4 py-2 text-sm text-red-700 hover:bg-red-50 hover:text-red-900 transition-all duration-200">
                                    <svg class="w-4 h-4 mr-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 space-y-6">
        <!-- Top Section: Profile & Balance -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Information -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 transform hover:scale-105 transition-all duration-300">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-user text-blue-600 mr-3"></i>
                            Informasi Penjual
                        </h3>
                    </div>
                    <div class="p-6">
                        <!-- Profile Header -->
                        <div class="flex items-center pb-6 mb-6 border-b border-gray-200">
                            <div class="relative">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="absolute bottom-0 right-0 w-5 h-5 {{ ($user->is_suspended ?? false) ? 'bg-red-500' : 'bg-green-500' }} border-2 border-white rounded-full"></span>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-2xl font-bold text-gray-900 mb-1">{{ $user->name }}</h4>
                                <p class="text-gray-600 mb-3">{{ $user->email }}</p>
                                @if($user->is_suspended ?? false)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 border border-red-200">
                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                        Suspended
                                        @if($user->suspended_until)
                                            hingga {{ \Carbon\Carbon::parse($user->suspended_until)->format('d M Y') }}
                                        @else
                                            (Permanen)
                                        @endif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                        Status Aktif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Info Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="info-card p-4 bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl border border-gray-100 hover:shadow-md transition-all duration-300 cursor-pointer">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a1 1 0 011 1v9a1 1 0 01-1 1H5a1 1 0 01-1-1V8a1 1 0 011-1h3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Bergabung Sejak</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-card p-4 bg-gradient-to-br from-green-50 to-blue-50 rounded-xl border border-gray-100 hover:shadow-md transition-all duration-300 cursor-pointer">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center mr-4">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Produk</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $totalProducts }} Produk</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-card p-4 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl border border-gray-100 hover:shadow-md transition-all duration-300 cursor-pointer">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center mr-4">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Penjualan</p>
                                        <p class="text-lg font-semibold text-gray-900">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>

                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- Balance Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 transform hover:scale-105 transition-all duration-300">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-800 flex items-center">
                                <i class="fas fa-wallet text-blue-600 mr-3"></i>
                                Saldo Penjual
                            </h3>
                            <button onclick="toggleBalance()" class="p-2 rounded-lg border-2 border-gray-300 hover:border-gray-400 transition-colors duration-200">
                                <svg id="eyeIcon" class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="p-6 text-center flex flex-col justify-center bg-gradient-to-br from-blue-50 to-purple-50 rounded-b-2xl" style="min-height: 370px;">
                        <div id="balanceAmount" class="text-4xl font-bold text-gray-900 mb-4">
                            Rp{{ number_format($user->saldo ?? 0, 0, ',', '.') }}
                        </div>
                        <p class="text-gray-500 text-sm">Saldo dapat senin saja</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-history text-blue-600 mr-3"></i>
                        Histori Transaksi
                    </h3>
                    <button class="inline-flex items-center px-3 py-1.5 border-2 border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Semua
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentTransactions as $transaction)
                        <div class="transaction-item flex items-center justify-between p-4 rounded-xl border border-gray-100 bg-gradient-to-r {{ $transaction->payment_status === 'paid' ? 'from-green-50 to-blue-50' : 'from-yellow-50 to-orange-50' }} hover:shadow-md transition-all duration-200 cursor-pointer">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br {{ $transaction->payment_status === 'paid' ? 'from-green-400 to-blue-500' : 'from-yellow-400 to-orange-500' }} rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $transaction->payment_status === 'paid' ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m0 0l7-7m7 7H3' }}"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">{{ $transaction->product->judul_produk ?? 'Order #' . $transaction->id }}</h4>
                                    <p class="text-sm text-gray-500">{{ $transaction->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <span class="text-xl font-bold {{ $transaction->payment_status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">{{ $transaction->payment_status === 'paid' ? '+' : '' }}Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-gray-500">
                            <p>Belum ada transaksi</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Product Catalog -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-shopping-bag text-blue-600 mr-3"></i>
                    Katalog Produk
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
                        <a href="{{ route('detailproduk', $product->id) }}" class="group">
                            <div class="product-card bg-white rounded-2xl border border-gray-100 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 cursor-pointer overflow-hidden flex flex-col h-full">
                                <!-- Product Image -->
                                <div class="h-48 bg-gray-200 rounded-t-2xl flex items-center justify-center text-white text-6xl font-bold overflow-hidden relative">
                                    @if($product->foto_produk)
                                        <img src="{{ asset('uploads/' . $product->foto_produk) }}" 
                                             alt="{{ $product->judul_produk }}" 
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                                            {{ strtoupper(substr($product->judul_produk, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Product Info - Flex grow untuk push button ke bawah -->
                                <div class="p-6 flex flex-col flex-grow">
                                    <h4 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">{{ $product->judul_produk }}</h4>
                                    <p class="text-2xl font-bold text-blue-600 mb-4">Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
                                    <div class="mb-4 text-sm text-gray-600 flex-grow">
                                        <p class="mb-2">📦 Terjual: {{ $product->orders->count() ?? 0 }}</p>
                                        <p class="text-xs text-gray-500">{{ \Str::limit($product->deskripsi, 80) }}</p>
                                    </div>
                                    
                                    <!-- Button - Always at bottom -->
                                    <button type="button" class="w-full py-2 px-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg text-sm font-medium hover:shadow-lg transition-all duration-300 transform hover:scale-105 group-hover:from-blue-600 group-hover:to-purple-700">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-3 p-6 text-center bg-gray-50 rounded-lg">
                            <p class="text-gray-500">Belum ada produk</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Suspend Modal -->
<div id="suspendModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Suspend Penjual</h3>
                <button onclick="closeSuspendModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('admin.suspend', $user->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Durasi Suspend:</label>
                    <select name="duration" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="">Pilih durasi...</option>
                        <option value="1week">1 Minggu</option>
                        <option value="1month">1 Bulan</option>
                        <option value="3months">3 Bulan</option>
                        <option value="6months">6 Bulan</option>
                        <option value="permanent">Permanen</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Alasan (Opsional):</label>
                    <textarea name="reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan alasan suspend..."></textarea>
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeSuspendModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors duration-200">
                        Suspend
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Konfirmasi Hapus</h3>
                <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="mb-4">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-900 font-semibold">Apakah Anda yakin?</p>
                        <p class="text-gray-600 text-sm">Penjual <strong>{{ $user->name }}</strong> akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('admin.delete', $user->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript Functions -->
<script>
function toggleDropdown() {
    const dropdown = document.getElementById('dropdown-menu');
    dropdown.classList.toggle('hidden');
}

function toggleBalance() {
    const balanceElement = document.getElementById('balanceAmount');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (balanceElement.style.filter === 'blur(8px)') {
        balanceElement.style.filter = 'none';
        balanceElement.innerHTML = 'Rp{{ number_format($user->saldo ?? 0, 0, ',', '.') }}';
        eyeIcon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        `;
    } else {
        balanceElement.style.filter = 'blur(8px)';
        balanceElement.innerHTML = '••••••••';
        eyeIcon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
        `;
    }
}

function openSuspendModal() {
    document.getElementById('suspendModal').classList.remove('hidden');
    document.getElementById('dropdown-menu').classList.add('hidden');
}

function closeSuspendModal() {
    document.getElementById('suspendModal').classList.add('hidden');
}

function openDeleteModal() {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('dropdown-menu').classList.add('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('dropdown-menu');
    const button = document.getElementById('menu-button');
    
    if (!dropdown.contains(event.target) && !button.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    const suspendModal = document.getElementById('suspendModal');
    const deleteModal = document.getElementById('deleteModal');
    
    if (event.target === suspendModal) {
        closeSuspendModal();
    }
    
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
});
</script>
@endsection
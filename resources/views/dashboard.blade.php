@extends('sidebar')

@section('title', 'PIXEL PLAZA - Beranda Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Bagian Selamat Datang -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">Selamat Datang di Pixel Plaza</h2>
            <p class="text-blue-100 text-lg">Kelola pasar digital Anda dengan mudah</p>
        </div>
    </div>

    <!-- Profil (opsional) -->
    

    <!-- Kartu Pendapatan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Pendapatan</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">{{ 'Rp ' . number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h4>
                    <p class="text-green-600 text-sm mt-1">
                        
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Pendapatan Bulanan</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">{{ 'Rp ' . number_format($pendapatanBulanan ?? 0, 0, ',', '.') }}</h4>
                    <p class="text-green-600 text-sm mt-1">
                        
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Pesanan</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalPesanan ?? 0, 0, ',', '.') }}</h4>
                    <p class="text-green-600 text-sm mt-1">
                        
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Produk Terjual</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($produkTerjual ?? 0, 0, ',', '.') }}</h4>
                    <p class="text-green-600 text-sm mt-1">
                        
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-red-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-history text-blue-600 mr-3"></i>
            Aktivitas Terbaru
        </h3>
        
        <div class="space-y-4">
            @forelse($aktivitas as $order)
                @php
                    $statusColor = match($order->payment_status) {
                        'paid' => ['bg' => 'bg-green-50', 'border' => 'border-green-500', 'icon-bg' => 'bg-green-500', 'icon' => 'fas fa-check', 'label' => 'Pesanan Dibayar'],
                        'pending' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-500', 'icon-bg' => 'bg-blue-500', 'icon' => 'fas fa-clock', 'label' => 'Menunggu Pembayaran'],
                        'failed' => ['bg' => 'bg-red-50', 'border' => 'border-red-500', 'icon-bg' => 'bg-red-500', 'icon' => 'fas fa-times', 'label' => 'Pembayaran Gagal'],
                        'cancelled' => ['bg' => 'bg-gray-50', 'border' => 'border-gray-500', 'icon-bg' => 'bg-gray-500', 'icon' => 'fas fa-ban', 'label' => 'Dibatalkan'],
                        default => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-500', 'icon-bg' => 'bg-yellow-500', 'icon' => 'fas fa-exclamation', 'label' => 'Status Tidak Diketahui']
                    };
                @endphp
                <div class="flex items-start space-x-4 p-4 {{ $statusColor['bg'] }} rounded-xl {{ 'border-l-4 ' . $statusColor['border'] }}">
                    <div class="w-10 h-10 {{ $statusColor['icon-bg'] }} rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="{{ $statusColor['icon'] }} text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-800">{{ $statusColor['label'] }}</p>
                        <p class="text-sm text-gray-600">
                            <strong>Pesanan #{{ $order->order_id }}</strong> - 
                            {{ $order->product ? $order->product->judul_produk : 'Produk Tidak Ditemukan' }}
                            ({{ $order->quantity }} x)
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            Pembeli: <strong>{{ $order->customer_name }}</strong> - 
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-calendar-alt mr-1"></i>{{ $order->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">Belum ada aktivitas pesanan</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($aktivitas->hasPages())
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <!-- Previous Button -->
                    @if($aktivitas->onFirstPage())
                        <button disabled class="px-4 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-2"></i>Sebelumnya
                        </button>
                    @else
                        <a href="{{ $aktivitas->previousPageUrl() }}" class="px-4 py-2 text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                            <i class="fas fa-chevron-left mr-2"></i>Sebelumnya
                        </a>
                    @endif

                    <!-- Page Info -->
                    <div class="text-sm text-gray-600">
                        Halaman <strong>{{ $aktivitas->currentPage() }}</strong> dari <strong>{{ $aktivitas->lastPage() }}</strong>
                    </div>

                    <!-- Next Button -->
                    @if($aktivitas->hasMorePages())
                        <a href="{{ $aktivitas->nextPageUrl() }}" class="px-4 py-2 text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                            Selanjutnya<i class="fas fa-chevron-right ml-2"></i>
                        </a>
                    @else
                        <button disabled class="px-4 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            Selanjutnya<i class="fas fa-chevron-right ml-2"></i>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

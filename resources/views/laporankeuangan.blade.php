{{-- resources/views/laporankeuangan.blade.php --}}
@extends('sidebar2')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    
    {{-- Saldo Admin Card --}}
    <div class="bg-gradient-to-br from-purple-600 via-purple-700 to-blue-800 text-white rounded-xl shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white bg-opacity-10 rounded-full -mt-20 -mr-20"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-white bg-opacity-10 rounded-full -mb-16 -ml-16"></div>
        <div class="absolute top-1/2 right-1/4 w-24 h-24 bg-white bg-opacity-5 rounded-full transform -translate-y-1/2"></div>
        <div class="relative z-10 p-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold mb-4 text-purple-100">Total Saldo Admin</h2>
                    <p class="text-5xl font-bold mb-3">Rp {{ number_format($saldoAdmin ?? 0, 0, ',', '.') }}</p>
                    <div class="flex items-center text-purple-200">
                        <i data-lucide="trending-up" class="w-5 h-5 mr-2"></i>
                        <span class="text-base">Total Saldo Awal - Total Biaya Admin</span>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="w-24 h-24 bg-white bg-opacity-15 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <i data-lucide="wallet" class="w-12 h-12 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalTransaksi ?? 2 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Transaksi aktif</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="bar-chart-3" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Total Biaya Admin</p>
                    <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalBiayaAdmin ?? 87500, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-500 mt-2">Pendapatan sistem</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="dollar-sign" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Withdraw Pending</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $withdrawPending ?? 1 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Menunggu persetujuan</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="clock" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Transaksi Penjual --}}
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-purple-50">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Riwayat Transaksi Seluruh Penjual</h2>
                    <p class="text-gray-600 mt-1">Transaksi terbaru dari semua penjual di sistem</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="receipt" class="w-6 h-6 text-white"></i>
                </div>
            </div>
            
            <!-- Search Bar -->
            <form method="GET" action="{{ route('laporan.keuangan') }}" class="flex items-center gap-3">
                <div class="flex-1 relative">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari berdasarkan Order ID, nama pelanggan, email, nama penjual..." 
                        value="{{ $search ?? '' }}"
                        class="w-full pl-4 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                    >
                    <i class="fas fa-search absolute right-3 top-3.5 text-gray-400"></i>
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all duration-300 font-medium flex items-center gap-2 whitespace-nowrap">
                    <i class="fas fa-search"></i>
                    Cari
                </button>
                @if($search)
                <a href="{{ route('laporan.keuangan') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-all duration-300 font-medium flex items-center gap-2 whitespace-nowrap">
                    <i class="fas fa-times"></i>
                    Reset
                </a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Penjual</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Nominal Transaksi</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Biaya Admin</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transaksiPenjual ?? [] as $transaksi)
                    <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-200">
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center shadow-md">
                                    <span class="text-white font-bold text-sm">
                                        {{ strtoupper(substr($transaksi['nama_penjual'] ?? 'N/A', 0, 2)) }}
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <p class="text-base font-semibold text-gray-800">{{ $transaksi['nama_penjual'] ?? 'Nama tidak tersedia' }}</p>
                                    <p class="text-sm text-gray-500">Penjual terdaftar</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-base font-bold text-gray-800">
                            Rp {{ number_format($transaksi['nominal'] ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 border border-blue-200">
                                Rp {{ number_format($transaksi['biaya_admin'] ?? 0, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-base text-gray-600">
                            {{ $transaksi['tanggal'] ?? date('d-m-Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i data-lucide="inbox" class="w-16 h-16 text-gray-300 mb-4"></i>
                                <p class="text-gray-500 text-lg">Belum ada transaksi yang terselesaikan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if(isset($transactions) && $transactions->count() > 0)
        <div class="px-8 py-6 border-t border-gray-100 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Menampilkan <span class="font-semibold">{{ $transactions->firstItem() }}</span> hingga 
                    <span class="font-semibold">{{ $transactions->lastItem() }}</span> dari 
                    <span class="font-semibold">{{ $transactions->total() }}</span> transaksi
                </div>
                <div class="flex items-center justify-end gap-2">
                    {{ $transactions->appends(request()->query())->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
        @endif
    </div>
   
<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Function to approve withdraw
    function approveWithdraw(withdrawId) {
        if (confirm('Apakah Anda yakin ingin menyetujui penarikan ini?')) {
            // Implementasi AJAX untuk approve withdraw
            // Contoh:
            // fetch(`/admin/withdraw/${withdrawId}/approve`, { method: 'POST' })
            //     .then(response => response.json())
            //     .then(data => {
            //         if (data.success) {
            //             location.reload();
            //         }
            //     });
            
            alert('Fitur approve withdraw akan segera diimplementasikan');
        }
    }

    // Auto refresh data setiap 30 detik
    setInterval(function() {
        // Implementasi auto refresh jika diperlukan
        console.log('Refreshing financial data...');
    }, 30000);

    // Add loading animation on buttons
    document.querySelectorAll('button').forEach(button => {
        button.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 100);
        });
    });
</script>
@endsection
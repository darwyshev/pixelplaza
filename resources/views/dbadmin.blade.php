<!-- resources/views/dashboard.blade.php -->
@extends('sidebar2')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="px-6 py-8 relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">
                        Selamat Datang, {{ Auth::guard('admin')->user()->name ?? 'Administrator' }}
                    </h1>
                    <p class="text-blue-100 text-lg mt-1">{{ date('l, d F Y') }}</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-16 h-16 bg-white bg-opacity-10 rounded-full flex items-center justify-center">
                        <i data-lucide="activity" class="w-8 h-8 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Pendapatan -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Pendapatan</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">
                        Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                    </h4>
                    <p class="text-green-600 text-sm mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+12.5%
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-white"></i>
                </div>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Pendapatan Bulan Ini</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">
                        Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}
                    </h4>
                    <p class="text-green-600 text-sm mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+8.2%
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5 text-white"></i>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Transaksi</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalTransactions ?? 0, 0, ',', '.') }}
                    </h4>
                    <p class="text-green-600 text-sm mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+15.3%
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="credit-card" class="w-5 h-5 text-white"></i>
                </div>
            </div>
        </div>

        <!-- Pengguna Aktif -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Pengguna Aktif</p>
                    <h4 class="text-2xl font-bold text-gray-800 mt-1">
                        {{ number_format($activeUsers ?? 0, 0, ',', '.') }}
                    </h4>
                    <p class="text-green-600 text-sm mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+22.1%
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-red-500 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Histori Pendapatan -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-chart-bar text-blue-600 mr-3"></i>
                    Histori Pendapatan
                </h3>
            </div>
            
            <div class="p-6">
                <!-- Chart Container -->
                <div class="h-80">
                    <canvas id="revenueChart"></canvas>
                </div>

                <!-- Revenue Summary -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                        <div class="text-xl font-bold text-blue-600">
                            Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="text-sm text-gray-600">Hari ini</div>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-xl">
                        <div class="text-xl font-bold text-purple-600">
                            Rp {{ number_format($weeklyRevenue ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="text-sm text-gray-600">Minggu ini</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aktivitas Terkini -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-history text-blue-600 mr-3"></i>
                    Aktivitas Terkini
                </h3>
            </div>
            
            <div class="p-0">
                <div class="max-h-96 overflow-y-auto">
                    @forelse($recentActivities ?? [] as $activity)
                    <div class="px-6 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                                <i class="{{ $activity['icon'] ?? 'fas fa-activity' }} text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $activity['title'] ?? 'Aktivitas tidak diketahui' }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $activity['description'] ?? 'Deskripsi tidak tersedia' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $activity['time'] ?? 'Waktu tidak diketahui' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-4">
                        <p class="text-center text-gray-500">Belum ada aktivitas terkini</p>
                    </div>
                    @endforelse
                </div>

                <!-- View All Button -->
                <div class="px-6 py-4 border-t border-gray-100">
                    <a href="{{ route('riwayat-aktivitas') }}" class="block w-full text-sm font-medium bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 text-center">
                        Lihat Semua Aktivitas
                    </a>
                </div>
            </div>
        </div>
    </div>

   

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Initialize Revenue Chart
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        const revenueChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels ?? []),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartData ?? []),
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(147, 51, 234, 0.8)',
                        'rgba(79, 70, 229, 0.8)',
                        'rgba(37, 99, 235, 0.8)',
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(56, 189, 248, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(147, 51, 234, 1)',
                        'rgba(79, 70, 229, 1)',
                        'rgba(37, 99, 235, 1)',
                        'rgba(99, 102, 241, 1)',
                        'rgba(56, 189, 248, 1)',
                        'rgba(34, 197, 94, 1)',
                    ],
                    borderWidth: 1,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }

    // Auto refresh aktivitas setiap 30 detik
    setInterval(function() {
        // Implementasi auto refresh jika diperlukan
        console.log('Refreshing activities...');
    }, 30000);
</script>
@endsection
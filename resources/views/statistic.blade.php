@extends('sidebar')

@section('title', 'PIXEL PLAZA - Statistik')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Auto-refresh halaman setiap 10 detik untuk update data real-time
    setTimeout(function() {
        location.reload();
    }, 10000);
</script>
<div class="space-y-6">
    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-2xl p-8 text-white">
        <h2 class="text-3xl font-bold mb-2"><i class="fas fa-chart-bar mr-4"></i>Ringkasan Statistik</h2>
        <p class="text-blue-100">Pantau performa Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-600 text-sm">Total Tampilan</p>
                    <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($totalViews, 0, ',', '.') }}</h4>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-eye text-white text-xl"></i>
                </div>
            </div>
            <p class="text-blue-600 text-sm"><i class="fas fa-arrow-up mr-1"></i>{{ $viewsGrowth > 0 ? '+' : '' }}{{ $viewsGrowth }}% bulan ini</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-600 text-sm">Total Pembeli</p>
                    <h4 class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($totalBuyers, 0, ',', '.') }}</h4>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
            <p class="text-green-600 text-sm"><i class="fas fa-arrow-up mr-1"></i>{{ $buyersGrowth > 0 ? '+' : '' }}{{ $buyersGrowth }}% bulan ini</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6"><i class="fas fa-eye text-blue-600 mr-3"></i>Tampilan per Bulan</h3>
            <div style="position: relative; height: 400px;">
                <canvas id="viewsChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="text-center p-3 bg-blue-50 rounded-xl">
                    <p class="text-sm text-gray-600">Bulan Tertinggi</p>
                    <p class="text-lg font-bold text-blue-600">{{ $highestMonthViews }}</p>
                </div>
                <div class="text-center p-3 bg-indigo-50 rounded-xl">
                    <p class="text-sm text-gray-600">Rata-rata</p>
                    <p class="text-lg font-bold text-indigo-600">{{ number_format($avgMonthlyViews, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6"><i class="fas fa-users text-green-600 mr-3"></i>Pembeli per Bulan</h3>
            <div style="position: relative; height: 400px;">
                <canvas id="buyersChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="text-center p-3 bg-green-50 rounded-xl">
                    <p class="text-sm text-gray-600">Bulan Terbaik</p>
                    <p class="text-lg font-bold text-green-600">{{ $highestMonthBuyers }}</p>
                </div>
                <div class="text-center p-3 bg-emerald-50 rounded-xl">
                    <p class="text-sm text-gray-600">Rata-rata</p>
                    <p class="text-lg font-bold text-emerald-600">{{ number_format($avgMonthlyBuyers, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-star text-yellow-500 mr-3"></i>Produk Tampilan Tertinggi</h3>
            @if($topProductByViews)
                <div class="bg-blue-50 rounded-xl p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="text-lg font-bold text-gray-800 mt-1">{{ $topProductByViews->judul_produk }}</p>
                    <div class="flex justify-between mt-3 text-sm text-gray-600">
                        <span><i class="fas fa-eye text-blue-600 mr-2"></i>{{ number_format($topProductByViews->views, 0, ',', '.') }}</span>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada data</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-shopping-cart text-green-600 mr-3"></i>Produk Penjualan Tertinggi</h3>
            @if($topProductBySales)
                <div class="bg-green-50 rounded-xl p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="text-lg font-bold text-gray-800 mt-1">{{ $topProductBySales->judul_produk }}</p>
                    <div class="flex justify-between mt-3 text-sm text-gray-600">
                        <span><i class="fas fa-shopping-bag text-green-600 mr-2"></i>{{ $topProductBySales->orders_count ?? 0 }} terjual</span>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada data</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-6"><i class="fas fa-lightbulb text-yellow-600 mr-3"></i>Wawasan Performa</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 bg-blue-50 rounded-xl border-l-4 border-blue-500">
                <h4 class="font-semibold text-blue-800 mb-2 text-sm"><i class="fas fa-chart-pie mr-2"></i>Tingkat Konversi</h4>
                <p class="text-2xl font-bold text-blue-600">{{ $conversionRate }}%</p>
                <p class="text-xs text-gray-600 mt-2">Tampilan ke pembeli</p>
            </div>
            <div class="p-4 bg-purple-50 rounded-xl border-l-4 border-purple-500">
                <h4 class="font-semibold text-purple-800 mb-2 text-sm"><i class="fas fa-coins mr-2"></i>Nilai Rata-rata Order</h4>
                <p class="text-2xl font-bold text-purple-600">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-600 mt-2">Per transaksi</p>
            </div>
            <div class="p-4 bg-green-50 rounded-xl border-l-4 border-green-500">
                <h4 class="font-semibold text-green-800 mb-2 text-sm"><i class="fas fa-mouse mr-2"></i>CTR</h4>
                <p class="text-2xl font-bold text-green-600">{{ $ctr }}%</p>
                <p class="text-xs text-gray-600 mt-2">Klik-ke-beli</p>
            </div>
            <div class="p-4 bg-orange-50 rounded-xl border-l-4 border-orange-500">
                <h4 class="font-semibold text-orange-800 mb-2 text-sm"><i class="fas fa-trending-up mr-2"></i>Pertumbuhan</h4>
                <p class="text-2xl font-bold text-orange-600">{{ $viewsGrowth > 0 ? '+' : '' }}{{ $viewsGrowth }}%</p>
                <p class="text-xs text-gray-600 mt-2">Bulan ini</p>
            </div>
        </div>
        <div class="mt-6 p-4 bg-indigo-50 rounded-xl">
            <p class="text-sm text-gray-700"><i class="fas fa-info-circle text-indigo-600 mr-2"></i><strong>Ringkasan:</strong> Anda memiliki <strong>{{ number_format($totalViews, 0, ',', '.') }} tampilan</strong> dengan <strong>{{ number_format($totalBuyers, 0, ',', '.') }} pembeli</strong>. Rata-rata bulanan: <strong>{{ number_format($avgMonthlyViews, 0, ',', '.') }} tampilan</strong> dan <strong>{{ number_format($avgMonthlyBuyers, 0, ',', '.') }} pembeli</strong>.</p>
        </div>
    </div>
</div>

<script>
    // Generate dynamic month labels untuk 12 bulan terakhir
    const today = new Date();
    const monthLabels = [];
    
    for (let i = 11; i >= 0; i--) {
        const date = new Date(today.getFullYear(), today.getMonth() - i, 1);
        const monthName = date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
        monthLabels.push(monthName);
    }
    
    const viewsData = {!! json_encode($viewsPerMonth) !!};
    const buyersData = {!! json_encode($buyersPerMonth) !!};

    // Chart Views per Bulan
    const viewsCtx = document.getElementById('viewsChart').getContext('2d');
    const viewsChart = new Chart(viewsCtx, {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Tampilan',
                data: viewsData,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 13 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(0, 0, 0, 0.5)',
                        font: { size: 12 }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(0, 0, 0, 0.5)',
                        font: { size: 12 }
                    }
                }
            }
        }
    });

    // Chart Pembeli per Bulan
    const buyersCtx = document.getElementById('buyersChart').getContext('2d');
    const buyersChart = new Chart(buyersCtx, {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Pembeli',
                data: buyersData,
                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                borderColor: 'rgba(34, 197, 94, 1)',
                borderWidth: 1,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 13 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(0, 0, 0, 0.5)',
                        font: { size: 12 }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(0, 0, 0, 0.5)',
                        font: { size: 12 }
                    }
                }
            }
        }
    });
</script>
@endsection
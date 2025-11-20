@extends('sidebar2')

@section('title', 'PIXEL PLAZA - Riwayat Aktivitas')
@section('page-title', 'Riwayat Aktivitas')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">Riwayat Aktivitas</h2>
            <p class="text-blue-100 text-lg">Lihat semua aktivitas transaksi penjualan Anda</p>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Transaksi -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Transaksi</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalTransaksi ?? 0 }}</p>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-bar text-2xl text-white"></i>
                </div>
            </div>
        </div>

        <!-- Transaksi Selesai -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Transaksi Selesai</p>
                    <p class="text-3xl font-bold mt-2">{{ $transaksiSelesai ?? 0 }}</p>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl text-white"></i>
                </div>
            </div>
        </div>

        <!-- Transaksi Pending -->
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Transaksi Pending</p>
                    <p class="text-3xl font-bold mt-2">{{ $transaksiPending ?? 0 }}</p>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-hourglass-half text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity List Section -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-history text-blue-600 mr-3"></i>
                    Riwayat Semua Aktivitas
                </h3>
                <form method="GET" action="{{ route('riwayat-aktivitas') }}" class="flex items-center space-x-3 flex-wrap">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Cari transaksi..." value="{{ request('search') }}" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    @if(request('search') || request('status'))
                    <a href="{{ route('riwayat-aktivitas') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-colors">
                        <i class="fas fa-times mr-2"></i>Reset
                    </a>
                    @endif
                </form>
            </div>

            <!-- Status Filter Buttons -->
            <div class="mt-4 flex items-center gap-3 flex-wrap">
                <span class="text-sm font-medium text-gray-700">Filter Status:</span>
                <a href="{{ route('riwayat-aktivitas', ['search' => request('search')]) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">
                    <i class="fas fa-list mr-2"></i>Semua
                </a>
                <a href="{{ route('riwayat-aktivitas', ['search' => request('search'), 'status' => 'paid']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ request('status') === 'paid' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-800 hover:bg-green-200' }}">
                    <i class="fas fa-check-circle mr-2"></i>Sukses
                </a>
                <a href="{{ route('riwayat-aktivitas', ['search' => request('search'), 'status' => 'pending']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ request('status') === 'pending' ? 'bg-yellow-600 text-white' : 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' }}">
                    <i class="fas fa-hourglass-half mr-2"></i>Pending
                </a>
                <a href="{{ route('riwayat-aktivitas', ['search' => request('search'), 'status' => 'failed']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ request('status') === 'failed' ? 'bg-red-600 text-white' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                    <i class="fas fa-times-circle mr-2"></i>Gagal
                </a>
            </div>
        </div>

        <!-- Activity List -->
        <div class="divide-y divide-gray-200">
            @forelse($activities as $activity)
            <div class="p-6 hover:bg-gray-50 transition-colors cursor-pointer border-l-4 border-transparent hover:border-blue-600" onclick="viewActivityDetail('{{ $activity->id }}')">
                <div class="flex items-start justify-between flex-wrap gap-4">
                    <!-- Left Section -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-4">
                            <!-- Icon & Status -->
                            <div class="flex-shrink-0">
                                @if($activity->payment_status === 'paid')
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                    </div>
                                @elseif($activity->payment_status === 'pending')
                                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-hourglass-half text-yellow-600 text-xl"></i>
                                    </div>
                                @elseif($activity->payment_status === 'failed')
                                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                    </div>
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-question-circle text-gray-600 text-xl"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Activity Details -->
                            <div class="flex-1">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    <h4 class="font-semibold text-gray-800">Order ID: {{ $activity->order_id }}</h4>
                                    <span class="text-xs text-gray-500">{{ $activity->created_at->format('d M Y H:i') }} WIB</span>
                                </div>
                                @if($activity->product && $activity->product->user)
                                <p class="text-sm text-blue-600 font-medium mt-1">
                                    <i class="fas fa-store mr-1"></i>{{ $activity->product->user->name }}
                                </p>
                                @endif
                                <p class="text-sm text-gray-600 mt-1">
                                    <i class="fas fa-user mr-1"></i>{{ $activity->customer_name }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-box mr-1"></i>{{ $activity->product->judul_produk ?? 'Produk N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="flex flex-col items-end gap-2 flex-shrink-0">
                        <div class="text-lg font-bold text-gray-900">
                            Rp {{ number_format((int)$activity->total_amount, 0, ',', '.') }}
                        </div>
                        @if($activity->payment_status === 'paid')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Selesai
                            </span>
                        @elseif($activity->payment_status === 'pending')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-hourglass-half mr-1"></i>Pending
                            </span>
                        @elseif($activity->payment_status === 'failed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Gagal
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                {{ ucfirst($activity->payment_status) }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="p-12 text-center text-gray-500">
                <i class="fas fa-inbox text-5xl mb-4 block opacity-50"></i>
                <p class="text-lg">Belum ada aktivitas transaksi</p>
                <p class="text-sm mt-2">Mulai berjualan untuk melihat aktivitas di sini</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($activities->count() > 0)
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $activities->firstItem() ?? 0 }}</span> hingga <span class="font-medium">{{ $activities->lastItem() ?? 0 }}</span> dari <span class="font-medium">{{ $activities->total() }}</span> hasil
                </div>
                <div class="flex items-center justify-end">
                    {{ $activities->appends(request()->query())->links('pagination::simple-bootstrap-4') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Activity Detail Modal -->
<div id="activityModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-2xl mx-4 transform transition-all duration-300 scale-95">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-receipt text-blue-600 mr-3"></i>
                Detail Aktivitas
            </h3>
            <button onclick="closeActivityModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="modalContent" class="space-y-4">
            <!-- Content akan dimuat via JavaScript -->
        </div>

        <div class="mt-6 flex gap-3">
            <button onclick="closeActivityModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-colors">
                Tutup
            </button>
            <button id="downloadInvoiceBtn" onclick="downloadInvoice()" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors hidden">
                <i class="fas fa-download mr-2"></i>Download Invoice
            </button>
        </div>
    </div>
</div>

<script>
    let currentActivityId = null;

    function viewActivityDetail(activityId) {
        currentActivityId = activityId;
        
        // Fetch activity details via AJAX
        fetch(`/api/activity/${activityId}`)
            .then(response => response.json())
            .then(data => {
                const modalContent = document.getElementById('modalContent');
                const downloadBtn = document.getElementById('downloadInvoiceBtn');
                
                modalContent.innerHTML = `
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-sm text-gray-600 font-medium">Order ID</label>
                            <p class="text-lg font-semibold text-gray-900">${data.order_id}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-sm text-gray-600 font-medium">Status</label>
                            <p class="text-lg font-semibold">
                                ${getStatusBadge(data.payment_status)}
                            </p>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600 font-medium">Nama Pelanggan</label>
                            <p class="text-lg text-gray-900">${data.customer_name}</p>
                        </div>
                        <div class="col-span-2">
                            <label class="text-sm text-gray-600 font-medium">Email Pelanggan</label>
                            <p class="text-lg text-gray-900">${data.customer_email}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-sm text-gray-600 font-medium">Produk</label>
                            <p class="text-lg text-gray-900">${data.product_name}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-sm text-gray-600 font-medium">Kuantitas</label>
                            <p class="text-lg text-gray-900">${data.quantity || 1}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-sm text-gray-600 font-medium">Tanggal Transaksi</label>
                            <p class="text-lg text-gray-900">${data.created_at}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-sm text-gray-600 font-medium">Total Pembayaran</label>
                            <p class="text-2xl font-bold text-green-600">Rp ${data.total_amount}</p>
                        </div>
                    </div>
                `;

                // Show/hide download button based on status
                if (data.payment_status === 'paid') {
                    downloadBtn.classList.remove('hidden');
                } else {
                    downloadBtn.classList.add('hidden');
                }

                document.getElementById('activityModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memuat detail aktivitas');
            });
    }

    function closeActivityModal() {
        document.getElementById('activityModal').classList.add('hidden');
        currentActivityId = null;
    }

    function downloadInvoice() {
        if (currentActivityId) {
            window.location.href = `/invoice/download/${currentActivityId}`;
        }
    }

    function getStatusBadge(status) {
        const badges = {
            'paid': '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Selesai</span>',
            'pending': '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800"><i class="fas fa-hourglass-half mr-1"></i>Pending</span>',
            'failed': '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800"><i class="fas fa-times-circle mr-1"></i>Gagal</span>',
            'cancelled': '<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800"><i class="fas fa-ban mr-1"></i>Dibatalkan</span>'
        };
        return badges[status] || `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">${status}</span>`;
    }

    // Close modal when clicking outside
    document.getElementById('activityModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeActivityModal();
        }
    });
</script>
@endsection

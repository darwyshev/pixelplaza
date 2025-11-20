@extends('sidebar2')

@section('title', 'Manajemen Penarikan')
@section('page-title', 'Manajemen Penarikan Saldo')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-purple-800 rounded-xl shadow-lg">
        <div class="px-8 py-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Manajemen Penarikan Saldo</h1>
                    <p class="text-blue-100 text-lg">Kelola permintaan penarikan saldo dari penjual</p>
                </div>
                <div class="hidden md:block">
                    <div class="w-20 h-20 bg-white bg-opacity-15 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <i data-lucide="credit-card" class="w-10 h-10 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Pending</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $statistics['pending'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Menunggu persetujuan</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="clock" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Disetujui</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $statistics['approved'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Sudah ditransfer</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="check-circle" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Ditolak</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $statistics['rejected'] ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Permintaan ditolak</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="x-circle" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Total Pending</p>
                    <p class="text-3xl font-bold text-gray-800">
                        Rp {{ number_format((float)($statistics['total_pending_amount'] ?? 0), 0, ',', '.') }}
                    </p>
                    <p class="text-sm text-gray-500 mt-2">Nilai total pending</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="wallet" class="w-8 h-8 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-purple-50">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Penarikan</h2>
                    <p class="text-gray-600 mt-1">Kelola semua permintaan penarikan saldo</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="list" class="w-6 h-6 text-white"></i>
                </div>
            </div>

            <!-- Filter dan Search -->
            <form method="GET" action="{{ route('admin.withdrawal-management') }}" class="flex items-center gap-3">
                <!-- Status Filter -->
                <select name="status" class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari nama penjual atau email..." 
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
                <a href="{{ route('admin.withdrawal-management') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-all duration-300 font-medium flex items-center gap-2 whitespace-nowrap">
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
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Jumlah</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Bank</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($withdrawals as $withdrawal)
                        @php
                            $bankDetails = json_decode($withdrawal->bank_details, true);
                        @endphp
                        <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-200">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center shadow-md">
                                        <span class="text-white font-bold text-sm">
                                            {{ strtoupper(substr($withdrawal->user->name ?? 'N/A', 0, 2)) }}
                                        </span>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-base font-semibold text-gray-800">{{ $withdrawal->user->name ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">{{ $withdrawal->user->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <p class="text-lg font-bold text-gray-900">
                                    Rp {{ number_format((float)$withdrawal->amount, 0, ',', '.') }}
                                </p>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-800">{{ $bankDetails['bank_name'] ?? 'N/A' }}</p>
                                    <p class="text-gray-500">{{ $bankDetails['account_number'] ?? 'N/A' }}</p>
                                    <p class="text-gray-500 text-xs">{{ $bankDetails['account_holder'] ?? 'N/A' }}</p>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold
                                    @if($withdrawal->status === 'pending')
                                        bg-yellow-100 text-yellow-800 border border-yellow-200
                                    @elseif($withdrawal->status === 'approved')
                                        bg-green-100 text-green-800 border border-green-200
                                    @else
                                        bg-red-100 text-red-800 border border-red-200
                                    @endif
                                ">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-base text-gray-600">
                                {{ $withdrawal->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                @if($withdrawal->status === 'pending')
                                    <div class="flex items-center gap-2">
                                        <!-- Approve Button -->
                                        <form action="{{ route('admin.withdrawal.approve', $withdrawal->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors text-sm font-medium" onclick="return confirm('Setujui penarikan ini?')">
                                                Setujui
                                            </button>
                                        </form>

                                        <!-- Reject Button -->
                                        <button type="button" onclick="openRejectModal({{ $withdrawal->id }})" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm font-medium">
                                            Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="text-gray-500 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="inbox" class="w-16 h-16 text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg">Tidak ada permintaan penarikan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($withdrawals->count() > 0)
        <div class="px-8 py-6 border-t border-gray-100 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Menampilkan <span class="font-semibold">{{ $withdrawals->firstItem() }}</span> hingga 
                    <span class="font-semibold">{{ $withdrawals->lastItem() }}</span> dari 
                    <span class="font-semibold">{{ $withdrawals->total() }}</span> penarikan
                </div>
                <div class="flex items-center justify-end gap-2">
                    {{ $withdrawals->appends(request()->query())->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Tolak Penarikan</h3>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Alasan Penolakan:</label>
                    <textarea name="reason" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan alasan penolakan..." required></textarea>
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openRejectModal(withdrawalId) {
        document.getElementById('rejectModal').classList.remove('hidden');
        document.getElementById('rejectForm').action = `/admin/withdrawal/${withdrawalId}/reject`;
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('rejectModal');
        if (event.target === modal) {
            closeRejectModal();
        }
    });

    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection

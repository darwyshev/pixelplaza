@extends('sidebar2'){{-- resources/views/withdrawpenjual.blade.php --}}


@section('title', 'Withdraw Penjual')
@section('page-title', 'Withdraw Penjual')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
  <div class="bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 rounded-xl shadow-lg">
    <div class="px-8 py-10">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Withdraw Penjual</h1>
                <p class="text-indigo-100 text-lg">Kelola pengajuan withdraw dari email penjual</p>
            </div>
            <div class="hidden md:block">
                <div class="w-20 h-20 bg-white bg-opacity-15 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                    <i data-lucide="mail-check" class="w-10 h-10 text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>


    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Email Pending</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $emailPending ?? 5 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Menunggu review</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="mail" class="w-7 h-7 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Disetujui Hari Ini</p>
                    <p class="text-3xl font-bold text-green-600">{{ $approvedToday ?? 2 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Withdraw diproses</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="check-circle" class="w-7 h-7 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Total Withdraw Bulan Ini</p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($totalWithdrawBulanIni ?? 15500000, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-500 mt-2">Dana keluar</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="trending-down" class="w-7 h-7 text-white"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-2 uppercase tracking-wide">Ditolak</p>
                    <p class="text-3xl font-bold text-red-600">{{ $rejected ?? 1 }}</p>
                    <p class="text-sm text-gray-500 mt-2">Pengajuan ditolak</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i data-lucide="x-circle" class="w-7 h-7 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Pencarian dan Filter Email --}}
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1">
                <label for="email_search" class="block text-sm font-medium text-gray-700 mb-2">Cari Email Penjual</label>
                <input type="email" id="email_search" placeholder="masukkan@email.com" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
            </div>
            <div class="w-full md:w-48">
                <label for="status_filter" class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                <select id="status_filter" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Disetujui</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>
            <button onclick="searchEmails()" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-green-600 text-white font-semibold rounded-lg hover:from-emerald-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                <i data-lucide="search" class="w-5 h-5 inline mr-2"></i>
                Cari
            </button>
            <button onclick="checkNewEmails()" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                <i data-lucide="refresh-cw" class="w-5 h-5 inline mr-2"></i>
                Refresh
            </button>
        </div>
    </div>

    {{-- Daftar Pengajuan Withdraw dari Email --}}
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-green-50">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Pengajuan Withdraw via Email</h2>
                    <p class="text-gray-600 mt-1">Kelola pengajuan withdraw yang diterima melalui email</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="inbox" class="w-6 h-6 text-white"></i>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Penjual</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Nominal</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Bank/E-Wallet</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Tanggal Email</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($withdrawEmails ?? [] as $email)
                    <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-green-50 transition-all duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-green-500 rounded-full flex items-center justify-center shadow-md">
                                    <span class="text-white font-bold text-sm">
                                        {{ strtoupper(substr($email['nama_penjual'] ?? 'N/A', 0, 2)) }}
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-800">{{ $email['nama_penjual'] ?? 'Nama tidak tersedia' }}</p>
                                    <p class="text-xs text-gray-500">ID: {{ $email['id_penjual'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $email['email'] ?? 'email@example.com' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">
                            Rp {{ number_format($email['nominal'] ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <div class="flex flex-col">
                                <span class="font-medium">{{ $email['bank'] ?? 'BCA' }}</span>
                                <span class="text-xs text-gray-500">{{ $email['nomor_rekening'] ?? '1234567890' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $email['tanggal_email'] ?? date('d-m-Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $status = $email['status'] ?? 'pending';
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'approved' => 'bg-green-100 text-green-800 border-green-200',
                                    'rejected' => 'bg-red-100 text-red-800 border-red-200'
                                ];
                                $statusLabels = [
                                    'pending' => 'Pending',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak'
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusColors[$status] }}">
                                {{ $statusLabels[$status] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex space-x-2">
                                @if(($email['status'] ?? 'pending') === 'pending')
                                    <button onclick="viewEmailDetail('{{ $email['id'] ?? 1 }}')" 
                                            class="px-3 py-2 bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg hover:bg-blue-200 transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4 inline mr-1"></i>
                                        Lihat
                                    </button>
                                    <button onclick="approveWithdraw('{{ $email['id'] ?? 1 }}')" 
                                            class="px-3 py-2 bg-green-100 text-green-700 text-xs font-semibold rounded-lg hover:bg-green-200 transition-colors">
                                        <i data-lucide="check" class="w-4 h-4 inline mr-1"></i>
                                        Setuju
                                    </button>
                                    <button onclick="rejectWithdraw('{{ $email['id'] ?? 1 }}')" 
                                            class="px-3 py-2 bg-red-100 text-red-700 text-xs font-semibold rounded-lg hover:bg-red-200 transition-colors">
                                        <i data-lucide="x" class="w-4 h-4 inline mr-1"></i>
                                        Tolak
                                    </button>
                                @else
                                    <button onclick="viewEmailDetail('{{ $email['id'] ?? 1 }}')" 
                                            class="px-3 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200 transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4 inline mr-1"></i>
                                        Lihat Detail
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    {{-- Default data when no email withdrawals --}}
                    <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-green-50 transition-all duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-green-500 rounded-full flex items-center justify-center shadow-md">
                                    <span class="text-white font-bold text-sm">TA</span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-800">Toko Anita</p>
                                    <p class="text-xs text-gray-500">ID: P001</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">anita.toko@gmail.com</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">Rp 2.500.000</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <div class="flex flex-col">
                                <span class="font-medium">BCA</span>
                                <span class="text-xs text-gray-500">1234567890</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">18-09-2025 09:30</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border bg-yellow-100 text-yellow-800 border-yellow-200">
                                Pending
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button onclick="viewEmailDetail('1')" class="px-3 py-2 bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg hover:bg-blue-200 transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4 inline mr-1"></i>
                                    Lihat
                                </button>
                                <button onclick="approveWithdraw('1')" class="px-3 py-2 bg-green-100 text-green-700 text-xs font-semibold rounded-lg hover:bg-green-200 transition-colors">
                                    <i data-lucide="check" class="w-4 h-4 inline mr-1"></i>
                                    Setuju
                                </button>
                                <button onclick="rejectWithdraw('1')" class="px-3 py-2 bg-red-100 text-red-700 text-xs font-semibold rounded-lg hover:bg-red-200 transition-colors">
                                    <i data-lucide="x" class="w-4 h-4 inline mr-1"></i>
                                    Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-green-50 transition-all duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center shadow-md">
                                    <span class="text-white font-bold text-sm">BM</span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-800">Budi Mart</p>
                                    <p class="text-xs text-gray-500">ID: P002</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">budi.mart@yahoo.com</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">Rp 1.750.000</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <div class="flex flex-col">
                                <span class="font-medium">Mandiri</span>
                                <span class="text-xs text-gray-500">0987654321</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">17-09-2025 14:15</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border bg-green-100 text-green-800 border-green-200">
                                Disetujui
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button onclick="viewEmailDetail('2')" class="px-3 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4 inline mr-1"></i>
                                Lihat Detail
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gradient-to-r hover:from-emerald-50 hover:to-green-50 transition-all duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-red-500 rounded-full flex items-center justify-center shadow-md">
                                    <span class="text-white font-bold text-sm">CS</span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-800">Citra Shop</p>
                                    <p class="text-xs text-gray-500">ID: P003</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">citra.shop@outlook.com</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">Rp 3.200.000</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <div class="flex flex-col">
                                <span class="font-medium">Dana</span>
                                <span class="text-xs text-gray-500">081234567890</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">16-09-2025 11:45</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border bg-yellow-100 text-yellow-800 border-yellow-200">
                                Pending
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button onclick="viewEmailDetail('3')" class="px-3 py-2 bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg hover:bg-blue-200 transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4 inline mr-1"></i>
                                    Lihat
                                </button>
                                <button onclick="approveWithdraw('3')" class="px-3 py-2 bg-green-100 text-green-700 text-xs font-semibold rounded-lg hover:bg-green-200 transition-colors">
                                    <i data-lucide="check" class="w-4 h-4 inline mr-1"></i>
                                    Setuju
                                </button>
                                <button onclick="rejectWithdraw('3')" class="px-3 py-2 bg-red-100 text-red-700 text-xs font-semibold rounded-lg hover:bg-red-200 transition-colors">
                                    <i data-lucide="x" class="w-4 h-4 inline mr-1"></i>
                                    Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal untuk Detail Email --}}
<div id="emailDetailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-emerald-500 to-green-600">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-semibold text-white">Detail Email Withdraw</h3>
                <button onclick="closeEmailModal()" class="text-white hover:text-gray-200 transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div id="emailDetailContent">
                {{-- Content will be loaded here --}}
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Function to search emails
    function searchEmails() {
        const email = document.getElementById('email_search').value;
        const status = document.getElementById('status_filter').value;
        
        console.log('Searching emails:', { email, status });
        
        // Implementasi AJAX untuk pencarian
        // fetch('/admin/withdraw/search', {
        //     method: 'POST',
        //     headers: {
        //         'Content-Type': 'application/json',
        //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        //     },
        //     body: JSON.stringify({ email, status })
        // })
        // .then(response => response.json())
        // .then(data => {
        //     // Update table content
        // });
        
        alert('Fitur pencarian email akan segera diimplementasikan');
    }

    // Function to check new emails
    function checkNewEmails() {
        console.log('Checking for new withdrawal emails...');
        
        // Implementasi check email server
        // fetch('/admin/withdraw/check-emails', { method: 'POST' })
        // .then(response => response.json())
        // .then(data => {
        //     if (data.newEmails > 0) {
        //         alert(`Ditemukan ${data.newEmails} email withdraw baru!`);
        //         location.reload();
        //     } else {
        //         alert('Tidak ada email withdraw baru');
        //     }
        // });
        
        alert('Mengecek email baru... (Fitur akan segera diimplementasikan)');
    }

    // Function to view email detail
    function viewEmailDetail(emailId) {
        // Implementasi untuk menampilkan detail email
        const modalContent = `
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Nama Penjual</label>
                        <p class="text-lg font-semibold text-gray-800">Toko Anita</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Email</label>
                        <p class="text-lg text-gray-800">anita.toko@gmail.com</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Nominal Withdraw</label>
                        <p class="text-lg font-bold text-emerald-600">Rp 2.500.000</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Bank/E-Wallet</label>
                        <p class="text-lg text-gray-800">BCA - 1234567890</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Tanggal Email</label>
                        <p class="text-lg text-gray-800">18 September 2025, 09:30</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Status</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800 border border-yellow-200">
                            Pending
                        </span>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Isi Email</label>
                    <div class="mt-2 p-4 bg-gray-50 rounded-lg border">
                        <p class="text-gray-700">Kepada Admin yang terhormat,</p>
                        <br>
                        <p class="text-gray-700">Saya ingin mengajukan withdraw dana penjualan sebesar Rp 2.500.000. Mohon transfer ke rekening BCA atas nama Anita dengan nomor rekening 1234567890.</p>
                        <br>
                        <p class="text-gray-700">Terima kasih atas perhatiannya.</p>
                        <br>
                        <p class="text-gray-700">Hormat saya,<br>Anita - Toko Anita</p>
                    </div>
                </div>
                <div class="flex space-x-3 pt-4 border-t">
                    <button onclick="approveWithdraw('${emailId}')" class="flex-1 px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200">
                        <i data-lucide="check" class="w-5 h-5 inline mr-2"></i>
                        Setujui Withdraw
                    </button>
                    <button onclick="rejectWithdraw('${emailId}')" class="flex-1 px-4 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white font-semibold rounded-lg hover:from-red-600 hover:to-pink-700 transition-all duration-200">
                        <i data-lucide="x" class="w-5 h-5 inline mr-2"></i>
                        Tolak Withdraw
                    </button>
                </div>
            </div>
        `;
        
        document.getElementById('emailDetailContent').innerHTML = modalContent;
        document.getElementById('emailDetailModal').classList.remove('hidden');
        
        // Reinitialize Lucide icons in modal
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // Function to close email modal
    function closeEmailModal() {
        document.getElementById('emailDetailModal').classList.add('hidden');
    }

    // Function to approve withdraw
    function approveWithdraw(emailId) {
        if (confirm('Apakah Anda yakin ingin menyetujui withdraw ini? Dana akan segera ditransfer ke rekening penjual.')) {
            // Implementasi AJAX untuk approve withdraw
            console.log('Approving withdraw for email ID:', emailId);
            
            // fetch(`/admin/withdraw/approve/${emailId}`, {
            //     method: 'POST',
            //     headers: {
            //         'Content-Type': 'application/json',
            //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            //     }
            // })
            // .then(response => response.json())
            // .then(data => {
            //     if (data.success) {
            //         alert('Withdraw berhasil disetujui!');
            //         location.reload();
            //     } else {
            //         alert('Gagal menyetujui withdraw: ' + data.message);
            //     }
            // })
            // .catch(error => {
            //     console.error('Error:', error);
            //     alert('Terjadi kesalahan saat memproses withdraw');
            // });
            
            alert('Withdraw berhasil disetujui! Email konfirmasi akan dikirim ke penjual.');
            closeEmailModal();
            // Simulasi update status
            setTimeout(() => location.reload(), 1000);
        }
    }

    // Function to reject withdraw
    function rejectWithdraw(emailId) {
        const reason = prompt('Masukkan alasan penolakan withdraw:');
        if (reason && reason.trim() !== '') {
            // Implementasi AJAX untuk reject withdraw
            console.log('Rejecting withdraw for email ID:', emailId, 'Reason:', reason);
            
            // fetch(`/admin/withdraw/reject/${emailId}`, {
            //     method: 'POST',
            //     headers: {
            //         'Content-Type': 'application/json',
            //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            //     },
            //     body: JSON.stringify({ reason: reason })
            // })
            // .then(response => response.json())
            // .then(data => {
            //     if (data.success) {
            //         alert('Withdraw berhasil ditolak!');
            //         location.reload();
            //     } else {
            //         alert('Gagal menolak withdraw: ' + data.message);
            //     }
            // })
            // .catch(error => {
            //     console.error('Error:', error);
            //     alert('Terjadi kesalahan saat memproses withdraw');
            // });
            
            alert(`Withdraw berhasil ditolak dengan alasan: "${reason}". Email pemberitahuan akan dikirim ke penjual.`);
            closeEmailModal();
            // Simulasi update status
            setTimeout(() => location.reload(), 1000);
        } else if (reason !== null) {
            alert('Alasan penolakan harus diisi!');
        }
    }

    // Auto refresh data setiap 2 menit untuk check email baru
    setInterval(function() {
        console.log('Auto checking for new withdrawal emails...');
        // Implementasi auto check email jika diperlukan
        // fetch('/admin/withdraw/auto-check', { method: 'GET' })
        // .then(response => response.json())
        // .then(data => {
        //     if (data.newEmails > 0) {
        //         // Update notification badge atau reload halaman
        //         console.log(`Found ${data.newEmails} new withdrawal emails`);
        //     }
        // });
    }, 120000); // 2 menit

    // Add loading animation on buttons
    document.querySelectorAll('button').forEach(button => {
        button.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 100);
        });
    });

    // Close modal when clicking outside
    document.getElementById('emailDetailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEmailModal();
        }
    });

    // Keyboard shortcut untuk close modal (ESC key)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEmailModal();
        }
    });

    // Search on Enter key press
    document.getElementById('email_search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchEmails();
        }
    });

    // Auto-format email input
    document.getElementById('email_search').addEventListener('blur', function(e) {
        const email = e.target.value.trim();
        if (email && !email.includes('@')) {
            // Optional: auto-suggest common email domains
            // e.target.value = email + '@gmail.com';
        }
    });

    // Show notification for new emails (simulasi)
    function showNotification(message, type = 'info') {
        // Implementasi notifikasi toast
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full`;
        
        if (type === 'success') {
            notification.classList.add('bg-green-500', 'text-white');
        } else if (type === 'error') {
            notification.classList.add('bg-red-500', 'text-white');
        } else {
            notification.classList.add('bg-blue-500', 'text-white');
        }
        
        notification.innerHTML = `
            <div class="flex items-center">
                <i data-lucide="bell" class="w-5 h-5 mr-2"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
        
        // Reinitialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // Example usage of notification (uncomment to test)
    // setTimeout(() => {
    //     showNotification('3 email withdraw baru diterima!', 'info');
    // }, 3000);

</script>
@endsection
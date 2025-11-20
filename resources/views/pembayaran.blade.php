@extends('sidebar')

@section('title', 'PIXEL PLAZA - Payment & Withdrawal')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">Pusat Pembayaran</h2>
            <p class="text-green-100 text-lg">Kelola saldo dan penarikan Anda</p>
        </div>
    </div>

    <!-- Balance & Quick Actions -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-lg">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
            <p class="text-red-700">{{ session('error') }}</p>
        </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Current Balance -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-wallet text-green-600 mr-3"></i>
                    Saldo Penjual
                </h3>
                <button id="toggleBalance" class="p-2 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    <i id="eyeIcon" class="fas fa-eye text-gray-600"></i>
                </button>
            </div>
            
            <div class="text-center py-8">
                <div class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                    <i class="fas fa-coins text-white text-3xl"></i>
                </div>
                <h4 id="balanceAmount" class="text-4xl font-bold text-gray-800 mb-2">Rp {{ number_format($saldoTersedia ?? 0, 0, ',', '.') }}</h4>
                <p class="text-gray-600">Tersedia untuk ditarik</p>
                
                <div class="grid grid-cols-2 gap-3 mt-6">
                    <div class="bg-green-50 rounded-xl p-4">
                        <h5 class="font-semibold text-gray-700 mb-1 text-xs">Pendapatan Bulan Ini</h5>
                        <p id="monthlyEarning" class="text-lg font-bold text-green-600">Rp {{ number_format($monthlyEarning ?? 0, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-yellow-50 rounded-xl p-4">
                        <h5 class="font-semibold text-gray-700 mb-1 text-xs">Pending Withdrawal</h5>
                        <p id="pendingWithdrawalAmount" class="text-lg font-bold text-yellow-600">Rp {{ number_format($pendingWithdrawalAmount ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Withdrawal -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-paper-plane text-blue-600 mr-3"></i>
                Tarik Cepat
            </h3>
            
            <form id="withdrawForm" class="space-y-4" method="POST" action="{{ route('pembayaran.withdraw') }}">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nominal</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-500">Rp</span>
                        <input type="text" id="withdrawAmount" name="amount" class="w-full pl-8 pr-4 py-3 border @error('amount') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0" required>
                    </div>
                    @error('amount')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bank</label>
                    <input type="text" name="bank_name" class="w-full px-4 py-3 border @error('bank_name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Contoh: BCA, Mandiri, BNI" required>
                    @error('bank_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Rekening</label>
                    <input type="text" name="account_number" class="w-full px-4 py-3 border @error('account_number') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Contoh: 1234567890" required>
                    @error('account_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik Rekening</label>
                    <input type="text" name="account_holder" class="w-full px-4 py-3 border @error('account_holder') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Nama pemilik rekening" required>
                    @error('account_holder')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Konfirmasi</label>
                    <input type="email" name="confirmation_email" value="{{ auth()->user()->email ?? '' }}" class="w-full px-4 py-3 border @error('confirmation_email') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Email untuk konfirmasi" required>
                    @error('confirmation_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-2 gap-2 mt-4">
                    <button type="button" onclick="setAmount(50000)" class="py-2 px-3 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">50K</button>
                    <button type="button" onclick="setAmount(100000)" class="py-2 px-3 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">100K</button>
                    <button type="button" onclick="setAmount(200000)" class="py-2 px-3 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">200K</button>
                    <button type="button" onclick="setAmount(500000)" class="py-2 px-3 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors">500K</button>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Ajukan Penarikan
                </button>
            </form>
        </div>
    </div>

   

    <!-- Withdrawal History -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-history text-blue-600 mr-3"></i>
                Riwayat Penarikan
            </h3>
            <div class="flex space-x-2">
                <button class="px-4 py-2 text-sm bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-colors">Semua</button>
                <button class="px-4 py-2 text-sm bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors">Bulan Ini</button>
                <button class="px-4 py-2 text-sm bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors">Tahun Ini</button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Nominal</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Referensi</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if(isset($withdrawals) && count($withdrawals) > 0)
                        @foreach($withdrawals as $w)
                            @php
                                $bankDetails = json_decode($w->bank_details, true);
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="py-4 px-4">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $w->created_at->format('d M, Y') ?? date('d M, Y') }}</p>
                                        <p class="text-sm text-gray-600">{{ $w->created_at->format('H:i') ?? '' }} WIB</p>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <p class="font-semibold text-gray-800">Rp {{ number_format((float)$w->amount, 0, ',', '.') }}</p>
                                </td>
                                <td class="py-4 px-4">
                                    @php
                                        $status = $w->status;
                                        $badge = 'bg-yellow-100 text-yellow-800';
                                        $label = 'Pending';
                                        
                                        if($status === 'approved') { 
                                            $badge = 'bg-green-100 text-green-800'; 
                                            $label = 'Disetujui'; 
                                        }
                                        if($status === 'rejected') { 
                                            $badge = 'bg-red-100 text-red-800'; 
                                            $label = 'Ditolak'; 
                                        }
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $badge }}">
                                        {{ $label }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <p class="text-sm text-gray-600 font-mono">#WD-{{ $w->id }}</p>
                                </td>
                                <td class="py-4 px-4">
                                    <button type="button" onclick="openDetailModal({{ json_encode(['id' => $w->id, 'amount' => $w->amount, 'status' => $w->status, 'bank_details' => $bankDetails, 'created_at' => $w->created_at, 'approved_at' => $w->approved_at, 'rejection_reason' => $w->rejection_reason]) }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        <i class="fas fa-eye mr-1"></i>Lihat
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="hover:bg-gray-50">
                            <td class="py-4 px-4" colspan="5">
                                <p class="text-gray-500">Belum ada riwayat penarikan</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">Menampilkan {{ isset($withdrawals) && $withdrawals->count() > 0 ? $withdrawals->firstItem() . '-' . $withdrawals->lastItem() . ' dari ' . $withdrawals->total() : '0' }} penarikan</p>
            <div class="flex space-x-2">
                @if(isset($withdrawals) && $withdrawals->hasPages())
                    @if($withdrawals->onFirstPage())
                        <button disabled class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">Sebelumnya</button>
                    @else
                        <a href="{{ $withdrawals->previousPageUrl() }}" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">Sebelumnya</a>
                    @endif

                    <div class="flex items-center space-x-1">
                        <span class="px-3 py-2 text-sm bg-blue-600 text-white rounded-lg">{{ $withdrawals->currentPage() }}</span>
                        <span class="px-3 py-2 text-sm border border-gray-300 rounded-lg">{{ $withdrawals->lastPage() }}</span>
                    </div>

                    @if($withdrawals->hasMorePages())
                        <a href="{{ $withdrawals->nextPageUrl() }}" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">Selanjutnya</a>
                    @else
                        <button disabled class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">Selanjutnya</button>
                    @endif
                @else
                    <button disabled class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">Sebelumnya</button>
                    <button disabled class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">1</button>
                    <button disabled class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">2</button>
                    <button disabled class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100">Selanjutnya</button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" style="display: none;">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold" id="detailId"></h2>
            <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700">
                <span class="text-2xl">&times;</span>
            </button>
        </div>
        
        <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-center">
                <span class="font-semibold">Nominal:</span>
                <span class="text-lg font-bold text-green-600" id="detailAmount"></span>
            </div>
            <div class="flex justify-between items-center mt-2">
                <span class="font-semibold">Status:</span>
                <span id="detailStatus" class="px-3 py-1 rounded-full text-white text-sm"></span>
            </div>
        </div>
        
        <div class="mb-4">
            <h3 class="font-semibold mb-3 text-gray-700">Detail Bank</h3>
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div>
                    <span class="text-gray-600">Nama Bank:</span>
                    <p class="font-semibold" id="detailBankName"></p>
                </div>
                <div>
                    <span class="text-gray-600">No. Rekening:</span>
                    <p class="font-semibold" id="detailAccountNumber"></p>
                </div>
                <div class="col-span-2">
                    <span class="text-gray-600">Nama Pemilik:</span>
                    <p class="font-semibold" id="detailAccountHolder"></p>
                </div>
            </div>
        </div>
        
        <div class="mb-4">
            <span class="text-gray-600 text-sm">Tanggal Pengajuan:</span>
            <p class="font-semibold" id="detailDate"></p>
        </div>
        
        <div id="approvedDateRow" class="mb-4" style="display: none;">
            <span class="text-gray-600 text-sm">Tanggal Disetujui:</span>
            <p class="font-semibold text-green-600" id="detailApprovedDate"></p>
        </div>
        
        <div id="rejectionReasonRow" class="mb-4" style="display: none;">
            <span class="text-gray-600 text-sm">Alasan Penolakan:</span>
            <p class="font-semibold text-red-600" id="detailRejectionReason"></p>
        </div>
        
        <div class="flex justify-end">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButton = document.getElementById('toggleBalance');
    const eyeIcon = document.getElementById('eyeIcon');
    const balanceAmount = document.getElementById('balanceAmount');
    const monthlyEarning = document.getElementById('monthlyEarning');
    const pendingAmount = document.getElementById('pendingAmount');
    
    let isHidden = false;
    const originalBalance = 'Rp {{ number_format($saldoTersedia ?? 0, 0, ',', '.') }}';
    const originalMonthly = 'Rp {{ number_format($monthlyEarning ?? 0, 0, ',', '.') }}';
    const originalPending = 'Rp {{ number_format($pending ?? 0, 0, ',', '.') }}';
    
    toggleButton.addEventListener('click', function() {
        isHidden = !isHidden;
        
        if (isHidden) {
            eyeIcon.className = 'fas fa-eye-slash text-gray-600';
            balanceAmount.textContent = 'Rp •••••••••';
            monthlyEarning.textContent = '+Rp •••••••••';
            pendingAmount.textContent = 'Rp •••••••••';
        } else {
            eyeIcon.className = 'fas fa-eye text-gray-600';
            balanceAmount.textContent = originalBalance;
            monthlyEarning.textContent = originalMonthly;
            pendingAmount.textContent = originalPending;
        }
    });
    
    // Form submission - simple client-side validation
    const withdrawForm = document.getElementById('withdrawForm');
    withdrawForm.addEventListener('submit', function(e) {
        const amount = document.getElementById('withdrawAmount').value.replace(/\D/g, '');
        const bankName = document.querySelector('input[name="bank_name"]').value.trim();
        const accountNumber = document.querySelector('input[name="account_number"]').value.trim();
        const accountHolder = document.querySelector('input[name="account_holder"]').value.trim();
        
        if (!amount || parseInt(amount) <= 0) {
            e.preventDefault();
            alert('Silakan masukkan nominal penarikan yang valid');
            return;
        }

        if (!bankName) {
            e.preventDefault();
            alert('Silakan masukkan nama bank');
            return;
        }

        if (!accountNumber) {
            e.preventDefault();
            alert('Silakan masukkan nomor rekening');
            return;
        }

        if (!accountHolder) {
            e.preventDefault();
            alert('Silakan masukkan nama pemilik rekening');
            return;
        }
        
        const available = parseInt('{{ (int) ($saldoTersedia ?? 0) }}');
        if (parseInt(amount) > available) {
            e.preventDefault();
            alert('Nominal penarikan melebihi saldo tersedia');
            return;
        }
        
        // Update amount field to clean value before submit
        document.getElementById('withdrawAmount').value = amount;
    });
    
    // Amount input formatting
    const amountInput = document.getElementById('withdrawAmount');
    amountInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        e.target.value = formatNumber(value);
    });
});

function setAmount(amount) {
    document.getElementById('withdrawAmount').value = formatNumber(amount.toString());
}

function formatNumber(num) {
    // use dot as thousands separator (ID format)
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatCurrency(amount) {
    const num = amount.replace(/\D/g, '');
    return 'Rp ' + formatNumber(num);
}

function openDetailModal(data) {
    const modal = document.getElementById('detailModal');
    document.getElementById('detailId').textContent = '#WD-' + data.id;
    document.getElementById('detailAmount').textContent = 'Rp ' + formatNumber(data.amount.toString());
    
    const statusText = data.status === 'pending' ? 'Menunggu' : data.status === 'approved' ? 'Disetujui' : 'Ditolak';
    const statusColor = data.status === 'pending' ? 'yellow' : data.status === 'approved' ? 'green' : 'red';
    document.getElementById('detailStatus').textContent = statusText;
    document.getElementById('detailStatus').className = `px-3 py-1 rounded-full text-white text-sm bg-${statusColor}-500`;
    
    document.getElementById('detailBankName').textContent = data.bank_details.bank_name || '-';
    document.getElementById('detailAccountNumber').textContent = data.bank_details.account_number || '-';
    document.getElementById('detailAccountHolder').textContent = data.bank_details.account_holder || '-';
    
    const date = new Date(data.created_at);
    document.getElementById('detailDate').textContent = date.toLocaleDateString('id-ID', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    if (data.status === 'approved' && data.approved_at) {
        const approvedDate = new Date(data.approved_at);
        document.getElementById('detailApprovedDate').textContent = approvedDate.toLocaleDateString('id-ID', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        document.getElementById('approvedDateRow').style.display = 'block';
    } else {
        document.getElementById('approvedDateRow').style.display = 'none';
    }
    
    if (data.status === 'rejected' && data.rejection_reason) {
        document.getElementById('detailRejectionReason').textContent = data.rejection_reason;
        document.getElementById('rejectionReasonRow').style.display = 'block';
    } else {
        document.getElementById('rejectionReasonRow').style.display = 'none';
    }
    
    modal.style.display = 'flex';
}

function closeDetailModal() {
    document.getElementById('detailModal').style.display = 'none';
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('detailModal');
    if (event.target === modal) {
        closeDetailModal();
    }
});
</script>
@endsection
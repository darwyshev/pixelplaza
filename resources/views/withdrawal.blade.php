@extends('sidebar')

@section('title', 'Penarikan Saldo')
@section('page-title', 'Penarikan Saldo')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Withdrawal Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-800">Ajukan Penarikan Saldo</h3>
                    <p class="text-gray-600 mt-1">Tarik saldo anda ke rekening bank</p>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('penjual.withdrawal.submit') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Current Balance -->
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-200">
                            <p class="text-gray-600 text-sm uppercase tracking-wide font-semibold mb-2">Saldo Tersedia</p>
                            <p class="text-4xl font-bold text-blue-600">
                                Rp {{ number_format($currentSaldo ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="text-gray-600 text-sm mt-3">
                                Minimal penarikan: <span class="font-semibold">Rp 10.000</span>
                            </p>
                        </div>

                        <!-- Amount -->
                        <div>
                            <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">
                                Jumlah Penarikan
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-600">Rp</span>
                                <input 
                                    type="number" 
                                    id="amount" 
                                    name="amount" 
                                    class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan jumlah"
                                    min="10000"
                                    max="{{ $currentSaldo ?? 0 }}"
                                    required
                                >
                            </div>
                            @error('amount')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bank Name -->
                        <div>
                            <label for="bank_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Bank
                            </label>
                            <select 
                                id="bank_name" 
                                name="bank_name" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            >
                                <option value="">Pilih Bank...</option>
                                <option value="BCA">BCA</option>
                                <option value="Mandiri">Mandiri</option>
                                <option value="BRI">BRI</option>
                                <option value="CIMB Niaga">CIMB Niaga</option>
                                <option value="Danamon">Danamon</option>
                                <option value="Permata">Permata</option>
                                <option value="OVO">OVO</option>
                                <option value="DANA">DANA</option>
                                <option value="GCash">GCash</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            @error('bank_name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Account Number -->
                        <div>
                            <label for="account_number" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nomor Rekening
                            </label>
                            <input 
                                type="text" 
                                id="account_number" 
                                name="account_number" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Contoh: 1234567890"
                                required
                            >
                            @error('account_number')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Account Holder -->
                        <div>
                            <label for="account_holder" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Pemilik Rekening
                            </label>
                            <input 
                                type="text" 
                                id="account_holder" 
                                name="account_holder" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Nama sesuai dengan rekening"
                                value="{{ $user->name ?? '' }}"
                                required
                            >
                            @error('account_holder')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-sm text-blue-800">
                                    <strong>Catatan:</strong> Pastikan data rekening Anda benar. Proses penarikan membutuhkan persetujuan dari admin.
                                </p>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="w-full py-3 px-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 transform hover:scale-105"
                        >
                            Ajukan Penarikan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Withdrawal History -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-gray-800">Riwayat Penarikan</h3>
                </div>
                
                <div class="p-6 max-h-96 overflow-y-auto">
                    @forelse($withdrawals as $withdrawal)
                        <div class="mb-4 pb-4 border-b border-gray-100 last:border-0">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">
                                        Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $withdrawal->created_at->format('d M Y') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($withdrawal->status === 'pending')
                                        bg-yellow-100 text-yellow-800
                                    @elseif($withdrawal->status === 'approved')
                                        bg-green-100 text-green-800
                                    @else
                                        bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </div>
                            
                            @if($withdrawal->status === 'pending')
                                <form action="{{ route('penjual.withdrawal.cancel', $withdrawal->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:text-red-800 transition-colors">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                            
                            @if($withdrawal->status === 'rejected' && $withdrawal->rejection_reason)
                                <p class="text-xs text-red-600 mt-2">
                                    <strong>Alasan:</strong> {{ $withdrawal->rejection_reason }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-gray-500 text-sm">Belum ada riwayat</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Format currency on amount input
    document.getElementById('amount').addEventListener('input', function() {
        // Just ensure it's a valid number
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endsection

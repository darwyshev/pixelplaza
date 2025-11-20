<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Withdrawal;
use App\Models\User;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman pembayaran/withdraw untuk penjual
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Ambil saldo langsung dari akun user yang login
        $saldoTersedia = (float) $user->saldo ?? 0;

        // Hitung total earnings dari order yang PAID
        $totalEarnings = (float) Order::whereHas('product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('payment_status', Order::STATUS_PAID)->sum('total_amount');

        // Hitung total withdrawn (sudah dicairkan - status approved)
        $totalWithdrawn = (float) Withdrawal::where('user_id', $user->id)
            ->where('status', 'approved')
            ->sum('amount');
        
        $withdrawalCount = (int) Withdrawal::where('user_id', $user->id)
            ->where('status', 'approved')
            ->count();
        
        $avgWithdrawal = $withdrawalCount ? ($totalWithdrawn / $withdrawalCount) : 0;

        // Hitung total withdrawal pending (belum diapprove)
        $pendingWithdrawalAmount = (float) Withdrawal::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');

        // Pendapatan bulan ini (PAID)
        $now = Carbon::now();
        $monthlyEarning = (float) Order::whereHas('product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('payment_status', Order::STATUS_PAID)
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->sum('total_amount');

        // Total pesanan dan produk terjual (PAID)
        $totalPesanan = (int) Order::whereHas('product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('payment_status', Order::STATUS_PAID)->count();

        $produkTerjual = (int) Order::whereHas('product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('payment_status', Order::STATUS_PAID)->sum('quantity');

        // Withdrawals history - gunakan model Withdrawal
        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pembayaran', compact('totalEarnings', 'saldoTersedia', 'monthlyEarning', 'totalWithdrawn', 'withdrawalCount', 'avgWithdrawal', 'pendingWithdrawalAmount', 'withdrawals', 'totalPesanan', 'produkTerjual'));
    }

    /**
     * Handle quick withdraw form submission.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Clean amount input - remove dots (thousand separator)
        $amountInput = str_replace('.', '', $request->input('amount', '0'));

        // Validasi input
        $validated = $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_holder' => 'required|string|max:255',
            'confirmation_email' => 'required|email|max:255',
        ], [
            'bank_name.required' => 'Nama bank harus diisi',
            'account_number.required' => 'Nomor rekening harus diisi',
            'account_holder.required' => 'Nama pemilik rekening harus diisi',
            'confirmation_email.required' => 'Email konfirmasi harus diisi',
            'confirmation_email.email' => 'Email konfirmasi harus valid',
        ]);

        // Manual validation untuk amount
        $amount = (float) $amountInput;
        
        if (empty($amountInput) || $amount <= 0) {
            return redirect()->back()->with('error', 'Nominal harus diisi dengan benar');
        }
        
        if ($amount < 50000) {
            return redirect()->back()->with('error', 'Minimal penarikan adalah Rp 50.000');
        }

        // Check if user has pending withdrawal
        $pendingWithdrawal = Withdrawal::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingWithdrawal) {
            return redirect()->back()
                ->with('error', 'Anda sudah memiliki withdrawal request yang pending. Tunggu persetujuan admin terlebih dahulu.');
        }

        // Validasi saldo tersedia
        if ($amount > $user->saldo) {
            return redirect()->back()->with('error', 'Nominal penarikan melebihi saldo tersedia. Saldo anda: Rp ' . number_format($user->saldo, 0, ',', '.'));
        }

        // Buat withdrawal request
        try {
            $withdrawal = Withdrawal::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'status' => 'pending',
                'bank_details' => json_encode([
                    'bank_name' => $validated['bank_name'],
                    'account_number' => $validated['account_number'],
                    'account_holder' => $validated['account_holder'],
                ]),
            ]);

            // Langsung kurangi saldo penjual saat pending
            $user->decrement('saldo', $amount);

            return redirect()->route('pembayaran')
                ->with('success', 'Permintaan penarikan sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil diajukan. Saldo anda berkurang dan menunggu persetujuan admin.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengajukan penarikan. Coba lagi nanti. Error: ' . $e->getMessage());
        }
    }
}


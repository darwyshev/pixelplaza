<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'bank_details',
        'rejection_reason',
        'approved_at',
        'rejected_at',
        'approved_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke user yang mengajukan withdrawal
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke admin yang approve/reject
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if withdrawal is pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if withdrawal is approved
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if withdrawal is rejected
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Approve withdrawal - saldo sudah dikurangi saat pending, cuma perubah status
     */
    public function approve($adminId)
    {
        $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $adminId,
        ]);

        return $this;
    }

    /**
     * Reject withdrawal - kembalikan saldo ke user
     */
    public function reject($adminId, $reason)
    {
        $this->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'approved_by' => $adminId,
            'rejection_reason' => $reason,
        ]);

        // Kembalikan saldo penjual jika ditolak
        $this->user->increment('saldo', (float) $this->amount);

        return $this;
    }
}

<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi mass-assignment
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_picture',
        'saldo',
        'is_suspended',
        'suspended_until',
        'suspended_at',
        'suspended_by',
        'suspension_reason',
        'appearance_settings',
        'custom_url',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang perlu di-cast
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'suspended_until' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    /**
 * Relasi ke produk-produk yang dijual user ini
 */
public function produk()
{
    return $this->hasMany(Penjual::class);
}

/**
 * Alias untuk produk (lebih semantik)
 */
public function products()
{
    return $this->hasMany(Penjual::class);
}

/**
 * Relasi ke withdrawal requests
 */
public function withdrawals()
{
    return $this->hasMany(Withdrawal::class);
}

/**
 * Check apakah user adalah penjual (memiliki minimal 1 produk)
 */
public function isSeller()
{
    return $this->produk()->exists();
}

/**
 * Check apakah user sedang di-suspend
 */
public function isSuspended()
{
    if (!$this->is_suspended) {
        return false;
    }

    // Jika suspend permanen (suspended_until = null), return true
    if (is_null($this->suspended_until)) {
        return true;
    }

    // Jika suspend dengan waktu, check apakah masih aktif
    return $this->suspended_until > now();
}

/**
 * Get remaining suspension time dalam format array
 */
public function getRemainingSuspensionTime()
{
    if (!$this->isSuspended()) {
        return null;
    }

    // Jika permanen, return special message
    if (is_null($this->suspended_until)) {
        return [
            'is_permanent' => true,
            'days' => 0,
            'hours' => 0,
            'minutes' => 0,
            'seconds' => 0,
            'message' => 'Permanent'
        ];
    }

    $now = now();
    $diff = $this->suspended_until->diff($now);

    return [
        'is_permanent' => false,
        'days' => $diff->days,
        'hours' => $diff->h,
        'minutes' => $diff->i,
        'seconds' => $diff->s,
        'message' => $this->suspended_until->format('d M Y H:i:s')
    ];
}

}

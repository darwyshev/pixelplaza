<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjual extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',        // ✅ Tambahan untuk multi-vendor
        'foto_produk',
        'judul_produk',
        'link', 
        'deskripsi',
        'harga',
        'views'           // ✅ Untuk tracking views
    ];

    protected $casts = [
        'harga' => 'integer',  // ✅ Ubah ke decimal untuk konsistensi dengan migration
        'user_id' => 'integer',
    ];

    /**
     * Relasi ke User (Penjual/Seller)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'product_id');
    }

    /**
     * Accessor untuk nama penjual
     */
    public function getPenjualNameAttribute()
    {
        return $this->user ? $this->user->name : 'Unknown Seller';
    }

    /**
     * Accessor untuk foto produk dengan URL lengkap
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto_produk ? asset('uploads/' . $this->foto_produk) : null;
    }

    /**
     * Scope untuk filter produk berdasarkan user tertentu
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk produk milik user yang sedang login
     */
    public function scopeMyProducts($query)
    {
        return $query->where('user_id', auth()->id());
    }

    /**
     * Scope untuk produk tersedia (jika nanti ada status)
     */
    public function scopeAvailable($query)
    {
        // Bisa ditambahkan kondisi lain seperti status aktif, stok > 0, dll
        return $query->whereNotNull('judul_produk');
    }

    /**
     * Scope untuk pencarian produk
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('judul_produk', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
        });
    }

    /**
     * Scope untuk filter berdasarkan harga
     */
    public function scopePriceRange($query, $min = null, $max = null)
    {
        if ($min !== null) {
            $query->where('harga', '>=', $min);
        }
        
        if ($max !== null) {
            $query->where('harga', '<=', $max);
        }
        
        return $query;
    }

    /**
     * Boot method untuk auto-assign user_id saat membuat produk baru
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            // Auto assign user_id jika belum diset dan ada user yang login
            if (!$model->user_id && auth()->check()) {
                $model->user_id = auth()->id();
            }
        });
    }

    /**
     * Check apakah produk ini milik user yang sedang login
     */
    public function isOwnedByCurrentUser()
    {
        return auth()->check() && $this->user_id === auth()->id();
    }

    

}
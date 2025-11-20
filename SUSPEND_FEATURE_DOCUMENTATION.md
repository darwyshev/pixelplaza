# Dokumentasi Fitur Suspend User

## Ringkasan Perubahan

Fitur suspend telah diimplementasikan secara lengkap dengan berikut:

### 1. **Database Migration**
- File: `database/migrations/2025_11_18_000000_add_suspension_reason_to_users_table.php`
- Menambahkan kolom:
  - `is_suspended` (boolean) - Status suspend
  - `suspended_until` (timestamp) - Waktu berakhir suspend
  - `suspended_at` (timestamp) - Waktu mulai suspend
  - `suspended_by` (unsignedBigInteger) - ID admin yang melakukan suspend
  - `suspension_reason` (text) - Alasan suspend

### 2. **Model User** (`app/Models/User.php`)
- Tambahan fillable properties untuk kolom suspend
- Cast datetime untuk `suspended_until` dan `suspended_at`
- Method `isSuspended()` - Check apakah user sedang disuspend
- Method `getRemainingSuspensionTime()` - Hitung sisa waktu suspend

### 3. **Controller Updates**

#### AuthController (`app/Http/Controllers/AuthController.php`)
- Update method `login()` - Check suspended status setelah login
- Method baru `showSuspendedPage()` - Tampilkan halaman suspend notification

#### AdminController (`app/Http/Controllers/adminController.php`)
- Update method `suspendPenjual()` - Simpan suspended_at, suspended_by

### 4. **Middleware**
- File: `app/Http/Middleware/CheckSuspended.php`
- Middleware untuk cegah suspended users mengakses dashboard
- Otomatis logout dan redirect ke halaman suspended

### 5. **Views**
- File: `resources/views/suspended.blade.php`
  - Tampilan halaman suspend dengan countdown timer
  - Menampilkan:
    - Status suspend (sementara/permanen)
    - Waktu tersisa dalam format Hari/Jam/Menit/Detik
    - Alasan suspend
    - Informasi admin (ID admin yang suspend)
    - Tombol kembali ke login dan hubungi support

### 6. **Routes** (`routes/web.php`)
- Route baru: `GET /suspended` - Halaman suspended page
- Middleware `check.suspended` ditambahkan ke user routes

### 7. **Bootstrap Config** (`bootstrap/app.php`)
- Middleware alias untuk `check.suspended`

## Alur Kerja Suspend

### Proses Admin Suspend Penjual:
1. Admin membuka halaman detail penjual
2. Klik tombol "Kelola" → "Suspend"
3. Pilih durasi dan masukkan alasan (opsional)
4. Klik tombol "Suspend"
5. User disimpan status suspend-nya di database

### Saat User Coba Login:
1. User masukkan email dan password
2. Sistem cek apakah user disuspend dengan `isSuspended()`
3. Jika disuspend:
   - User di-logout otomatis
   - Session di-invalidate
   - Redirect ke halaman `/suspended`
4. Tampilkan halaman suspend dengan informasi lengkap

### Saat User Coba Akses Dashboard:
1. Middleware `CheckSuspended` cek status suspend
2. Jika suspended:
   - Logout user
   - Redirect ke halaman suspended
3. User tidak bisa membuka dashboard, katalog, atau fitur seller lainnya

## Testing Checklist

- [ ] Jalankan migration: `php artisan migrate`
- [ ] Test suspend dari halaman admin detail penjual
- [ ] Test login dengan akun yang disuspend
- [ ] Verifikasi countdown timer menampilkan waktu dengan benar
- [ ] Test akses dashboard dari suspended user
- [ ] Test permanent suspend (tidak ada waktu berakhir)
- [ ] Verifikasi alasan suspend muncul di halaman suspended

## File yang Dimodifikasi

1. ✅ `database/migrations/2025_11_18_000000_add_suspension_reason_to_users_table.php` (NEW)
2. ✅ `app/Models/User.php` (UPDATED)
3. ✅ `app/Http/Controllers/AuthController.php` (UPDATED)
4. ✅ `app/Http/Controllers/adminController.php` (UPDATED)
5. ✅ `app/Http/Middleware/CheckSuspended.php` (NEW)
6. ✅ `resources/views/suspended.blade.php` (NEW)
7. ✅ `resources/views/detailpenjual.blade.php` (SUDAH OK)
8. ✅ `routes/web.php` (UPDATED)
9. ✅ `bootstrap/app.php` (UPDATED)

## Fitur Tambahan (Optional)

Bisa ditambahkan di masa depan:
- Email notification ke user saat di-suspend
- Appeal/banding system untuk user yang di-suspend
- Automatic unsuspend setelah waktu berakhir
- Admin log untuk track siapa yang suspend siapa
- Dashboard admin untuk manage semua suspended users

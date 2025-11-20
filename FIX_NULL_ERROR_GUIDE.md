# Panduan Testing Fitur Suspend - Fix Null Error

## Error yang Diperbaiki

Error: **"Attempt to read property 'id' on null"**

### Penyebab Error:
1. Admin tidak terdeteksi saat memanggil `auth()->user()`
2. User object null saat di-isSuspended()
3. Session tidak proper handle

### Solusi yang Diterapkan:

#### 1. **adminController.php - suspendPenjual()**
```php
$admin = auth()->user();
$adminId = $admin ? $admin->id : null; // Tambah null check
```

#### 2. **AuthController.php - login()**
```php
if ($user && method_exists($user, 'isSuspended') && $user->isSuspended()) {
    // Check apakah method exists dan user tidak null
}
```

#### 3. **CheckSuspended.php - Middleware**
```php
if ($user && method_exists($user, 'isSuspended') && $user->isSuspended()) {
    // Proper null checking
}
```

#### 4. **AuthController.php - showSuspendedPage()**
```php
if (!$user || !method_exists($user, 'isSuspended') || !$user->isSuspended()) {
    // Check semua kondisi dengan baik
}
```

## Step Testing

### 1. Run Migration
```bash
php artisan migrate
```

### 2. Test Suspend dari Admin
- Buka halaman Admin → Daftar Penjuals
- Klik detail salah satu penjual
- Klik Kelola → Suspend
- Pilih durasi (misal: 1 Minggu)
- Input alasan (misal: "Melanggar kebijakan")
- Klik "Suspend" button
- ✅ Harus berhasil tanpa error

### 3. Verify Database
```bash
php artisan tinker

# Check user suspend status
>>> $user = \App\Models\User::find(ID_PENJUAL);
>>> $user->is_suspended;
>>> $user->suspended_until;
>>> $user->suspension_reason;
```

### 4. Test Login dengan Suspended Account
- Logout dari admin
- Login dengan akun penjual yang di-suspend
- ✅ Harus redirect ke halaman /suspended
- ✅ Harus lihat countdown timer

### 5. Test Dashboard Access
- User disuspend tidak bisa akses /dashboard
- Harus auto redirect ke /suspended

## Debug Commands (jika masih error)

```bash
# Check error detail
php artisan tinker
>>> \DB::enableQueryLog();
>>> \DB::getQueryLog(); // Lihat query yang jalan

# Check admin guard
>>> auth('admin')->user(); // Cek admin login
>>> auth()->user(); // Cek user login

# Check user suspend method
>>> $user = \App\Models\User::find(1);
>>> $user->isSuspended();
>>> $user->getRemainingSuspensionTime();
```

## File yang Diperbaiki
- ✅ app/Http/Controllers/adminController.php
- ✅ app/Http/Controllers/AuthController.php
- ✅ app/Http/Middleware/CheckSuspended.php

## Catatan Penting
- Pastikan migration sudah dijalankan
- Pastikan User model sudah memiliki method isSuspended()
- Pastikan bootstrap/app.php sudah register middleware alias
- Clear cache jika masih error: `php artisan cache:clear`

# Database Checks untuk Suspend Feature

## Check 1: Lihat struktur tabel users

```sql
DESCRIBE users;
```

### Expected output (kolom suspend harus ada):
```
+-----------------------+---------------------+------+-----+---------+----------------+
| Field                 | Type                | Null | Key | Default | Extra          |
+-----------------------+---------------------+------+-----+---------+----------------+
| id                    | bigint              | NO   | PRI | NULL    | auto_increment |
| name                  | varchar(255)        | NO   |     | NULL    |                |
| email                 | varchar(255)        | NO   | UNI | NULL    |                |
| password              | varchar(255)        | NO   |     | NULL    |                |
| is_suspended          | tinyint(1)          | NO   |     | 0       |                |
| suspended_until       | timestamp           | YES  | MUL | NULL    |                |
| suspended_at          | timestamp           | YES  |     | NULL    |                |
| suspended_by          | bigint              | YES  |     | NULL    |                |
| suspension_reason     | text                | YES  |     | NULL    |                |
| created_at            | timestamp           | YES  |     | NULL    |                |
| updated_at            | timestamp           | YES  |     | NULL    |                |
+-----------------------+---------------------+------+-----+---------+----------------+
```

## Check 2: Lihat user yang suspend

```sql
SELECT id, name, email, is_suspended, suspended_until, suspended_by, suspension_reason
FROM users
WHERE is_suspended = 1;
```

## Check 3: Lihat user suspensi yang sudah berakhir

```sql
SELECT id, name, email, suspended_until, NOW() as current_time
FROM users
WHERE is_suspended = 1 
AND suspended_until IS NOT NULL
AND suspended_until <= NOW();
```

## Check 4: Lihat semua suspend record dengan detail admin

```sql
SELECT 
    u.id,
    u.name as seller_name,
    u.email,
    u.is_suspended,
    u.suspended_at,
    u.suspended_until,
    u.suspension_reason,
    COALESCE(admin.name, 'Unknown') as suspended_by_admin
FROM users u
LEFT JOIN users admin ON u.suspended_by = admin.id
WHERE u.is_suspended = 1
ORDER BY u.suspended_at DESC;
```

## Check 5: Update user manual jika perlu (unsuspend)

```sql
UPDATE users
SET is_suspended = 0, 
    suspended_until = NULL, 
    suspended_at = NULL, 
    suspended_by = NULL, 
    suspension_reason = NULL
WHERE id = [USER_ID];
```

## Check 6: Buat test suspended user

```sql
INSERT INTO users (name, email, password, is_suspended, suspended_until, suspended_at, suspended_by, suspension_reason, created_at, updated_at)
VALUES (
    'Test Suspend',
    'test-suspend@example.com',
    '[BCRYPT_PASSWORD]',
    1,
    DATE_ADD(NOW(), INTERVAL 7 DAY),
    NOW(),
    1,
    'Test suspension reason',
    NOW(),
    NOW()
);
```

## Check 7: Hitung user yang suspend

```sql
SELECT 
    COUNT(*) as total_suspended,
    SUM(CASE WHEN suspended_until IS NULL THEN 1 ELSE 0 END) as permanent,
    SUM(CASE WHEN suspended_until > NOW() THEN 1 ELSE 0 END) as temporary,
    SUM(CASE WHEN suspended_until <= NOW() AND suspended_until IS NOT NULL THEN 1 ELSE 0 END) as expired
FROM users
WHERE is_suspended = 1;
```

## Check 8: Migration status

```bash
php artisan migrate:status
```

### Expected: Migration 2025_11_18_000000_add_suspension_reason_to_users_table harus "Ran"

## Check 9: Tinker check semua field

```bash
php artisan tinker

# Cek user disuspend
$user = \App\Models\User::where('is_suspended', 1)->first();

# Print semua suspend info
dd([
    'id' => $user->id,
    'name' => $user->name,
    'is_suspended' => $user->is_suspended,
    'suspended_until' => $user->suspended_until,
    'suspended_at' => $user->suspended_at,
    'suspended_by' => $user->suspended_by,
    'suspension_reason' => $user->suspension_reason,
    'isSuspended()' => $user->isSuspended(),
    'remaining' => $user->getRemainingSuspensionTime()
]);
```

## Fix Database Issues

### Jika migration belum dijalankan:
```bash
php artisan migrate
```

### Jika ada error pada migration:
```bash
php artisan migrate:rollback --step=1
php artisan migrate
```

### Clear semua migrasi dan ulang:
```bash
# HATI-HATI: Ini akan delete semua tabel!
php artisan migrate:reset
php artisan migrate
```

## Verifikasi Aman

Jalankan checks ini untuk memastikan semuanya OK:

```bash
# 1. Check migration status
php artisan migrate:status

# 2. Run tests
php artisan tinker
include('verify_suspend_fix.php')

# 3. Check database
mysql -u [USER] -p [DATABASE] < database/checks.sql
```

Semua checks harus **GREEN** ✅

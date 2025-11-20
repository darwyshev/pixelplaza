# Custom URL - Server Error Debugging Guide ✅

## Error yang Terjadi

```
"Server error - hubungi admin jika masalah berlanjut"
```

Dan di database: **Custom URL BERHASIL TERSIMPAN** ✅

## Analisa Problem

Error ini muncul karena:
1. **Database berhasil update** → controller method berjalan
2. **JavaScript catch error** → berarti server return HTML (non-JSON) atau error saat response
3. **Pesan generic** → JavaScript treat sebagai server error

## Kemungkinan Penyebab

1. **Exception saat update database** (tapi tetap update?)
2. **Response tidak berisi JSON** (content-type error)
3. **User tidak authenticated** (sudah login tapi session expired)
4. **Database connection timeout**

## Solusi Implementasikan

### 1. Enhanced Error Logging (Controller)

```php
// Di PenjualsController.php - updateUrl() method
// Sekarang log semua exception:
\Log::error('UpdateUrl Error: ' . $e->getMessage(), [
    'user_id' => auth()->id(),
    'exception' => get_class($e),
    'trace' => $e->getTraceAsString()
]);
```

**Cara cek log**:
```bash
# Di cmd/terminal
tail -f storage/logs/laravel.log
# atau buka file: storage/logs/laravel.log
```

### 2. Better Error Detection (JavaScript)

```javascript
// Console logging untuk setiap tahap
console.log('Response Status:', response.status);
console.log('Response Headers:', { contentType: ... });
console.log('Response Data:', data);
console.log('Final error message to show:', errorMessage);
```

**Cara cek**:
- Buka browser DevTools: F12 atau Ctrl+Shift+I
- Tab "Console"
- Klik Simpan di modal
- Lihat console output untuk debug info

## Testing Steps

### Step 1: Open Browser Console
```
F12 → Console tab
```

### Step 2: Try Save Custom URL
```
1. Click "Customize URL"
2. Enter: "test-url-123"
3. Click "Simpan"
4. Check Console output
```

### Step 3: Check Console Output
Look for:
```
Response Status: 200 atau 422 atau 500?
Response Headers: { contentType: ... }
Response Data: { success: true/false, ... }
Final error message to show: [message]
```

### Step 4: Check Server Log
```
storage/logs/laravel.log
```

## Expected Behavior

### Scenario 1: Success
```
✅ Response Status: 200
✅ Response Data: { success: true, custom_url: "test-url-123" }
✅ URL Display Updated Immediately
✅ Modal Closes
✅ Success Alert
```

### Scenario 2: Validation Error
```
✅ Response Status: 422
✅ Response Data: { success: false, errors: { custom_url: ["error message"] } }
✅ Error Message Shown: "URL minimal 3 karakter"
✅ Modal Stays Open (user can retry)
```

### Scenario 3: Server Error
```
⚠️ Response Status: 500
⚠️ Response Data: { success: false, message: "Terjadi kesalahan: ..." }
⚠️ Check storage/logs/laravel.log untuk details
```

### Scenario 4: Network/Connection Error
```
⚠️ Error: Fetch Failed
⚠️ Check browser console untuk details
⚠️ Check server connectivity
```

## Debug Checklist

- [ ] Database column exists: `users.custom_url`
- [ ] User model includes `custom_url` in fillable
- [ ] Route is defined: `penjuals.updateUrl`
- [ ] Controller method exists and has try-catch
- [ ] JavaScript has console logging
- [ ] Browser console shows detailed logs
- [ ] Server logs show error details
- [ ] Database update successful (even if error shown)

## Files Updated

### 1. `app/Http/Controllers/PenjualsController.php`
- Added detailed try-catch blocks
- Added logging with full error details
- Checks `auth()->user()` validity
- Checks update result

### 2. `resources/views/my-lynk.blade.php`
- Added detailed console logging
- Shows response status and headers
- Shows response data
- Better error message detection

## Possible Root Causes & Solutions

| Symptom | Cause | Solution |
|---------|-------|----------|
| Success in DB but error shown | Response not JSON | Check content-type header in console |
| Error in console | Exception in controller | Check server log: storage/logs/laravel.log |
| Status 500 | Database/Logic error | Check log for exception message |
| Status 422 | Validation error | Show validation error message |
| Network error | Server down/unreachable | Check server is running |

## Next Step

1. **Open Browser Console** (F12)
2. **Try Save Custom URL**
3. **Check Console Output** - it will show:
   - Response Status Code
   - Content-Type Header
   - Full Response Data
   - Error Message
   - Full Error Stack

4. **Send me the Console Output** → I can debug the exact issue

## How to Get Console Output

1. F12 → Console tab
2. Ctrl+Shift+I → Console tab  
3. Right-click page → Inspect → Console tab
4. Try save
5. Screenshot or copy console output
6. Share with me

---

**Status**: ✅ Enhanced debugging implemented
**Ready**: Yes, try save and check console!


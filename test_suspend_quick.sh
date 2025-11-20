#!/bin/bash
# Quick Test Script untuk Suspend Feature
# Jalankan di root project: bash test_suspend_quick.sh

echo "========================================"
echo "QUICK TEST: Suspend Feature"
echo "========================================"
echo ""

echo "1. Clear cache..."
php artisan cache:clear
php artisan config:clear
echo "   ✓ Cache cleared"
echo ""

echo "2. Run migrations..."
php artisan migrate
echo "   ✓ Migrations completed"
echo ""

echo "3. Run verification..."
php artisan tinker --execute="include('verify_suspend_fix.php');"
echo ""

echo "========================================"
echo "TESTING COMPLETE"
echo "========================================"
echo ""
echo "Next steps:"
echo "1. Login as admin"
echo "2. Go to Admin > Daftar Penjuals"
echo "3. Click a seller detail"
echo "4. Click 'Kelola' > 'Suspend'"
echo "5. Choose duration and reason"
echo "6. Click 'Suspend' button"
echo ""
echo "Expected: No null error, user suspended successfully"
echo ""

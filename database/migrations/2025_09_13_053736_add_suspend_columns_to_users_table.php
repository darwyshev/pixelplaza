<?php

// Buat file migration baru dengan perintah:
// php artisan make:migration add_suspend_columns_to_users_table --table=users

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom untuk menyimpan tanggal berakhir suspend
            $table->timestamp('suspended_until')->nullable()->after('email_verified_at');
            
            // Kolom untuk menyimpan tanggal mulai suspend
            $table->timestamp('suspended_at')->nullable()->after('suspended_until');
            
            // Kolom untuk menyimpan ID admin yang melakukan suspend
            $table->unsignedBigInteger('suspended_by')->nullable()->after('suspended_at');
            
            // Foreign key ke users table (admin)
            $table->foreign('suspended_by')->references('id')->on('users')->onDelete('set null');
            
            // Index untuk performa query
            $table->index('suspended_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['suspended_by']);
            $table->dropIndex(['suspended_until']);
            $table->dropColumn(['suspended_until', 'suspended_at', 'suspended_by']);
        });
    }
};
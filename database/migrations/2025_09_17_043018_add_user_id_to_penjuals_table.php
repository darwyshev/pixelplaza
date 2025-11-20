<?php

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
        Schema::table('penjuals', function (Blueprint $table) {
            // Tambahkan kolom user_id setelah id
            $table->foreignId('user_id')->after('id')->constrained('users')->onDelete('cascade');
            
            // Tambah kolom link jika belum ada
            $table->string('link')->nullable()->after('deskripsi');
            
            // Tambah index untuk performance
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjuals', function (Blueprint $table) {
            // Drop foreign key constraint dulu
            $table->dropForeign(['user_id']);
            
            // Drop kolom
            $table->dropColumn(['user_id', 'link']);
        });
    }
};
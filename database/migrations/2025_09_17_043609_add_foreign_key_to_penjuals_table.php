<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Tambah kolom user_id sebagai nullable tanpa constraint
        Schema::table('penjuals', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
        });

        // Step 2: Tambah kolom link jika belum ada
        if (!Schema::hasColumn('penjuals', 'link')) {
            Schema::table('penjuals', function (Blueprint $table) {
                $table->string('link')->nullable()->after('deskripsi');
            });
        }

        // Step 3: Pastikan ada user di database
        $this->ensureUserExists();

        // Step 4: Assign user_id untuk semua produk
        $this->assignUserIdToAllProducts();

        // Step 5: Tambahkan constraint setelah semua data valid
        $this->addConstraints();
    }

    /**
     * Pastikan ada minimal 1 user di database
     */
    private function ensureUserExists()
    {
        $userCount = DB::table('users')->count();
        
        if ($userCount === 0) {
            DB::table('users')->insert([
                'name' => 'Default Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Assign user_id untuk semua produk
     */
    private function assignUserIdToAllProducts()
    {
        // Ambil user pertama
        $firstUser = DB::table('users')->orderBy('id')->first();
        
        if ($firstUser) {
            // Update semua produk yang user_id-nya null atau 0
            DB::table('penjuals')
                ->where(function($query) {
                    $query->whereNull('user_id')
                          ->orWhere('user_id', 0)
                          ->orWhere('user_id', '');
                })
                ->update(['user_id' => $firstUser->id]);
            
            // Double check: pastikan tidak ada yang null
            DB::table('penjuals')
                ->whereNull('user_id')
                ->update(['user_id' => $firstUser->id]);
        }
    }

    /**
     * Tambahkan constraints
     */
    private function addConstraints()
    {
        Schema::table('penjuals', function (Blueprint $table) {
            // Tambah foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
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
            $table->dropIndex(['user_id']);
            
            // Drop kolom
            $table->dropColumn('user_id');
            
            if (Schema::hasColumn('penjuals', 'link')) {
                $table->dropColumn('link');
            }
        });
    }
};
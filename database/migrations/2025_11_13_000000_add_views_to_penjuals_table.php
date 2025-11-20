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
            if (!Schema::hasColumn('penjuals', 'views')) {
                $table->unsignedBigInteger('views')->default(0)->after('harga');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjuals', function (Blueprint $table) {
            if (Schema::hasColumn('penjuals', 'views')) {
                $table->dropColumn('views');
            }
        });
    }
};

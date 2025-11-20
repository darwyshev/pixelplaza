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
        Schema::table('users', function (Blueprint $table) {
            $table->tinyInteger('is_suspended')->default(0)->after('email_verified_at');
            $table->timestamp('suspended_until')->nullable()->after('is_suspended');
            $table->timestamp('suspended_at')->nullable()->after('suspended_until');
            $table->unsignedBigInteger('suspended_by')->nullable()->after('suspended_at');
            $table->longText('suspension_reason')->nullable()->after('suspended_by');
            $table->index('suspended_until', 'idx_suspended_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_suspended_until');
            $table->dropColumn('is_suspended');
            $table->dropColumn('suspended_until');
            $table->dropColumn('suspended_at');
            $table->dropColumn('suspended_by');
            $table->dropColumn('suspension_reason');
        });
    }
};

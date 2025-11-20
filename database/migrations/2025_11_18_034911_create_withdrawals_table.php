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
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 15, 2); // Jumlah yang ingin ditarik
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('bank_details')->nullable(); // Nama bank, no rekening, dll
            $table->text('rejection_reason')->nullable(); // Alasan penolakan jika ditolak
            $table->timestamp('approved_at')->nullable(); // Waktu approval
            $table->timestamp('rejected_at')->nullable(); // Waktu rejection
            $table->unsignedBigInteger('approved_by')->nullable(); // Admin yang approve/reject
            $table->timestamps();
            
            // Foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            
            // Index untuk performa query
            $table->index('user_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};

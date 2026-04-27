<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('username', 100);
            $table->string('deposit_code', 50)->unique();
            $table->decimal('amount', 15, 0);
            $table->string('transfer_content', 255);
            $table->enum('status', ['pending', 'completed', 'cancelled', 'expired'])->default('pending');
            $table->string('sepay_transaction_id', 100)->nullable();
            $table->string('sepay_reference', 100)->nullable();
            $table->string('bank_account', 50)->nullable();
            $table->decimal('actual_amount', 15, 0)->nullable();
            $table->text('note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};

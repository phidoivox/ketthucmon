<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 50)->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('fullname');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('address');
            $table->text('note')->nullable();
            $table->string('payment_method', 50)->default('cod');
            $table->longText('items');
            $table->decimal('total', 15, 0);
            $table->enum('status', ['pending', 'paid', 'processing', 'shipping', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percentage'])->default('fixed');
            $table->double('value');
            $table->double('min_order_value')->default(0);
            $table->double('max_discount')->nullable(); // Cho loại percentage
            $table->integer('quantity')->default(0);
            $table->integer('used_count')->default(0);
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // Thêm cột coupon_code và discount vào bảng orders để lưu vết
        Schema::table('orders', function (Blueprint $table) {
            $table->string('coupon_code')->nullable()->after('total');
            $table->double('discount_amount')->default(0)->after('coupon_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['coupon_code', 'discount_amount']);
        });
    }
};

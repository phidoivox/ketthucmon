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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('site_music')->nullable();
            $table->bigInteger('shipping_fee')->default(30000);
            $table->bigInteger('min_free_shipping')->default(500000);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['site_music', 'shipping_fee', 'min_free_shipping']);
        });
    }
};

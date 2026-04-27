<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('base_url')->nullable();
            $table->integer('baotri')->default(0);
            $table->string('site_gmail')->nullable();
            $table->string('site_pass')->nullable();
            $table->string('site_name')->nullable();
            $table->string('site_author')->nullable();
            $table->string('site_brand', 50)->nullable();
            $table->text('site_copyright')->nullable();
            $table->string('site_instagram')->nullable();
            $table->string('site_zalo')->nullable();
            $table->string('site_facebook')->nullable();
            $table->string('site_email_contact')->nullable();
            $table->text('site_address')->nullable();
            $table->string('site_phone', 20)->nullable();
            $table->text('site_des')->nullable();
            $table->text('site_key')->nullable();
            $table->string('site_logo')->nullable();
            $table->string('site_favicon')->nullable();
            $table->string('site_icon')->nullable();
            $table->text('footer_script')->nullable();
            $table->text('header_script')->nullable();
            $table->string('google_analytics')->nullable();
            $table->text('site_image')->nullable();
            $table->string('sepay_api_key')->default('');
            $table->string('sepay_env', 20)->default('sandbox');
            $table->string('bank_name', 100)->default('');
            $table->string('bank_code', 20)->default('');
            $table->string('bank_number', 50)->default('');
            $table->string('bank_owner', 100)->default('');
            $table->string('payment_prefix', 50)->default('QUATET NAP');
            $table->bigInteger('min_deposit')->default(10000);
            $table->bigInteger('max_deposit')->default(50000000);
            $table->string('turnstile_site_key')->nullable();
            $table->string('turnstile_secret_key')->nullable();
            $table->boolean('turnstile_enabled')->default(false);
            $table->string('smtp_host')->default('smtp.gmail.com');
            $table->string('smtp_port', 10)->default('587');
            $table->string('smtp_secure', 10)->default('tls');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

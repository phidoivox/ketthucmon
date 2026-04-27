<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class MailConfigProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Kiểm tra xem bảng settings có tồn tại không trước khi lấy dữ liệu
        if (Schema::hasTable('settings')) {
            $settings = Setting::first();
            
            if ($settings && $settings->site_gmail && $settings->site_pass) {
                $config = [
                    'transport' => 'smtp',
                    'host' => $settings->smtp_host ?? 'smtp.gmail.com',
                    'port' => $settings->smtp_port ?? '587',
                    'encryption' => $settings->smtp_secure ?? 'tls',
                    'username' => $settings->site_gmail,
                    'password' => $settings->site_pass,
                    'timeout' => null,
                    'local_domain' => env('MAIL_EHLO_DOMAIN'),
                ];
                
                config(['mail.mailers.smtp' => array_merge(config('mail.mailers.smtp', []), $config)]);
                config(['mail.from.address' => $settings->site_gmail]);
                config(['mail.from.name' => $settings->site_name ?? config('app.name')]);
            }
        }
    }
}

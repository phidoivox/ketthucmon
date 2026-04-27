<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Facades\View;

use App\Events\PaymentReceived;
use App\Listeners\HandlePaymentReceived;
use Illuminate\Support\Facades\Event;

use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $settings = Setting::first();
        if ($settings) {
            // Cấu hình Mail động từ Database
            config([
                'mail.mailers.smtp.host' => $settings->smtp_host ?? config('mail.mailers.smtp.host'),
                'mail.mailers.smtp.port' => $settings->smtp_port ?? config('mail.mailers.smtp.port'),
                'mail.mailers.smtp.encryption' => $settings->smtp_secure ?? config('mail.mailers.smtp.encryption'),
                'mail.mailers.smtp.username' => $settings->site_gmail ?? config('mail.mailers.smtp.username'),
                'mail.mailers.smtp.password' => $settings->site_pass ?? config('mail.mailers.smtp.password'),
                'mail.from.address' => $settings->site_gmail ?? config('mail.from.address'),
                'mail.from.name' => $settings->site_name ?? config('app.name'),
                'app.name' => $settings->site_name ?? config('app.name'),
            ]);
        }

        Blade::directive('money', function ($amount) {
            return "<?php echo number_format($amount) . 'đ'; ?>";
        });

        Blade::directive('datetime', function ($expression) {
            return "<?php echo ($expression)->format('d/m/Y H:i:s'); ?>";
        });

        Event::listen(
            PaymentReceived::class,
            HandlePaymentReceived::class,
        );

        View::composer('*', function ($view) use ($settings) {
            $categories = Category::where('status', 'active')->get();
            $footer_categories = $categories->take(5);
            $view->with('settings', $settings)
                 ->with('categories', $categories)
                 ->with('footer_categories', $footer_categories);
        });
    }
}

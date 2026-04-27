<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Setting;

class OrderPlacedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $site_name;

    public function __construct($order)
    {
        $this->order = $order;
        $this->site_name = Setting::value('site_name') ?? config('app.name');
    }

    public function build()
    {
        return $this->subject('Xác nhận đơn hàng #' . $this->order->order_code)
                    ->view('emails.order_placed')
                    ->with([
                        'site_name' => $this->site_name,
                    ]);
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Setting;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $site_name;
    public $status_label;

    public function __construct($order)
    {
        $this->order = $order;
        $this->site_name = Setting::value('site_name') ?? config('app.name');
        
        $statusMap = [
            'pending' => 'Chờ xác nhận',
            'paid' => 'Đã thanh toán',
            'processing' => 'Đang xử lý',
            'shipping' => 'Đang giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy'
        ];
        
        $this->status_label = $statusMap[$order->status] ?? $order->status;
    }

    public function build()
    {
        return $this->subject('Cập nhật trạng thái đơn hàng #' . $this->order->order_code . ' - ' . $this->site_name)
                    ->view('emails.order_status_updated')
                    ->with([
                        'site_name' => $this->site_name,
                        'status_label' => $this->status_label,
                    ]);
    }
}

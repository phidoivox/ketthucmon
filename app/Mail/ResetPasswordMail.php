<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Setting;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $reset_url;
    public $site_name;

    public function __construct($user, $reset_url)
    {
        $this->user = $user;
        $this->reset_url = $reset_url;
        $this->site_name = Setting::value('site_name') ?? config('app.name');
    }

    public function build()
    {
        return $this->subject('Yêu Cầu Đặt Lại Mật Khẩu - ' . $this->site_name)
                    ->view('emails.forgot_password')
                    ->with([
                        'site_name' => $this->site_name,
                    ]);
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Setting;

class WelcomeUser extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $site_name;

    public function __construct($user)
    {
        $this->user = $user;
        $this->site_name = Setting::value('site_name') ?? config('app.name');
    }

    public function build()
    {
        return $this->subject('Chào mừng bạn đến với ' . $this->site_name)
                    ->view('emails.welcome')
                    ->with([
                        'site_name' => $this->site_name,
                    ]);
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminLoginNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $ip, public string $agent, public bool $newIp) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(($this->newIp ? '[Attention] New location: ' : '').'Sign-in to the HRI Admin Portal')
            ->line('Your administrator account was used to sign in.')
            ->line('IP address: '.$this->ip)
            ->line('Browser: '.mb_substr($this->agent, 0, 160))
            ->line('Time: '.now()->timezone('Asia/Kolkata')->format('d M Y, H:i').' IST')
            ->line('If this was not you, contact the security administrator immediately and revoke your sessions.');
    }
}

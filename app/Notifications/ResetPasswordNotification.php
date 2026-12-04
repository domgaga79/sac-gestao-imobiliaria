<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly string $url)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Redefinição de senha — SAC - Sistema Auxiliar do Corretor')
            ->view('emails.password-reset', [
                'name' => $notifiable->name ?: 'usuário',
                'url' => $this->url,
                'expireMinutes' => config('auth.passwords.users.expire', 60),
            ]);
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordOtpNotification extends Notification
{
    use Queueable;
public function __construct(
        public string $otp
    ) {}

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Código de recuperación')
            ->line('Tu código para restablecer la contraseña es:')
            ->line("**{$this->otp}**")
            ->line('Este código expira en 10 minutos.');
    }
}

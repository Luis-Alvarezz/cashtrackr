<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyEmail extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // * We Send temporaly link to user to confirmate account
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()) // * sha1 - Valor NO encriptado pero SI hasheado
            ]
            
        );

        return (new MailMessage)
            ->subject('Confirma tu cuenta en CashTrack')
            ->greeting('¡Hola!')
            ->line('Gracias por rgistrarte en CashTrackr, tu cuenta está lista solo debes comfirmarla')
            ->line('The introduction to the notification.')
            ->action('Notification Action', $verificationUrl)
            ->line('Si no creaste esta cuenta, puedes ignorar este mensaje!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

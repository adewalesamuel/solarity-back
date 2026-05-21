<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;
    public string $url;

    /**
     * Create a new notification instance.
     */
    public function __construct($url)
    {
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->greeting("Bonjour "  . $notifiable['name'] )
                    ->line('Vous recevez ce mail parce que vous avez demandé une réinitialisation de votre mot de passe')
                    ->line('Veuillez cliquez sur le lien ci-dessous pour créer un nouveau mot de passe')
                    ->action('Nouveau mot de passe', url($this->url))
                    ->line("Si vous ne reconnaissez pas cette action veuillez ignorez ce mail.")
                    ->line("Merci de votre confiance!");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => "Vous avez demandé une reinitialisation de votre mot de passe"
        ];
    }
}

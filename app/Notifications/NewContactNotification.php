<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactNotification extends Notification
{
    use Queueable;

    public array $contact;
    /**
     * Create a new notification instance.
     */
    public function __construct(array $contact)
    {
        $this->contact = $contact;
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
        return (new MailMessage)
                    ->subject(config('app.name') . " : Remplissage du formulaire de contact")
                    ->greeting('Bonjour Admin,')
                    ->line('Un utilisateur à remplis le formulaire de contact')
                    ->line('Nom et prénoms : ' . $this->contact['name'] ?? "")
                    ->line('Email : ' . $this->contact['email'] ?? "")
                    ->line('Numéro de téléphone : ' . $this->contact['phone_number'] ?? "")
                    ->line('Message : ' . $this->contact['message'] ?? "")
                    ->line('Message envoyé depuis ' . url(config('app.site_url')));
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

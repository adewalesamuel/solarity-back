<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DocumentAddNotification extends Notification
{
    use Queueable;

    public Document $document;

    /**
     * Create a new notification instance.
     */
    public function __construct(Document $document)
    {
        $this->document = $document;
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
                    ->subject(config('app.name') . ": Ajout de document")
                    ->greeting("Bonjour " . $notifiable['name'])
                    ->line('Le document: ' . $this->document->document_type->name .  ' a été ajouté à votre espace.')
                    ->line('Cliquer sur le lien ci-dessous pour accéder à votre espace utilisateur')
                    ->action('Accéder à mon espace', url(config('app.front_url')));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'le document ' . $this->document->document_type->name .
            ' a été ajouter à votre espace.',
            'document' => $this->document
        ];
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Estimate;
use App\Models\User;


class NewEstimateNotification extends Notification
{
    use Queueable;

    private User $user;
    private Estimate $estimate;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, Estimate $estimate)
    {
        $this->user = $user;
        $this->estimate = $estimate;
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
                    ->subject(config('app.name') . ' Vous avez reçu un nouveau devis')
                    ->view('emails.estimate', [
                            'user' => $this->user,
                            'estimate' => $this->estimate
                        ]
                    );
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Votre avez reçu un nouveau devis',
            'estimate' => $this->estimate
        ];
    }
}

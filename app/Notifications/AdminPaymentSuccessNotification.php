<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminPaymentSuccessNotification extends Notification
{
    use Queueable;

    public Order $order;
    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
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
                    ->subject(config('app.name') . ": Nouveau Paiement validé")
                    ->greeting("Bonjour Admin")
                    ->line('Le paiement pour ' . $this->order?->product?->name ?? 'la commande' .  ' a bien été validée')
                    ->line('Veuillez cliquer sur le lien ci-dessous pour accéder à la commande')
                    ->action("Voir la commande", url(config('app.front_url') . '/orders/' . $this->order->id));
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

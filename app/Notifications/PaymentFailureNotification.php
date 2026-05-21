<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentFailureNotification extends Notification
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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject(config('app.name') . ": Commande annulée")
                    ->greeting("Bonjour " . $notifiable['name'])
                    ->line('Votre paiement pour ' . $this->order?->product?->name ?? 'la commande' .  ' a bien été annulé')
                    ->line('Veuillez cliquer sur le lien ci-dessous pour passer une nouvelle commande')
                    ->action("Nouvelle commande", url(config('app.front_url') . "/produits"))
                    ->line("Merci de votre confiance");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Votre paiement de ' . $this->order->amount . "€" .
            " pour " . $this->order?->product?->name ?? 'la commande' . " a bien été validé",
            'order' => $this->order
        ];
    }
}

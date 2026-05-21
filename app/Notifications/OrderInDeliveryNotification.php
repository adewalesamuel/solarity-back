<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderInDeliveryNotification extends Notification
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
                    ->subject(config('app.name') . ": Commande en cour de livraison")
                    ->greeting("Bonjour " . $notifiable['name'])
                    ->line("Votre commande : " . $this->order?->product?->name ?? 'la commande' . "est de en cours de livraison ")
                    ->action('Accéder à mon espace', url(config('app.front_url')))
                    ->line('Merci de votre confiance!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Votre commande de ' . $this->order->amount . "€" .
            " pour " . $this->order?->product?->name ?? 'la commande' . " est en cours de livraison",
            'order' => $this->order
        ];
    }
}

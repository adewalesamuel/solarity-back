<?php

namespace App\Notifications;

use App\Models\Order;
use App\Solarity\OrderType;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotifcation extends Notification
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
        $order_type = $this->order->type == OrderType::SUBSCRIPTION ? "Abonnement" : "Achat";

        return (new MailMessage)
                    ->subject(config('app.name') . ": Nouvelle commade")
                    ->greeting("Bonjour " . $notifiable['name'])
                    ->line('Votre commande a bien été enregistré')
                    ->line('Ci-dessous les détails de la commande:')
                    ->line('Numero :' . $this->order->number)
                    ->line('Montant :' . $this->order->amount .  "€")
                    ->line('Type :' . $order_type)
                    ->line('Date : ' . $this->order->created_at);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Votre commande a bien été enregistré',
            'order' => $this->order
        ];
    }
}

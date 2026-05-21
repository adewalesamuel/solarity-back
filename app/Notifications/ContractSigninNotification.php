<?php

namespace App\Notifications;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContractSigninNotification extends Notification
{
    use Queueable;

    public Contract $contract;

    /**
     * Create a new notification instance.
     */
    public function __construct(Contract $contract)
    {
        $this->contract = $contract;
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
        $contract_type_name = $this->contract->contract_type->name;
        return (new MailMessage)
                    ->subject(config('app.name') . ": Signature du contract")
                    ->greeting("Bonjour " . $notifiable['name'])
                    ->line("Votre contract :".  $contract_type_name . " est prêt à être signé")
                    ->line("Veuillez vous connecter à votre espce")
                    ->action('Signer le contract', url(config('app.front_url') . '/contrats/' . $this->contract->id .  '/details'))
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
            'message' => "Votre contract :".  $this->contract->contract_type->name . " est prêt à être signé",
            'contract' => $this->contract
        ];
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Visite;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NouvelleDemandeVisite extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Visite $visite)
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
        return ['database'];
    }

    // Données stockées en base
    public function toDatabase(object $notifiable): array
    {
        return [
            'message'   => "Nouvelle demande de visite : {$this->visite->nom_groupe}",
            'visite_id' => $this->visite->id,
            'date'      => $this->visite->date->format('d/m/Y'),
        ];
    }

    /**
     * Stockage en base de données uniquement (notifs internes)
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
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

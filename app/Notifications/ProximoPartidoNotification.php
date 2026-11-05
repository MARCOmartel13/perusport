<?php

namespace App\Notifications;

use App\Models\Partido;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProximoPartidoNotification extends Notification
{
    use Queueable;

    public function __construct(public Partido $partido) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('PeruSport: Próximo Partido Programado')
                    ->greeting('¡Hola ' . $notifiable->name . '!')
                    ->line('Tienes un compromiso programado en el torneo: ' . $this->partido->torneo->nombre)
                    ->line('Encuentro: ' . $this->partido->equipoLocal->nombre . ' vs ' . $this->partido->equipoVisitante->nombre)
                    ->line('Jornada: ' . $this->partido->jornada)
                    ->action('Ver Fixture', url('/torneos/' . $this->partido->torneo_id . '/fixture'))
                    ->salutation('Atentamente, El equipo de PeruSport');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'partido_id' => $this->partido->id,
            'torneo' => $this->partido->torneo->nombre,
            'mensaje' => 'Tu equipo juega la Jornada ' . $this->partido->jornada,
        ];
    }
}
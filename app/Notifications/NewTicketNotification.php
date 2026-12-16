<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Ticket;
use Illuminate\Queue\SerializesModels;

class NewTicketNotification extends Notification
{
    use Queueable,SerializesModels;

    public int $tries=3;



   
    public function __construct(public Ticket $ticket)
    {
        //
    }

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
        ->subject("Yeni ticket #{$this->ticket->id}:{$this->ticket->subject}")
        ->greeting("Slam, {$notifiable->name}!")
        ->line("{$this->ticket->user->name} yeni ticket acdi.")
        ->line("Kateqoriya: {$this->ticket->category->name}")
        ->line("Prioritet: {$this->ticket->priority->label()}")
        ->action('Tickete bax', route('tickets.show', $this->ticket))
        ->salutation('Helpdesk komandasi');
                    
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

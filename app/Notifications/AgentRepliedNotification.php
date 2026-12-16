<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class AgentRepliedNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries=3;



    /**
     * Create a new notification instance.
     */
    public function __construct(public Comment $comment)
    {
        //
    }

 
    public function via(object $notifiable): array
    {
        return ['mail'];
    }
 

    public function toMail(object $notifiable): MailMessage
    {

    $ticket=$this->comment->ticket;
        return (new MailMessage)
                    ->subject("Ticketinize cavab verildi: #{$ticket->id} {$ticket->subject}")
                    ->greeting("Salam, {$notifiable->name}!")
                    ->line("{$this->comment->user->name} ticketinize cavab yazdi:")
                    ->line(Str::limit($this->comment->body, 300))
                    ->action('Tickete bax', route('tickets.show', $ticket))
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

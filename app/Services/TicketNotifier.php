<?php

namespace App\Services;
use App\Enums\Role;
use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\AgentRepliedNotification;
use App\Notifications\CustomerRepliedNotification;
use App\Notifications\NewTicketNotification;
use Illuminate\Support\Facades\Notification;

class TicketNotifier
{
   
   public function ticketCreated(Ticket $ticket):void{
    $admins=User::where('role', Role::Admin->value)->get();

    Notification::send($admins, new NewTicketNotification($ticket));

   }

    public function commentAdded(Comment $comment):void{
        if($comment->is_internal){
            return;
        }

        $comment->loadMissing(['ticket.user', 'ticket.assignee','user']);

        $ticket=$comment->ticket;
        $author=$comment->user;

        if($author->isStaff()){
            if($ticket->user_id !== $author->id){
                $ticket->user->notify(new AgentRepliedNotification($comment));
            }
            return;
        }
        $ticket->assignee?->notify(new CustomerRepliedNotification($comment));
    }
}

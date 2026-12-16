<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TicketWorkflowService
{
    // Statusu dəyişir, closed_at-i idarə edir və tarixçə yazır
    public function changeStatus(Ticket $ticket, TicketStatus $to, User $actor): void
    {
        DB::transaction(function () use ($ticket, $to, $actor) {
            $from = $ticket->status;

            if ($from === $to) {
                return;
            }

            $ticket->status = $to;
            $ticket->closed_at = $to === TicketStatus::Closed ? now() : null;
            $ticket->save();

            $ticket->statusLogs()->create([
                'user_id' => $actor->id,
                'from_status' => $from,
                'to_status' => $to,
            ]);
        });
    }

    // Ticketi agentə təyin edir (null = təyinatı götür)
    public function assign(Ticket $ticket, ?User $agent, User $actor): void
    {
        DB::transaction(function () use ($ticket, $agent, $actor) {
            $ticket->assigned_to = $agent?->id;
            $ticket->save();

            // Açıq ticket təyin olunanda avtomatik "icradadır" olur
            if ($agent && $ticket->status === TicketStatus::Open) {
                $this->changeStatus($ticket, TicketStatus::InProgress, $actor);
            }
        });
    }
}
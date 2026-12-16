<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isAgent()) {
            return $ticket->assigned_to === null || $ticket->assigned_to === $user->id;
        }
        return $ticket->user_id === $user->id;
    }


    public function create(User $user): bool
    {
        return $user->isCustomer();
    }


    // Yalnız ticketin sahibi (customer) bağlaya/yenidən aça bilər
    public function close(User $user, Ticket $ticket): bool
    {
        return $ticket->user_id === $user->id && ! $ticket->isClosed();
    }


    public function reopen(User $user, Ticket $ticket): bool
    {
        return $ticket->user_id === $user->id && $ticket->isClosed();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return false;
    }

    public function comment(User $user, Ticket $ticket):bool{
        return $this->view($user, $ticket) && ! $ticket->isClosed();
    }


    public function addInternalNote(User $user, Ticket $ticket):bool{
        return $user->isStaff() && $this->comment($user, $ticket);
    }

    public function claim(User $user, Ticket $ticket): bool{
        return $user->isStaff()
        && $ticket->assigned_to===null
        && ! $ticket->isClosed();
    }

    public function assign(User $user, Ticket $ticket): bool{
        return $user->isAdmin() && ! $ticket-> isClosed();
    }

    public function changeStatus(User $user, Ticket $ticket): bool{
        if($ticket->isClosed()){
            return false;
        }

        return $user-> isAdmin()
        || ($user->isAgent() && $ticket->assigned_to()===$user->id);
    }
}

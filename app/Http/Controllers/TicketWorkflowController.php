<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Http\Requests\AssignTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketWorkflowController extends Controller
{
    public function __construct(private TicketWorkflowService $workflow)
    {
    }

    // Agent ticketi özünə götürür
    public function claim(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('claim', $ticket);

        $this->workflow->assign($ticket, $request->user(), $request->user());

        return back()->with('success', 'Ticket sizə təyin olundu.');
    }

    // Admin agentə təyin edir
    public function assign(AssignTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $agentId = $request->validated('assigned_to');
        $agent = $agentId ? User::findOrFail($agentId) : null;

        $this->workflow->assign($ticket, $agent, $request->user());

        return back()->with('success', $agent ? "Ticket {$agent->name} adlı agentə təyin olundu." : 'Təyinat götürüldü.');
    }

    // Agent/admin statusu dəyişir
    public function status(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->workflow->changeStatus(
            $ticket,
            TicketStatus::from($request->validated('status')),
            $request->user()
        );

        return back()->with('success', 'Status dəyişdirildi.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\AttachmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Services\TicketWorkflowService;
use App\Services\TicketNotifier;
use App\Http\Requests\TicketFilterRequest;

class TicketController extends Controller
{
    public function index(TicketFilterRequest $request): View
    {
        $tickets = Ticket::visibleTo($request->user())
        ->filter($request->validated())
            ->with(['user', 'assignee', 'category'])
            ->paginate(10)
            ->withQueryString();

        return view('tickets.index', ['tickets' => $tickets,
        'categories'=>Category::orderBy('name')->get(),]);
    }

    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        return view('tickets.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreTicketRequest $request, AttachmentService $attachments, TicketNotifier $notifier): RedirectResponse
    {
        $user = $request->user();

        $ticket = DB::transaction(function () use ($request, $user, $attachments) {
            //user_id ve status server terefinden teyin olunur

            $ticket = $user->tickets()->create($request->safe()->except('files'));

            $ticket->statusLogs()->create([
                'user_id' => $user->id,
                'from_status' => null,
                'to_status' => TicketStatus::Open,
            ]);

            if ($request->hasFile('files')) {
                $attachments->store($ticket, $request->file('files'), $user);
            }
            return $ticket;
        });
        $notifier->ticketCreated($ticket);
        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket yaradıldı.');
    }

public function show(Request $request, Ticket $ticket): View
{
    $this->authorize('view', $ticket);

    $user = $request->user();

    $ticket->load(['user', 'assignee', 'category', 'attachments', 'statusLogs.user']);

    $comments = $ticket->comments()
        ->when(! $user->isStaff(), fn ($q) => $q->notInternal())
        ->with(['user', 'attachments'])
        ->oldest()
        ->get();

    return view('tickets.show', [
        'ticket' => $ticket,
        'comments' => $comments,
        // yalnız admin təyinat siyahısını görür
        'agents' => $user->isAdmin() ? User::where('role', 'agent')->orderBy('name')->get() : collect(),
    ]);
}

   public function close(Request $request, Ticket $ticket, TicketWorkflowService $workflow): RedirectResponse
{
    $this->authorize('close', $ticket);

    $workflow->changeStatus($ticket, TicketStatus::Closed, $request->user());

    return back()->with('success', 'Ticket bağlandı.');
}

public function reopen(Request $request, Ticket $ticket, TicketWorkflowService $workflow): RedirectResponse
{
    $this->authorize('reopen', $ticket);

    $workflow->changeStatus($ticket, TicketStatus::Open, $request->user());

    return back()->with('success', 'Ticket yenidən açıldı.');
}

    private function changeStatus(Ticket $ticket, TicketStatus $to, int $userId): void
    {
        DB::transaction(function () use ($ticket, $to, $userId) {
            $from = $ticket->status;


            $ticket->status = $to;
            $ticket->closed_at = $to === TicketStatus::Closed ? now() : null;
            $ticket->save();

            $ticket->statusLogs()->create([
                'user_id' => $userId,
                'from_status' => $from,
                'to_status' => $to,
            ]);
        });
    }
}

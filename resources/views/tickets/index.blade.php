@extends('layouts.app')

@section('title', 'Ticketlər')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Ticketlər</h4>
        @can('create', \App\Models\Ticket::class)
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Yeni ticket</a>
        @endcan
    </div>

    {{-- Axtarış və filter --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form method="GET" action="{{ route('tickets.index') }}" class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Başlığa görə axtar...">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Bütün statuslar</option>
                        @foreach (\App\Enums\TicketStatus::cases() as $s)
                            <option value="{{ $s->value }}" @selected(request('status') === $s->value)>
                                {{ $s->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <option value="">Bütün prioritetlər</option>
                        @foreach (\App\Enums\TicketPriority::cases() as $p)
                            <option value="{{ $p->value }}" @selected(request('priority') === $p->value)>
                                {{ $p->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="category_id" class="form-select">
                        <option value="">Bütün kateqoriyalar</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected((string) request('category_id') === (string) $c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        @foreach (\App\Models\Ticket::SORTS as $v => $label)
                            <option value="{{ $v }}" @selected(request('sort', 'newest') === $v)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-primary w-100">Axtar</button>
                </div>
            </form>
            <a href="{{ route('tickets.index') }}" class="small text-muted">Sıfırla</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Başlıq</th>
                        <th>Kateqoriya</th>
                        <th>Prioritet</th>
                        <th>Status</th>
                        @if (auth()->user()->isStaff())
                            <th>Müştəri</th>
                            <th>Agent</th>
                        @endif
                        <th>Tarix</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->id }}</td>
                            <td>
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-decoration-none">
                                    {{ $ticket->subject }}
                                </a>
                            </td>
                            <td>{{ $ticket->category->name }}</td>
                            <td>
                                <span class="badge text-bg-{{ $ticket->priority->color() }}">
                                    {{ $ticket->priority->label() }}
                                </span>
                            </td>
                            <td>
                                <span class="badge text-bg-{{ $ticket->status->color() }}">
                                    {{ $ticket->status->label() }}
                                </span>
                            </td>
                            @if (auth()->user()->isStaff())
                                <td>{{ $ticket->user->name }}</td>
                                <td>{{ $ticket->assignee?->name ?? '—' }}</td>
                            @endif
                            <td class="text-muted">{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                {{ request()->hasAny(['search', 'status', 'priority', 'category_id']) ? 'Axtarışa uyğun ticket tapılmadı.' : 'Ticket tapılmadı.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="card-footer bg-white">{{ $tickets->links() }}</div>
        @endif
    </div>
@endsection
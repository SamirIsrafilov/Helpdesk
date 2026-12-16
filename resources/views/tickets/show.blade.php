@extends('layouts.app')

@section('title', 'Ticket #' . $ticket->id)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('tickets.index') }}">Ticketlər</a></li>
            <li class="breadcrumb-item active">#{{ $ticket->id }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h4 class="mb-0">{{ $ticket->subject }}</h4>
                <div class="d-flex gap-2">
                    <span class="badge text-bg-{{ $ticket->priority->color() }}">{{ $ticket->priority->label() }}</span>
                    <span class="badge text-bg-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
                </div>
            </div>

            <dl class="row mb-3 small">
                <dt class="col-sm-3">Müştəri</dt>
                <dd class="col-sm-9">{{ $ticket->user->name }}</dd>

                <dt class="col-sm-3">Agent</dt>
                <dd class="col-sm-9">{{ $ticket->assignee?->name ?? 'Təyin olunmayıb' }}</dd>

                <dt class="col-sm-3">Kateqoriya</dt>
                <dd class="col-sm-9">{{ $ticket->category->name }}</dd>

                <dt class="col-sm-3">Yaradılma tarixi</dt>
                <dd class="col-sm-9">{{ $ticket->created_at->format('d.m.Y H:i') }}</dd>

                @if ($ticket->closed_at)
                    <dt class="col-sm-3">Bağlanma tarixi</dt>
                    <dd class="col-sm-9">{{ $ticket->closed_at->format('d.m.Y H:i') }}</dd>
                @endif
            </dl>

            <hr>
            <p class="mb-4" style="white-space: pre-line;">{{ $ticket->description }}</p>
            @include('tickets._attachments', ['attachments' => $ticket->attachments])

            <div class="d-flex gap-2">
                @can('close', $ticket)
                    <form method="POST" action="{{ route('tickets.close', $ticket) }}"
                          onsubmit="return confirm('Ticket bağlansın?')">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-outline-danger">Ticketi bağla</button>
                    </form>
                @endcan

                @can('reopen', $ticket)
                    <form method="POST" action="{{ route('tickets.reopen', $ticket) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-outline-primary">Yenidən aç</button>
                    </form>
                @endcan

                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Geri</a>
            </div>
            @if (auth()->user()->isStaff())
    <hr>
    <div class="row g-3">
        @can('claim', $ticket)
            <div class="col-auto">
                <form method="POST" action="{{ route('tickets.claim', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success">Özümə götür</button>
                </form>
            </div>
        @endcan

        @can('assign', $ticket)
            <div class="col-md-5">
                <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="input-group">
                    @csrf
                    @method('PATCH')
                    <select name="assigned_to" class="form-select">
                        <option value="">— Təyinatı götür —</option>
                        @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}" @selected($ticket->assigned_to === $agent->id)>
                                {{ $agent->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-primary">Təyin et</button>
                </form>
            </div>
        @endcan

        @can('changeStatus', $ticket)
            @if ($ticket->status->allowedTransitions())
                <div class="col-md-5">
                    <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="input-group">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select">
                            @foreach ($ticket->status->allowedTransitions() as $next)
                                <option value="{{ $next->value }}">{{ $next->label() }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-secondary">Statusu dəyiş</button>
                    </form>
                </div>
            @endif
        @endcan
    </div>
@endif
        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Status tarixçəsi</div>
    <ul class="list-group list-group-flush small">
        @foreach ($ticket->statusLogs->sortBy('created_at') as $log)
            <li class="list-group-item d-flex justify-content-between">
                <span>
                    <strong>{{ $log->user->name }}</strong>:
                    @if ($log->from_status)
                        {{ $log->from_status->label() }} →
                    @endif
                    <span class="badge text-bg-{{ $log->to_status->color() }}">{{ $log->to_status->label() }}</span>
                </span>
                <span class="text-muted">{{ $log->created_at->format('d.m.Y H:i') }}</span>
            </li>
        @endforeach
    </ul>
</div>
     <h5 class="mb-3">Yazışma</h5>

@forelse ($comments as $comment)
    <div class="card shadow-sm mb-3 {{ $comment->is_internal ? 'border border-warning bg-warning-subtle' : '' }}">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <strong>{{ $comment->user->name }}</strong>
                    <span class="badge text-bg-secondary">{{ $comment->user->role->label() }}</span>
                    @if ($comment->is_internal)
                        <span class="badge text-bg-warning">Daxili qeyd</span>
                    @endif
                </div>
                <small class="text-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
            </div>
            <div style="white-space: pre-line;">{{ $comment->body }}</div>
            @include('tickets._attachments', ['attachments' => $comment->attachments])
        </div>
    </div>
@empty
    <div class="card shadow-sm mb-3">
        <div class="card-body text-muted text-center">Hələ mesaj yoxdur.</div>
    </div>
@endforelse

@can('comment', $ticket)
    <div class="card shadow-sm">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('comments.store', $ticket) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <textarea name="body" rows="4" class="form-control"
                              placeholder="Cavabınızı yazın..." required>{{ old('body') }}</textarea>
                </div>
                <div class="mb-3">
                    <input type="file" name="files[]" multiple class="form-control">
                    <div class="form-text">Maksimum 3 fayl, hər biri 5 MB-dək. PDF, PNG, JPG, JPEG, TXT.</div>
                </div>

                @can('addInternalNote', $ticket)
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_internal" value="1" id="is_internal" class="form-check-input">
                        <label for="is_internal" class="form-check-label">
                            Daxili qeyd (müştəri görmür)
                        </label>
                    </div>
                @endcan

                <button class="btn btn-primary">Göndər</button>
            </form>
        </div>
    </div>
@else
    @if ($ticket->isClosed())
        <div class="alert alert-secondary">Ticket bağlıdır. Cavab yazmaq üçün onu yenidən açın.</div>
    @endif
@endcan
    </div>
@endsection
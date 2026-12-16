@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-4">Xoş gəldiniz, {{ auth()->user()->name }}!</h3>

    @if ($role === \App\Enums\Role::Customer)
        <div class="row g-3 mb-4">
            <div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Açıq ticketlər</div><div class="display-6 fw-bold">{{ $open }}</div>
            </div></div></div>
            <div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Bağlı ticketlər</div><div class="display-6 fw-bold">{{ $closed }}</div>
            </div></div></div>
        </div>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Yeni ticket</a>

    @elseif ($role === \App\Enums\Role::Agent)
        <div class="row g-3 mb-4">
            <div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Mənə təyin olunanlar (aktiv)</div><div class="display-6 fw-bold">{{ $mine }}</div>
            </div></div></div>
            <div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Təyin olunmamışlar</div><div class="display-6 fw-bold">{{ $unassigned }}</div>
            </div></div></div>
        </div>
        <a href="{{ route('tickets.index') }}" class="btn btn-primary">Ticketlərə keç</a>

    @else
        <div class="row g-3 mb-4">
            @foreach ($byStatus as $s)
                <div class="col-6 col-md">
                    <div class="card shadow-sm"><div class="card-body">
                        <span class="badge text-bg-{{ $s['color'] }}">{{ $s['label'] }}</span>
                        <div class="fs-2 fw-bold mt-2">{{ $s['total'] }}</div>
                    </div></div>
                </div>
            @endforeach
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">
                Agentlər üzrə aktiv ticketlər (təyin olunmamış: {{ $unassigned }})
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($byAgent as $agent)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $agent->name }}</span>
                        <span class="badge text-bg-primary rounded-pill">{{ $agent->active_count }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Agent yoxdur.</li>
                @endforelse
            </ul>
        </div>
    @endif
@endsection
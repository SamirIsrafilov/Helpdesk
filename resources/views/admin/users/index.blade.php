@extends('layouts.app')

@section('title', 'İstifadəçilər')

@section('content')
    <h4 class="mb-3">İstifadəçilər</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ad</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th class="text-end">Rolu dəyiş</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge text-bg-secondary">{{ $user->role->label() }}</span></td>
                            <td>
                                @if ($user->isAdmin() || $user->is(auth()->user()))
                                    <span class="text-muted small d-block text-end">Dəyişdirilə bilməz</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}"
                                          class="d-flex gap-2 justify-content-end">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-select form-select-sm w-auto">
                                            <option value="customer" @selected($user->role->value === 'customer')>Müştəri</option>
                                            <option value="agent" @selected($user->role->value === 'agent')>Agent</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm">Yadda saxla</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-white">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
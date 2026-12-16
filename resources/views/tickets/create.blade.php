@extends('layouts.app')

@section('title', 'Yeni ticket')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="mb-4">Yeni ticket</h4>

                    <form method="POST" enctype="multipart/form-data" action="{{ route('tickets.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Başlıq</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                class="form-control @error('subject') is-invalid @enderror" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kateqoriya</label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                    <option value="">Seçin...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prioritet</label>
                                <select name="priority" class="form-select @error('priority') is-invalid @enderror"
                                    required>
                                    @foreach (\App\Enums\TicketPriority::cases() as $priority)
                                        <option value="{{ $priority->value }}" @selected(old('priority', 'medium') === $priority->value)>
                                            {{ $priority->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Təsvir</label>
                            <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fayl əlavə et (istəyə bağlı)</label>
                            <input type="file" name="files[]" multiple
                                class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror">
                            <div class="form-text">Maksimum 3 fayl, hər biri 5 MB-dək. PDF, PNG, JPG, JPEG, TXT.</div>
                            @error('files')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @foreach ($errors->get('files.*') as $messages)
                                @foreach ($messages as $message)
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @endforeach
                            @endforeach
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">Göndər</button>
                            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Ləğv et</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

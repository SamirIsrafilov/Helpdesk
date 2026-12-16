@if ($attachments->isNotEmpty())
    <div class="mt-2 d-flex flex-wrap gap-2">
        @foreach ($attachments as $attachment)
            @if ($attachment->isImage())
                <div class="border rounded p-1 bg-white" style="width: 160px;">
                    <a href="{{ route('attachments.show', $attachment) }}" target="_blank" rel="noopener">
                        <img src="{{ route('attachments.show', $attachment) }}"
                             alt="{{ $attachment->original_name }}"
                             class="img-fluid rounded" style="max-height: 120px; width: 100%; object-fit: cover;"
                             loading="lazy">
                    </a>
                    <div class="small text-truncate mt-1" title="{{ $attachment->original_name }}">
                        {{ $attachment->original_name }}
                    </div>
                    <a href="{{ route('attachments.download', $attachment) }}" class="small">Yüklə</a>
                </div>
            @else
                <a href="{{ route('attachments.download', $attachment) }}"
                   class="badge text-bg-light border text-decoration-none align-self-start">
                    📎 {{ $attachment->original_name }}
                    <span class="text-muted">({{ number_format($attachment->size / 1024, 1) }} KB)</span>
                </a>
            @endif
        @endforeach
    </div>
@endif
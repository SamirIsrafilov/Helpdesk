<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;


class Attachment extends Model
{
    public const DISK = 'local';

    protected $fillable = [
        'original_name',
        'stored_name',
        'path',
        'mime_type',
        'size',
    ];


    protected static function booted(): void
    {
        // Eloquent ilə tək attachment silinəndə diskdəki fayl da silinir

        static::deleted(function (Attachment $attachment) {
            Storage::disk(self::DISK)->delete($attachment->path);
        });
    }

    public function attachable():MorphTo{
        return $this->morphTo();
    }

    public function user(): BelongsTo{
        return $this-> belongsTo(User::class);
    }
}

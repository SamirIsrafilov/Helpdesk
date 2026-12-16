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

    public static function uploadRules():array{
        return[
            'files'=>['nullable', 'array','max:3'],
            'files.*'=>['file','mimes:pdf,png,jpg,jpeg,txt', 'max:5120'],
        ];
    }


    public static function uploadMesages():array{
        return[
            'files.max'=>'Maksimum 3 fayl əlavə edə bilərsiniz.',
            'files.*.mimes'=>'İcazə verilən formatlar: PDF,PNG,JPG,JPEG,TXT.',
            'files.*.max'=>'Hər faylın ölçüsü maksimum 5 MB ola bilər.',
            'files.*.uploaded'=>'Fayl yüklənə bilmədi(ölçü serverin limitini aşa bilər.',
        ];
    }

    public function isImage():bool{
        return in_array($this->mime_type,['image/png','image/jpeg'], true);
    }
}

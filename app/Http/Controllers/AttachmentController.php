<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attachment;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{

private const INLINE_MIMES=['image/png', 'image/jpeg'];

    public function download(Attachment $attachment): StreamedResponse{
        $this->authorize('view',$attachment);
         return $this->disk($attachment)->download($attachment->path, $attachment->original_name);
}


public function show(Attachment $attachment):StreamedResponse{
    $this->authorize('view', $attachment);
    abort_unless(in_array($attachment->mime_type, self::INLINE_MIMES, true),404);
    return $this->disk($attachment)->response($attachment->path, $attachment->original_name,[
       'Content-Type'=>$attachment->mime_type,
       'X-Content-Type-Options' =>'nosniff',
       'Content-Disposition'=>'inline; filename="' . addslashes($attachment->orginal_name). '"',
    ]);
}

private function disk(Attachment $attachment): FilesystemAdapter{
    /** @var FilesystemAdapter $disk */
    $disk=Storage::disk(Attachment::DISK);

    abort_unless($disk->exists($attachment->path),  404, 'Fayl diskde tapilmadi.');

    return $disk;
}
}
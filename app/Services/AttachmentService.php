<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class AttachmentService
{
  
   public function store(Model $attachable, array $files, User $user):void{
    $paths=[];

    try{
        foreach($files as $file){

        $extension=$file->guessExtension();
        $storedName=Str::uuid() . '.'. $extension;


        $path=$file->storeAs("attachments/{$user->id}", $storedName,Attachment::DISK);
        $paths[]=$path;


        $attachment=$attachable->attachments()->make([
            'original_name'=>$file->getClientOriginalName(),
            'stored_name'=>$storedName,
            'path'=>$path,
            'mime_type'=>$file->getMimeType(),
            'size'=>$file->getSize(),
        ]);

        $attachment->user_id=$user->id;
        $attachment->save();


        }
    }catch(Throwable $e){
        Storage::disk(Attachment::DISK)->delete($paths);
        throw $e;
    }

   }
}

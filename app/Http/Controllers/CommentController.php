<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Ticket;
use App\Services\AttachmentService;
use App\Services\TicketNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Ticket $ticket, AttachmentService $attachment,TicketNotifier $notifier): RedirectResponse{
        $user=$request->user();
        $comment=DB::transaction(function() use ($request, $ticket, $user, $attachment){
            $comment=$ticket->comments()->make([
                'body'=>$request->validated('body'),

                'is_internal'=>$user->isStaff() && $request->boolean('is_internal'),
            ]);
            $comment->user_id=$user->id;
            $comment->save();

            if($request->hasFile('files')){
                $attachment->store($comment, $request->file('files'),$user);
            }
            return $comment;
        });
               $notifier->commentAdded($comment);
        return back()->with('success', 'Mesaj göndərildi.');
    }
}

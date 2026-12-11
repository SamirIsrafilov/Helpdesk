<?php

namespace App\Models;


use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
// use Dom\Comment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;




class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory;


    // status, user_id, assigned_to, closed_at burada YOXDUR:
    // onları yalnız server kodu təyin edir

    protected $fillable = ['category_id', 'subject', 'description', 'priority'];

    protected function casts(): array
    {

        return [
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
            'closed_at' => 'datetime',
        ];
    }

    protected $attributes = [
        'status'=>'open',
        'priority'=>'medium',
    ];


    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function assignee():BelongsTo{
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany{
        return $this->hasMany(Comment::class);

    }

    public function attachments():MorphMany{
        return $this->morphMany(Attachment::class, 'attachable');
    }
    public function statusLogs():HasMany{
        return $this->hasMany(TicketStatusLog::class);
    }

    public function isClosed(): bool{
        return $this->status=== TicketStatus::Closed;
    }

}

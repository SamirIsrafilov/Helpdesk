<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketStatusLog extends Model
{
    // yalnız created_at var, updated_at yoxdur

    public const UPDATED_AT=null;


    
    // Yalnız server kodundan doldurulur, request->all() ilə heç vaxt verilmir

    protected $fillable = ['user_id','from_status','to_status'];

    protected function casts(): array{
        return[
            'form_status'=>TicketStatus::class,
            'to_status'=>TicketStatus::class,
        ];
    }

    public function ticket(): BelongsTo{
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}

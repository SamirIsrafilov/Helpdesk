<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;


class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $fillable = ['body', 'is_internal'];


    protected function casts(): array{
        return[
            'is_internal'=>'boolean',
        ];
    }


    //Customer ucun: daxili qeydler xaric


    public function scopeNotInternal(Builder $query): Builder{
        return $query->where('is_internal', false);
    }

    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

      public function ticket():BelongsTo{
        return $this->belongsTo(Ticket::class);
    }

    public function attachments():MorphMany{
        return $this->morphMany(Attachment::class,'attachable');
    }
}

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
use Illuminate\Database\Eloquent\Builder;
use Override;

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
        'status' => 'open',
        'priority' => 'medium',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
    public function statusLogs(): HasMany
    {
        return $this->hasMany(TicketStatusLog::class);
    }

    public function isClosed(): bool
    {
        return $this->status === TicketStatus::Closed;
    }

    //Rola gore istifadecinin gore bileceyi ticketler

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isAgent()) {
            return $query->where(function (Builder $q) use ($user) {
                $q->where('assigned_to', $user->id)
                    ->orWhereNull('assigned_to');
            });
        }
        return $query->where('user_id', $user->id);
    }


    #[Override]
    protected static function booted(): void
    {
        static::deleting(function (Ticket $ticket) {
            $commentIds = $ticket->comments()->pluck('id');

            Attachment::query()
                ->where(fn(Builder $q) => $q
                    ->where('attachable_type', 'ticket')
                    ->where('attachable_id', $ticket->id))
                ->orWhere(fn(Builder $q) => $q
                    ->where('attachable_type', 'comment')
                    ->whereIn('attachable_id', $commentIds))
                ->get()
                ->each->delete();
        });
    }




    public const SORTS=[
        'newst'=>'En yeni',
        'oldest'=>'En kohne',
        'priority'=>'Prioritet (yüksekden)'
    ];


    public function scopeFilter(Builder $query, array $filters):Builder{
        $query
        ->when($filters['search']??null, function(Builder $q, string $search){
            $q->where('subject','like','%' . addcslashes($search, '%_\\') . '%');
        })
        ->when($filters['status']??null, fn(Builder $q, string $v)=>$q->where('status',$v))
        ->when($filters['priority'] ?? null, fn(Builder $q, string $v)=>$q->where('priority',$v))
        ->when($filters['category_id']??null, fn(Builder $q, $v)=> $q->where('category_id', $v));

        return match ($filters['sort'] ?? 'newest'){
            'oldest'=> $query->orderBy('created_at')->orderBy('id'),
            'priority'=>$query->orderByRaw(
                "CASE prioity WHEN 'urgen' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END"

            )->orderByDesc('created_at'),
            default=>$query->orderByDesc('created_at')->orderByDesc('id'),
        };
    }


}

<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Relations\Relation;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

Paginator::useBootstrapFive();
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::enforceMorphMap([
            'ticket'=> Ticket::class,
            'comment'=>Comment::class,
        ]);
    }
}

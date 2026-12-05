<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // API docs (/docs/api) are always available locally; elsewhere only when API_DOCS_PUBLIC=true.
        Gate::define('viewApiDocs', fn (?User $user = null): bool => (bool) config('scramble.public'));
    }
}

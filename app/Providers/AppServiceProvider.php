<?php

namespace App\Providers;

use App\Models\RepairRequest;
use App\Policies\RepairRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register policies
        Gate::policy(RepairRequest::class, RepairRequestPolicy::class);

        // Kepala Cabang can view all, but not mutate
        Gate::define('manage-assets', fn($user) => $user->isAdmin());
    }
}

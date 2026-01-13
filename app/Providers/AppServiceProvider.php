<?php

namespace App\Providers;

use App\Models\Encounter;
use App\Models\EncounterAttachment;
use App\Policies\EncounterAttachmentPolicy;
use App\Policies\EncounterPolicy;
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
        Gate::policy(Encounter::class, EncounterPolicy::class);
        Gate::policy(EncounterAttachment::class, EncounterAttachmentPolicy::class);
    }
}

<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Post;
use App\Policies\UserPolicy;
use App\Policies\PostPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Post::class => PostPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates for admin checks
        Gate::define('is-admin', function (User $user) {
            return $user->hasRole('admin');
        });

        Gate::define('is-editor', function (User $user) {
            return $user->hasRole(['admin', 'editor']);
        });

        Gate::define('is-viewer', function (User $user) {
            return $user->hasRole(['admin', 'editor', 'viewer']);
        });
    }
}

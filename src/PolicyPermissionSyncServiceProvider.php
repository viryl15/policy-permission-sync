<?php

namespace VortexPanel\PolicyPermissionSync;

use Illuminate\Support\ServiceProvider;
use VortexPanel\PolicyPermissionSync\Commands\SyncPoliciesCommand;

class PolicyPermissionSyncServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/policy-permission-sync.php', 'policy-permission-sync');

        $this->app->singleton(PermissionNameGenerator::class, fn ($app) => new PermissionNameGenerator());

        $this->app->singleton(PolicyScanner::class, function ($app) {
            return new PolicyScanner($app['files'], $app->make(PermissionNameGenerator::class));
        });

        $this->app->singleton(PermissionSynchronizer::class, function ($app) {
            return new PermissionSynchronizer($app->make(PermissionNameGenerator::class));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/policy-permission-sync.php' => config_path('policy-permission-sync.php'),
        ], 'policy-permission-sync-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                SyncPoliciesCommand::class,
            ]);
        }
    }
}

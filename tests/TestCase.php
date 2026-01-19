<?php

namespace Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Permission\PermissionServiceProvider;
use VortexPanel\PolicyPermissionSync\PolicyPermissionSyncServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            PermissionServiceProvider::class,
            PolicyPermissionSyncServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        // Database
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Spatie Permission config (minimal)
        $app['config']->set('permission.teams', false);
        $app['config']->set('permission.table_names', [
            'roles' => 'roles',
            'permissions' => 'permissions',
            'model_has_permissions' => 'model_has_permissions',
            'model_has_roles' => 'model_has_roles',
            'role_has_permissions' => 'role_has_permissions',
        ]);
        $app['config']->set('permission.column_names', [
            'model_morph_key' => 'model_id',
        ]);

        // Package config for fixtures
        $fixturesPolicies = __DIR__ . '/Fixtures/app/Policies';

        $app['config']->set('policy-permission-sync.policy_paths', [$fixturesPolicies]);
        $app['config']->set('policy-permission-sync.policy_namespaces', ['Tests\\Fixtures\\App\\Policies']);
        $app['config']->set('policy-permission-sync.policy_path_namespace_map', [
            $fixturesPolicies => 'Tests\\Fixtures\\App\\Policies',
        ]);
        $app['config']->set('policy-permission-sync.model_namespace', 'Tests\\Fixtures\\App\\Models');

        // Laravel auth
        $app['config']->set('auth.defaults.guard', 'web');
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
        $this->artisan('migrate')->run();
    }
}

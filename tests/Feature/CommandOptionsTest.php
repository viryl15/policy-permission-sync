<?php

namespace Tests\Feature;

use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CommandOptionsTest extends TestCase
{
    public function test_only_option_filters_resources(): void
    {
        Permission::truncate();

        $this->artisan('permissions:sync-policies --only=posts')
            ->assertExitCode(0);

        $postPerms = Permission::where('name', 'like', 'posts.%')->count();
        $this->assertGreaterThan(0, $postPerms);
    }

    public function test_except_option_filters_resources(): void
    {
        Permission::truncate();

        $this->artisan('permissions:sync-policies --except=posts')
            ->assertExitCode(0);

        $postPerms = Permission::where('name', 'like', 'posts.%')->count();
        $this->assertEquals(0, $postPerms);
    }

    public function test_guards_option_overrides_config(): void
    {
        Permission::truncate();

        $this->artisan('permissions:sync-policies --guards=web,api')
            ->assertExitCode(0);

        $webPerms = Permission::where('guard_name', 'web')->count();
        $apiPerms = Permission::where('guard_name', 'api')->count();

        $this->assertGreaterThan(0, $webPerms);
        $this->assertGreaterThan(0, $apiPerms);
    }

    public function test_prune_with_prefix_scoping(): void
    {
        config()->set('policy-permission-sync.prune_prefixes', ['posts']);

        Permission::truncate();
        Permission::create(['name' => 'posts.archived', 'guard_name' => 'web']);
        Permission::create(['name' => 'users.legacy', 'guard_name' => 'web']);

        $this->artisan('permissions:sync-policies --prune')
            ->assertExitCode(0);

        // posts.archived should be pruned (in scope)
        $this->assertFalse(Permission::where('name', 'posts.archived')->exists());

        // users.legacy should remain (not in scope)
        $this->assertTrue(Permission::where('name', 'users.legacy')->exists());
    }

    public function test_verbose_output(): void
    {
        Permission::truncate();

        $this->artisan('permissions:sync-policies --verbose')
            ->assertExitCode(0)
            ->expectsOutput('Guards: web');
    }

    public function test_sync_is_idempotent(): void
    {
        Permission::truncate();

        $this->artisan('permissions:sync-policies')->assertExitCode(0);
        $firstCount = Permission::count();

        $this->artisan('permissions:sync-policies')->assertExitCode(0);
        $secondCount = Permission::count();

        $this->artisan('permissions:sync-policies')->assertExitCode(0);
        $thirdCount = Permission::count();

        $this->assertEquals($firstCount, $secondCount);
        $this->assertEquals($secondCount, $thirdCount);
    }

    public function test_command_output_table_format(): void
    {
        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0)
            ->expectsOutputToContain('created')
            ->expectsOutputToContain('skipped')
            ->expectsOutputToContain('pruned');
    }
}

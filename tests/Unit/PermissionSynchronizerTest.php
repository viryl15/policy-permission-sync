<?php

namespace Tests\Unit;

use Tests\TestCase;
use Spatie\Permission\Models\Permission;
use VortexPanel\PolicyPermissionSync\PermissionSynchronizer;
use VortexPanel\PolicyPermissionSync\PermissionNameGenerator;
use VortexPanel\PolicyPermissionSync\DiscoveredPermission;

class PermissionSynchronizerTest extends TestCase
{
    protected PermissionSynchronizer $synchronizer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->synchronizer = new PermissionSynchronizer(new PermissionNameGenerator());
    }

    public function test_it_creates_new_permissions(): void
    {
        Permission::truncate();

        $discovered = [
            new DiscoveredPermission(
                policyClass: 'Tests\\Fixtures\\App\\Policies\\PostPolicy',
                modelClass: 'Tests\\Fixtures\\App\\Models\\Post',
                method: 'view',
                resource: 'posts',
                ability: 'view',
                permission: 'posts.view',
            ),
        ];

        $result = $this->synchronizer->sync($discovered, ['web']);

        $this->assertEquals(1, $result->created);
        $this->assertEquals(0, $result->skipped);
        $this->assertEquals(0, $result->pruned);

        $this->assertTrue(Permission::where('name', 'posts.view')->exists());
    }

    public function test_it_skips_existing_permissions(): void
    {
        Permission::truncate();
        Permission::create(['name' => 'posts.view', 'guard_name' => 'web']);

        $discovered = [
            new DiscoveredPermission(
                policyClass: 'Tests\\Fixtures\\App\\Policies\\PostPolicy',
                modelClass: 'Tests\\Fixtures\\App\\Models\\Post',
                method: 'view',
                resource: 'posts',
                ability: 'view',
                permission: 'posts.view',
            ),
        ];

        $result = $this->synchronizer->sync($discovered, ['web']);

        $this->assertEquals(0, $result->created);
        $this->assertEquals(1, $result->skipped);
        $this->assertEquals(0, $result->pruned);
    }

    public function test_dry_run_does_not_create_permissions(): void
    {
        Permission::truncate();

        $discovered = [
            new DiscoveredPermission(
                policyClass: 'Tests\\Fixtures\\App\\Policies\\PostPolicy',
                modelClass: 'Tests\\Fixtures\\App\\Models\\Post',
                method: 'view',
                resource: 'posts',
                ability: 'view',
                permission: 'posts.view',
            ),
        ];

        $result = $this->synchronizer->sync($discovered, ['web'], dryRun: true);

        $this->assertEquals(1, $result->created);
        $this->assertFalse(Permission::where('name', 'posts.view')->exists());
    }

    public function test_prune_removes_stale_permissions(): void
    {
        Permission::truncate();
        Permission::create(['name' => 'posts.view', 'guard_name' => 'web']);
        Permission::create(['name' => 'posts.stale', 'guard_name' => 'web']);

        $discovered = [
            new DiscoveredPermission(
                policyClass: 'Tests\\Fixtures\\App\\Policies\\PostPolicy',
                modelClass: 'Tests\\Fixtures\\App\\Models\\Post',
                method: 'view',
                resource: 'posts',
                ability: 'view',
                permission: 'posts.view',
            ),
        ];

        $result = $this->synchronizer->sync($discovered, ['web'], prune: true);

        $this->assertEquals(0, $result->created);
        $this->assertEquals(1, $result->skipped);
        $this->assertEquals(1, $result->pruned);

        $this->assertTrue(Permission::where('name', 'posts.view')->exists());
        $this->assertFalse(Permission::where('name', 'posts.stale')->exists());
    }

    public function test_prune_respects_exclude_list(): void
    {
        config()->set('policy-permission-sync.prune_exclude', ['posts.protected']);

        Permission::truncate();
        Permission::create(['name' => 'posts.view', 'guard_name' => 'web']);
        Permission::create(['name' => 'posts.protected', 'guard_name' => 'web']);

        $discovered = [
            new DiscoveredPermission(
                policyClass: 'Tests\\Fixtures\\App\\Policies\\PostPolicy',
                modelClass: 'Tests\\Fixtures\\App\\Models\\Post',
                method: 'view',
                resource: 'posts',
                ability: 'view',
                permission: 'posts.view',
            ),
        ];

        $result = $this->synchronizer->sync($discovered, ['web'], prune: true);

        $this->assertTrue(Permission::where('name', 'posts.protected')->exists());
    }

    public function test_extra_permissions_are_created(): void
    {
        config()->set('policy-permission-sync.extra_permissions', ['admin.access', 'super.admin']);

        Permission::truncate();

        $discovered = [];

        $result = $this->synchronizer->sync($discovered, ['web']);

        $this->assertEquals(2, $result->created);
        $this->assertTrue(Permission::where('name', 'admin.access')->exists());
        $this->assertTrue(Permission::where('name', 'super.admin')->exists());
    }

    public function test_multiple_guards_are_supported(): void
    {
        Permission::truncate();

        $discovered = [
            new DiscoveredPermission(
                policyClass: 'Tests\\Fixtures\\App\\Policies\\PostPolicy',
                modelClass: 'Tests\\Fixtures\\App\\Models\\Post',
                method: 'view',
                resource: 'posts',
                ability: 'view',
                permission: 'posts.view',
            ),
        ];

        $result = $this->synchronizer->sync($discovered, ['web', 'api']);

        $this->assertEquals(2, $result->created);
        $this->assertTrue(Permission::where('name', 'posts.view')->where('guard_name', 'web')->exists());
        $this->assertTrue(Permission::where('name', 'posts.view')->where('guard_name', 'api')->exists());
    }
}

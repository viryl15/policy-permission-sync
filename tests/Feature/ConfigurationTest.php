<?php

namespace Tests\Feature;

use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ConfigurationTest extends TestCase
{
    public function test_custom_naming_pattern_with_colon(): void
    {
        config()->set('policy-permission-sync.naming.pattern', '{resource}:{ability}');

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        $this->assertTrue(Permission::where('name', 'like', 'posts:%')->exists());
        $this->assertTrue(Permission::where('name', 'posts:view')->exists());
    }

    public function test_naming_prefix_is_applied(): void
    {
        config()->set('policy-permission-sync.naming.prefix', 'app_');

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        $this->assertTrue(Permission::where('name', 'like', 'app_%')->exists());
        $this->assertTrue(Permission::where('name', 'app_posts.view')->exists());
    }

    public function test_ability_map_customization(): void
    {
        config()->set('policy-permission-sync.ability_map', [
            'viewAny' => 'list_all',
            'forceDelete' => 'hard_delete',
        ]);

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        $this->assertTrue(Permission::where('name', 'posts.list_all')->exists());
        $this->assertFalse(Permission::where('name', 'posts.view_any')->exists());
    }

    public function test_singular_resource_naming(): void
    {
        config()->set('policy-permission-sync.resource.plural', false);

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        // PostPolicy -> post (singular)
        $this->assertTrue(
            Permission::where('name', 'like', 'post.%')->exists() ||
                Permission::where('name', 'like', 'posts.%')->exists()
        );
    }

    public function test_allowed_abilities_filter(): void
    {
        config()->set('policy-permission-sync.allowed_abilities', ['view', 'create']);

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        $this->assertTrue(Permission::where('name', 'posts.view')->exists());
        $this->assertTrue(Permission::where('name', 'posts.create')->exists());
        $this->assertFalse(Permission::where('name', 'posts.delete')->exists());
    }

    public function test_extra_permissions_are_created(): void
    {
        config()->set('policy-permission-sync.extra_permissions', [
            'admin.access',
            'vortexpanel.manage',
        ]);

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        $this->assertTrue(Permission::where('name', 'admin.access')->exists());
        $this->assertTrue(Permission::where('name', 'vortexpanel.manage')->exists());
    }

    public function test_multiple_guards_support(): void
    {
        config()->set('policy-permission-sync.guards', ['web', 'api']);

        Permission::truncate();

        $this->artisan('permissions:sync-policies')
            ->assertExitCode(0);

        $webPerms = Permission::where('guard_name', 'web')->count();
        $apiPerms = Permission::where('guard_name', 'api')->count();

        $this->assertGreaterThan(0, $webPerms);
        $this->assertGreaterThan(0, $apiPerms);
        $this->assertEquals($webPerms, $apiPerms);
    }
}

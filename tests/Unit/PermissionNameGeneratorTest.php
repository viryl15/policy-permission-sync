<?php

namespace Tests\Unit;

use Tests\TestCase;
use Tests\Fixtures\App\Models\Post;
use Tests\Fixtures\App\Policies\PostPolicy;
use VortexPanel\PolicyPermissionSync\PermissionNameGenerator;

class PermissionNameGeneratorTest extends TestCase
{
    public function test_it_maps_policy_methods_to_abilities(): void
    {
        $g = new PermissionNameGenerator();

        $this->assertSame('view_any', $g->abilityFromMethod('viewAny'));
        $this->assertSame('force_delete', $g->abilityFromMethod('forceDelete'));
        $this->assertSame('custom_ability', $g->abilityFromMethod('customAbility'));
    }

    public function test_it_builds_resource_prefixes(): void
    {
        $g = new PermissionNameGenerator();

        $this->assertSame('posts', $g->resourceFromModelOrPolicy(Post::class, PostPolicy::class));
        $this->assertSame('posts', $g->resourceFromModelOrPolicy(null, PostPolicy::class));
    }

    public function test_it_can_customize_permission_naming_pattern_and_parse_resource(): void
    {
        config()->set('policy-permission-sync.naming.prefix', 'admin.');
        config()->set('policy-permission-sync.naming.pattern', '{ability}:{resource}');

        $g = new PermissionNameGenerator();

        $name = $g->permission('posts', 'view_any');
        $this->assertSame('admin.view_any:posts', $name);
        $this->assertSame('posts', $g->resourceFromPermission($name));
    }
}

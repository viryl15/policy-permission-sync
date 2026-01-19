<?php

namespace Tests\Unit;

use Tests\TestCase;
use Tests\Fixtures\App\Models\Post;
use Tests\Fixtures\App\Policies\PostPolicy;
use VortexPanel\PolicyPermissionSync\PolicyScanner;
use VortexPanel\PolicyPermissionSync\DiscoveredPermission;

class PolicyScannerTest extends TestCase
{
    public function test_it_discovers_abilities_from_policies(): void
    {
        $scanner = new PolicyScanner();

        $discovered = $scanner->discover();

        $this->assertNotEmpty($discovered);
        $this->assertContainsOnlyInstancesOf(DiscoveredPermission::class, $discovered);

        $permissionNames = array_map(fn($d) => $d->permission, $discovered);

        $this->assertContains('posts.view_any', $permissionNames);
        $this->assertContains('posts.view', $permissionNames);
        $this->assertContains('posts.create', $permissionNames);
        $this->assertContains('posts.update', $permissionNames);
        $this->assertContains('posts.delete', $permissionNames);
    }

    public function test_it_filters_by_only_resources(): void
    {
        $scanner = new PolicyScanner();

        $discovered = $scanner->discover(onlyResources: ['posts']);

        $resources = array_unique(array_map(fn($d) => $d->resource, $discovered));

        $this->assertCount(1, $resources);
        $this->assertContains('posts', $resources);
    }

    public function test_it_filters_by_except_resources(): void
    {
        // This test assumes there are multiple policies
        // For now, we only have PostPolicy, so it should return empty
        $scanner = new PolicyScanner();

        $discovered = $scanner->discover(exceptResources: ['posts']);

        $resources = array_map(fn($d) => $d->resource, $discovered);

        $this->assertNotContains('posts', $resources);
    }

    public function test_it_respects_allowed_abilities_config(): void
    {
        config()->set('policy-permission-sync.allowed_abilities', ['view', 'create']);

        $scanner = new PolicyScanner();
        $discovered = $scanner->discover();

        $abilities = array_map(fn($d) => $d->ability, $discovered);

        // Should only contain view and create
        $this->assertContains('view', $abilities);
        $this->assertContains('create', $abilities);

        // Should not contain others
        $this->assertNotContains('view_any', $abilities);
        $this->assertNotContains('delete', $abilities);
    }

    public function test_it_extracts_correct_resource_from_policy(): void
    {
        $scanner = new PolicyScanner();

        $discovered = $scanner->discover();

        foreach ($discovered as $perm) {
            if ($perm->policyClass === PostPolicy::class) {
                $this->assertSame('posts', $perm->resource);
                $this->assertSame(Post::class, $perm->modelClass);
            }
        }
    }

    public function test_discovered_permission_structure(): void
    {
        $scanner = new PolicyScanner();

        $discovered = $scanner->discover();

        foreach ($discovered as $perm) {
            $this->assertInstanceOf(DiscoveredPermission::class, $perm);
            $this->assertNotEmpty($perm->permission);
            $this->assertNotEmpty($perm->resource);
            $this->assertNotEmpty($perm->ability);
            $this->assertNotEmpty($perm->policyClass);
            $this->assertNotEmpty($perm->method);
        }
    }
}

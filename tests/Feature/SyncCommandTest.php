<?php

namespace Tests\Feature;

use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SyncCommandTest extends TestCase
{
    public function test_dry_run_does_not_write_to_database(): void
    {
        $this->assertSame(0, Permission::query()->count());

        $this->artisan('permissions:sync-policies --dry-run')
            ->assertExitCode(0);

        $this->assertSame(0, Permission::query()->count());
    }

    public function test_sync_creates_permissions_and_prunes_stale_ones(): void
    {
        Permission::create(['name' => 'posts.restore', 'guard_name' => 'web']);
        $this->assertSame(1, Permission::query()->count());

        $this->artisan('permissions:sync-policies --prune')
            ->assertExitCode(0);

        $names = Permission::query()->orderBy('name')->pluck('name')->all();

        $this->assertContains('posts.view_any', $names);
        $this->assertContains('posts.view', $names);
        $this->assertContains('posts.create', $names);
        $this->assertContains('posts.update', $names);
        $this->assertContains('posts.delete', $names);

        $this->assertNotContains('posts.restore', $names);
    }
}

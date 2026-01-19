<?php

namespace VortexPanel\PolicyPermissionSync;

use Spatie\Permission\PermissionRegistrar;

class PermissionSynchronizer
{
    public function __construct(protected PermissionNameGenerator $names)
    {
    }

    /**
     * @param DiscoveredPermission[] $discovered
     */
    public function sync(array $discovered, array $guards, bool $dryRun = false, bool $prune = false, bool $verbose = false): SyncResult
    {
        $result = new SyncResult();

        $permissionModel = (string) config('policy-permission-sync.permission_model', \Spatie\Permission\Models\Permission::class);
        $extra = array_values(array_filter((array) config('policy-permission-sync.extra_permissions', [])));

        $desired = array_values(array_unique(array_merge(
            array_map(fn (DiscoveredPermission $d) => $d->permission, $discovered),
            $extra
        )));
        sort($desired);

        $excludeFromPrune = array_values(array_filter((array) config('policy-permission-sync.prune_exclude', [])));

        $resourcesInScope = array_values(array_unique(array_map(
            fn (DiscoveredPermission $d) => $d->resource,
            $discovered
        )));
        sort($resourcesInScope);

        foreach ($guards as $guard) {
            $existing = $permissionModel::query()
                ->where('guard_name', $guard)
                ->pluck('name')
                ->all();

            $existingSet = array_fill_keys($existing, true);

            foreach ($desired as $name) {
                if (isset($existingSet[$name])) {
                    $result->skipped++;
                    continue;
                }

                if (! $dryRun) {
                    // Uses Spatie's safe helper
                    $permissionModel::findOrCreate($name, $guard);
                }

                $result->created++;
                $result->createdNames[] = $name;
            }

            if ($prune) {
                $result = $this->prune($result, $existing, $desired, $excludeFromPrune, $resourcesInScope, $guard, $permissionModel, $dryRun);
            }
        }

        if (! $dryRun) {
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        }

        return $result;
    }

    /**
     * @param string[] $existing
     * @param string[] $desired
     */
    protected function prune(SyncResult $result, array $existing, array $desired, array $exclude, array $resourcesInScope, string $guard, string $permissionModel, bool $dryRun): SyncResult
    {
        $desiredSet = array_fill_keys($desired, true);

        $prefixes = array_values(array_filter((array) config('policy-permission-sync.prune_prefixes', [])));
        if ($prefixes === []) {
            // Best default: use discovered resources (does not depend on name format)
            $prefixes = $resourcesInScope;
        }

        if ($prefixes === []) {
            return $result;
        }

        foreach ($existing as $name) {
            if (isset($desiredSet[$name])) {
                continue;
            }
            if (in_array($name, $exclude, true)) {
                continue;
            }
            $resource = $this->names->resourceFromPermission($name);
            if (! $resource) {
                continue;
            }
            if (! in_array($resource, $prefixes, true)) {
                continue;
            }

            if (! $dryRun) {
                $permissionModel::query()->where('guard_name', $guard)->where('name', $name)->delete();
            }

            $result->pruned++;
            $result->prunedNames[] = $name;
        }

        return $result;
    }
}

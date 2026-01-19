<?php

namespace VortexPanel\PolicyPermissionSync;

use Illuminate\Support\Str;

class PermissionNameGenerator
{
    public function abilityFromMethod(string $method): string
    {
        $map = (array) config('policy-permission-sync.ability_map', []);
        if (isset($map[$method])) {
            return (string) $map[$method];
        }

        // viewAny -> view_any, forceDelete -> force_delete
        return Str::snake($method);
    }

    public function modelFromPolicy(string $policyClass): ?string
    {
        $explicit = (array) config('policy-permission-sync.policy_model_map', []);
        if (isset($explicit[$policyClass])) {
            return $explicit[$policyClass];
        }

        $basePolicy = class_basename($policyClass);
        if (! Str::endsWith($basePolicy, 'Policy')) {
            return null;
        }

        $modelBase = Str::beforeLast($basePolicy, 'Policy');
        $modelNs = (string) config('policy-permission-sync.model_namespace', 'App\\Models');

        $modelClass = $modelNs . '\\' . $modelBase;

        return class_exists($modelClass) ? $modelClass : null;
    }

    public function resourceFromModelOrPolicy(?string $modelClass, string $policyClass): string
    {
        $resourceConfig = (array) config('policy-permission-sync.resource', []);
        $snake = (bool) ($resourceConfig['snake'] ?? true);
        $plural = (bool) ($resourceConfig['plural'] ?? true);

        $base = $modelClass ? class_basename($modelClass) : class_basename($policyClass);
        $base = Str::endsWith($base, 'Policy') ? Str::beforeLast($base, 'Policy') : $base;

        $resource = $snake ? Str::snake($base) : $base;
        $resource = $plural ? Str::plural($resource) : $resource;

        return $resource;
    }

    public function permission(string $resource, string $ability): string
    {
        $naming = (array) config('policy-permission-sync.naming', []);
        $prefix = (string) ($naming['prefix'] ?? '');
        $pattern = (string) ($naming['pattern'] ?? '{resource}.{ability}');

        $name = strtr($pattern, [
            '{resource}' => $resource,
            '{ability}' => $ability,
        ]);

        return $prefix . $name;
    }

    /**
     * Best-effort extraction of a resource token from an existing permission name.
     *
     * Used for scoped pruning.
     */
    public function resourceFromPermission(string $permissionName): ?string
    {
        $regex = $this->permissionPatternRegex();
        if ($regex === null) {
            return null;
        }

        if (! preg_match($regex, $permissionName, $m)) {
            return null;
        }

        return isset($m['resource']) ? (string) $m['resource'] : null;
    }

    protected function permissionPatternRegex(): ?string
    {
        $naming = (array) config('policy-permission-sync.naming', []);
        $prefix = (string) ($naming['prefix'] ?? '');
        $pattern = (string) ($naming['pattern'] ?? '{resource}.{ability}');

        $fullPattern = $prefix . $pattern;
        if (! str_contains($fullPattern, '{resource}')) {
            return null;
        }

        $escaped = preg_quote($fullPattern, '/');
        $escaped = str_replace('\{resource\}', '(?P<resource>.+?)', $escaped);
        $escaped = str_replace('\{ability\}', '(?P<ability>.+?)', $escaped);

        return '/^' . $escaped . '$/';
    }
}

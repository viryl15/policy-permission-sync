<?php

namespace VortexPanel\PolicyPermissionSync;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionMethod;

class PolicyScanner
{
    public function __construct(
        protected ?Filesystem $files = null,
        protected ?PermissionNameGenerator $names = null,
    ) {
        $this->files = $this->files ?: new Filesystem();
        $this->names = $this->names ?: new PermissionNameGenerator();
    }

    /**
     * @return DiscoveredPermission[]
     */
    public function discover(array $onlyResources = [], array $exceptResources = []): array
    {
        $pairs = $this->policyPathNamespacePairs();

        $policyClasses = [];
        foreach ($pairs as $pair) {
            [$path, $namespace] = $pair;
            foreach ($this->classesInPath($path, $namespace) as $fqcn) {
                $policyClasses[] = $fqcn;
            }
        }

        $policyClasses = array_values(array_unique(array_filter($policyClasses, 'class_exists')));

        $allowed = (array) config('policy-permission-sync.allowed_abilities', []);
        $allowed = array_values(array_unique($allowed));

        $out = [];
        foreach ($policyClasses as $policyClass) {
            $modelClass = $this->names->modelFromPolicy($policyClass);
            $resource = $this->names->resourceFromModelOrPolicy($modelClass, $policyClass);

            if ($onlyResources !== [] && ! in_array($resource, $onlyResources, true)) {
                continue;
            }
            if ($exceptResources !== [] && in_array($resource, $exceptResources, true)) {
                continue;
            }

            $ref = new ReflectionClass($policyClass);
            foreach ($ref->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->isConstructor() || $method->isDestructor() || $method->isStatic()) {
                    continue;
                }

                $name = $method->getName();
                if ($name === 'before') {
                    continue;
                }

                if (! in_array($name, $allowed, true)) {
                    continue;
                }

                $ability = $this->names->abilityFromMethod($name);
                $permission = $this->names->permission($resource, $ability);

                $out[] = new DiscoveredPermission(
                    policyClass: $policyClass,
                    modelClass: $modelClass,
                    method: $name,
                    resource: $resource,
                    ability: $ability,
                    permission: $permission,
                );
            }
        }

        // Keep deterministic output order
        usort($out, fn (DiscoveredPermission $a, DiscoveredPermission $b) => strcmp($a->permission, $b->permission));

        return $out;
    }

    /**
     * @return array<int, array{0:string,1:string}>
     */
    protected function policyPathNamespacePairs(): array
    {
        $paths = array_values(array_filter((array) config('policy-permission-sync.policy_paths', [])));
        $namespaces = array_values(array_filter((array) config('policy-permission-sync.policy_namespaces', [])));
        $map = (array) config('policy-permission-sync.policy_path_namespace_map', []);

        $pairs = [];

        // From explicit paths
        foreach ($paths as $path) {
            $path = rtrim($path, DIRECTORY_SEPARATOR);
            $namespace = $map[$path] ?? null;

            // If not mapped, try a best-effort guess
            if (! $namespace && count($namespaces) === 1) {
                $namespace = $namespaces[0];
            }
            if (! $namespace && Str::contains($path, DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Policies')) {
                $namespace = 'App\\Policies';
            }

            if ($namespace && $this->files->isDirectory($path)) {
                $pairs[] = [$path, $namespace];
            }
        }

        // From namespaces (derive app/ paths)
        foreach ($namespaces as $ns) {
            $path = $this->guessPathFromNamespace($ns);
            if ($path && $this->files->isDirectory($path)) {
                $pairs[] = [$path, $ns];
            }
        }

        // Unique by path+namespace
        $unique = [];
        foreach ($pairs as [$p, $n]) {
            $key = $p . '|' . $n;
            $unique[$key] = [$p, $n];
        }

        return array_values($unique);
    }

    protected function guessPathFromNamespace(string $namespace): ?string
    {
        // Most common: App\Policies -> app/Policies
        if (Str::startsWith($namespace, 'App\\')) {
            $relative = Str::after($namespace, 'App\\');
            $relative = str_replace('\\', DIRECTORY_SEPARATOR, $relative);
            return app_path($relative);
        }

        return null;
    }

    /**
     * @return string[]
     */
    protected function classesInPath(string $path, string $namespace): array
    {
        $files = $this->files->allFiles($path);

        $classes = [];
        foreach ($files as $file) {
            $filename = $file->getFilename();
            if (! Str::endsWith($filename, 'Policy.php')) {
                continue;
            }

            $classBase = Str::beforeLast($filename, '.php');
            $classes[] = $namespace . '\\' . $classBase;
        }

        return $classes;
    }
}

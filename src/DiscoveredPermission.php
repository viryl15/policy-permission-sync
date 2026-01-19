<?php

namespace VortexPanel\PolicyPermissionSync;

final class DiscoveredPermission
{
    public function __construct(
        public readonly string $policyClass,
        public readonly ?string $modelClass,
        public readonly string $method,
        public readonly string $resource,
        public readonly string $ability,
        public readonly string $permission
    ) {}
}

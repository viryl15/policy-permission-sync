<?php

namespace VortexPanel\PolicyPermissionSync;

final class SyncResult
{
    public function __construct(
        public int $created = 0,
        public int $skipped = 0,
        public int $pruned = 0,
        /** @var string[] */
        public array $createdNames = [],
        /** @var string[] */
        public array $prunedNames = [],
    ) {}
}

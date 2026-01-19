<?php

namespace VortexPanel\PolicyPermissionSync\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use VortexPanel\PolicyPermissionSync\PolicyScanner;
use VortexPanel\PolicyPermissionSync\PermissionSynchronizer;

class SyncPoliciesCommand extends Command
{
    protected $signature = 'permissions:sync-policies
        {--dry-run : Preview changes without writing to the database}
        {--prune : Delete stale permissions (only within scope)}
        {--guards= : Comma-separated list of guards (e.g. web,api)}
        {--only= : Comma-separated list of resources to include (e.g. posts,users)}
        {--except= : Comma-separated list of resources to exclude}
        {--details : Show each created/pruned permission name}';

    protected $description = 'Sync permissions from Laravel Policies into Spatie permissions using configured naming.';

    public function handle(PolicyScanner $scanner, PermissionSynchronizer $sync): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $prune = (bool) $this->option('prune');

        $guards = $this->csvOption('guards');
        if ($guards === []) {
            $guards = array_values(array_filter((array) config('policy-permission-sync.guards', [])));
        }
        if ($guards === []) {
            $guards = [(string) config('auth.defaults.guard', 'web')];
        }

        $only = $this->csvOption('only');
        $except = $this->csvOption('except');
        $details = (bool) $this->option('details') || $this->output->isVerbose();

        $discovered = $scanner->discover($only, $except);

        if ($discovered === []) {
            $this->warn('No policy abilities discovered. Check your config (policy_paths / policy_namespaces).');
            return self::SUCCESS;
        }

        $resources = array_values(array_unique(array_map(fn ($d) => $d->resource, $discovered)));
        sort($resources);

        $this->line('Guards: <info>' . implode(', ', $guards) . '</info>');
        $this->line('Resources in scope: <info>' . implode(', ', $resources) . '</info>');
        $this->line('Discovered abilities: <info>' . count($discovered) . '</info>');

        $result = $sync->sync($discovered, $guards, $dryRun, $prune, $details);

        $this->newLine();
        $this->table(['Action', 'Count'], [
            ['created', $result->created],
            ['skipped', $result->skipped],
            ['pruned', $result->pruned],
        ]);

        if ($dryRun) {
            $this->info('Dry run: no database changes were made.');
        }

        if ($details) {
            if ($result->createdNames !== []) {
                $this->newLine();
                $this->info('Created:');
                foreach ($result->createdNames as $name) {
                    $this->line('  + ' . $name);
                }
            }

            if ($result->prunedNames !== []) {
                $this->newLine();
                $this->warn('Pruned:');
                foreach ($result->prunedNames as $name) {
                    $this->line('  - ' . $name);
                }
            }
        }

        return self::SUCCESS;
    }

    /** @return string[] */
    protected function csvOption(string $key): array
    {
        $raw = (string) ($this->option($key) ?? '');
        $raw = trim($raw);

        if ($raw === '') {
            return [];
        }

        return array_values(array_filter(array_map(
            fn (string $v) => Str::of($v)->trim()->toString(),
            explode(',', $raw)
        )));
    }
}

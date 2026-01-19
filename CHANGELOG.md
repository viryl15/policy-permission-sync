# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned Features
- Gate scanner (support for `Gate::define()`)
- Export/Import permissions to JSON
- Diff command to preview changes
- Audit command for stale permissions
- Metadata tracking (store policy source)
- Role seeder integration
- Multi-tenant support
- Filament plugin for UI management
- Pre-commit hook for sync validation
- Permission dependency graph visualization
- Translation support for human-readable names

## [1.0.0] - 2026-01-19

### Added
- Initial public release 🎉
- Policy scanning from configurable namespaces and paths
- Deterministic permission naming with dot-style convention (`resource.ability`)
- Spatie permission synchronization and upsert
- Dry-run mode for safe preview of changes
- Prune functionality for safe removal of stale permissions
- Multiple guard support for complex applications
- Highly configurable via publishable config file:
  - Custom permission naming patterns
  - Prefix customization
  - Ability mapping
  - Resource naming (plural/singular, snake_case)
  - Model namespace configuration
  - Policy-to-model mapping
  - Extra permissions support
- CLI command `permissions:sync-policies` with options:
  - `--dry-run`: Preview changes without database modifications
  - `--prune`: Remove permissions no longer in policies
  - `--only=resources`: Sync only specific resources
  - `--except=resources`: Exclude specific resources
  - `--guards=web,api`: Override configured guards
  - `--verbose`: Show detailed output
- Automatic permission cache clearing via Spatie PermissionRegistrar
- Comprehensive test coverage:
  - 32 tests covering all functionality
  - Unit tests for name generation, scanning, synchronization
  - Feature tests for command options and configuration
  - 100% passing test suite
- Full documentation:
  - README with examples and configuration
  - API documentation in code
  - Integration examples
- GitHub Actions CI/CD ready
- MIT License for open source use

### Features

#### PolicyScanner
- Discover policies from filesystem or namespaces
- Extract public methods matching allowed abilities
- Infer model class from policy class name
- Filter by allowed abilities configuration

#### PermissionNameGenerator
- Convert camelCase ability names to snake_case
- Generate resource names from model or policy classes
- Support plural/singular resource naming
- Custom naming patterns with token substitution
- Optional permission prefix support

#### PermissionSynchronizer
- Create new permissions from discovered abilities
- Skip permissions that already exist
- Optionally prune stale permissions
- Support multiple guards in single run
- Dry-run mode for safe testing
- Create extra permissions from configuration

#### SyncPoliciesCommand
- User-friendly console command
- Progress output with action counts
- Detailed results table showing created/skipped/pruned
- Filter options for fine-grained control
- Comprehensive error handling

### Requirements
- PHP 8.1 or higher
- Laravel 10, 11, or 12
- Spatie Laravel Permission 6.0+

### Installation
```bash
composer require vortexpanel/policy-permission-sync
php artisan vendor:publish --tag=policy-permission-sync-config
php artisan permissions:sync-policies
```

### Configuration
Edit `config/policy-permission-sync.php` to customize:
- Policy discovery paths and namespaces
- Permission naming pattern and prefix
- Ability mappings and filters
- Model namespace and mappings
- Guards to sync
- Pruning strategy and exclusions
- Extra permissions to always create

### Safety Features
- Non-destructive by default (creates/updates only)
- Permissions deleted only with explicit `--prune` flag
- Dry-run mode for testing before applying changes
- Exclude list to protect specific permissions from pruning
- Clear console output showing what will happen

### Known Limitations
- Currently syncs Policies only (Gates support coming soon)
- Single-tenant only (multi-tenant in v1.1)
- Does not auto-assign permissions to roles
- No UI for permission management (use Filament/Nova/VortexPanel)

### Breaking Changes
None - this is the initial release

### Contributors
- VortexPanel Team (@vortexpanel)

---

## Version Bumping

This project follows [Semantic Versioning](https://semver.org/):

- **PATCH** (1.0.x): Bug fixes, documentation
- **MINOR** (1.x.0): New features (backward compatible)
- **MAJOR** (x.0.0): Breaking changes

---

For more information, see [README.md](README.md) and [CONTRIBUTING.md](CONTRIBUTING.md).

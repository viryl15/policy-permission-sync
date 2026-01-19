# Security Policy

## Supported Versions

| Version | Supported          |
|---------|--------------------|
| 1.x     | :white_check_mark: |
| < 1.0   | :x:                |

## Reporting a Vulnerability

**Please do not open public GitHub issues for security vulnerabilities.**

Instead, please report security issues to: **security@vortexpanel.com**

Include:
- Description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if any)

We will respond within **48 hours** and work with you responsibly.

## Security Features

This package is designed with security in mind:

### Safe by Default
- ✅ Non-destructive operations (creates/updates only)
- ✅ Permissions deleted only with explicit `--prune` flag
- ✅ Dry-run mode for testing changes safely
- ✅ No external API calls or network requests
- ✅ No sensitive data logging

### Input Validation
- ✅ Configuration validation
- ✅ Ability filtering based on whitelist
- ✅ Guard name validation
- ✅ Resource name sanitization

### Database Safety
- ✅ Spatie permission integration (battle-tested)
- ✅ Transactions for atomic operations
- ✅ Proper authorization checks
- ✅ No SQL injection vulnerabilities (uses Eloquent)

### Dependency Security
- ✅ Only depends on Laravel and Spatie (well-maintained)
- ✅ Regular dependency updates
- ✅ Composer lock file for reproducible builds
- ✅ No unnecessary dependencies

## Best Practices

When using Policy-Permission-Sync:

### On Production Servers
```bash
# Always preview first
php artisan permissions:sync-policies --dry-run

# Review the output carefully
# Then run the actual sync
php artisan permissions:sync-policies

# Only use prune when confident
php artisan permissions:sync-policies --prune
```

### In CI/CD Pipelines
```bash
# Run sync automatically on deployment
php artisan permissions:sync-policies

# Use --dry-run in pre-deploy checks
php artisan permissions:sync-policies --dry-run

# Verify in staging before production
```

### Configuration Management
```php
// Store sensitive config in .env
'guards' => explode(',', env('PERMISSION_GUARDS', 'web')),

// Use strong model namespace mappings
'model_namespace' => env('MODEL_NAMESPACE', 'App\\Models'),
```

## Vulnerability Disclosure

If you discover a security vulnerability, please follow responsible disclosure:

1. **Email** the security team immediately
2. **Do not** post on public forums or social media
3. **Provide** sufficient details for reproduction
4. **Allow** time for a fix (typically 30-90 days)
5. **Coordinate** with us on disclosure timing

## Security Updates

We monitor:
- Laravel security releases
- Spatie permission updates
- PHP vulnerabilities
- Composer dependency alerts

Subscribe to GitHub releases for security updates:
https://github.com/vortexpanel/policy-permission-sync/releases

## Compliance

This package:
- ✅ Does not store personal data
- ✅ Does not track users
- ✅ Does not make external requests
- ✅ Complies with GDPR (no data collection)
- ✅ Works offline (no cloud dependencies)

## Support

For security questions (non-vulnerability): security@vortexpanel.com

For general support: support@vortexpanel.com

---

Thank you for helping keep Policy-Permission-Sync secure! 🔒

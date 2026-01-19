# Contributing

Thank you for considering contributing to Policy-Permission-Sync! 🙌

We're excited to have community contributions. Here's how to get started:

## Getting Started

### Prerequisites
- PHP 8.1+
- Laravel 10+
- Composer

### Setup Development Environment

```bash
# Clone the repository
git clone https://github.com/vortexpanel/policy-permission-sync.git
cd policy-permission-sync

# Install dependencies
composer install

# Run tests to ensure everything works
composer test
```

## Development Workflow

### 1. Create a Feature Branch

```bash
git checkout -b feature/your-feature-name
# or for bug fixes
git checkout -b fix/your-bug-fix
```

### 2. Make Your Changes

- Write clean, readable code
- Follow PSR-12 coding standard
- Add tests for new functionality
- Update documentation as needed

### 3. Test Your Changes

```bash
# Run all tests
composer test

# Run static analysis
composer analyse

# Run both tests and analysis
composer check
```

### 4. Commit and Push

```bash
# Commit with descriptive message
git commit -m "Add feature: descriptive message

- Detail 1
- Detail 2"

# Push to your fork
git push origin feature/your-feature-name
```

### 5. Create a Pull Request

1. Go to GitHub and create a PR from your branch
2. Use a clear title and description
3. Reference any related issues
4. Wait for review

## Code Guidelines

### Style
- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/)
- Use 4 spaces for indentation
- Use meaningful variable names
- Add docblocks for public methods

### Testing
- Write tests for all features
- Aim for >90% code coverage
- Use descriptive test names
- Test edge cases and error conditions

### Documentation
- Update README for user-facing changes
- Add comments for complex logic
- Update CHANGELOG
- Add examples if applicable

## Areas for Contribution

### High Priority
- [ ] Bug fixes
- [ ] Performance improvements
- [ ] Documentation improvements
- [ ] Test coverage improvements

### Feature Ideas (See FEATURES_AND_ROADMAP.md)
- Export/Import commands
- Diff command
- Audit command
- Role seeder integration
- Gate scanner
- Route scanner
- Metadata tracking
- UI plugins

## Pull Request Process

1. **Title**: Clear, concise description
   ```
   Add: Export permissions to JSON
   Fix: Handle empty policy namespaces
   ```

2. **Description**: Include:
   - What problem does it solve?
   - How does it work?
   - Any breaking changes?
   - Related issues (fixes #123)

3. **Tests**: All tests must pass
   ```bash
   composer check
   ```

4. **Documentation**: Update relevant docs

5. **Review**: Be responsive to feedback

## Development Tips

### Running Specific Tests
```bash
# Run a single test file
composer test tests/Unit/PermissionNameGeneratorTest.php

# Run a single test method
./vendor/bin/phpunit tests/Unit/PermissionNameGeneratorTest.php --filter=test_it_maps_policy_methods

# Run feature tests only
composer test tests/Feature/
```

### Code Analysis
```bash
# Run PHPStan
composer analyse

# Show all issues
composer analyse -- --level=9
```

### Interactive Testing
```bash
# Create a test app for manual testing
cd tests/Fixtures/app
php artisan tinker
```

## Reporting Issues

### Bug Reports
Please include:
- PHP and Laravel versions
- Exact error message
- Steps to reproduce
- Expected behavior
- Actual behavior

### Feature Requests
Please include:
- Use case/motivation
- Proposed solution
- Alternatives considered
- Examples if applicable

## Code Review

We aim to review PRs within 48 hours. Reviews may ask for:
- Test additions
- Documentation updates
- Style improvements
- Performance concerns
- Breaking change discussions

Be open to feedback! 🙏

## License

By contributing, you agree that your contributions will be licensed under MIT License.

## Questions?

- Open an issue for discussion
- Check existing discussions first
- Ask on Laravel Discord communities
- Email: support@vortexpanel.com

---

Thank you for making Policy-Permission-Sync better! 🚀

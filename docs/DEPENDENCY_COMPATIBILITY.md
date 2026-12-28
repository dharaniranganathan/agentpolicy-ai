# Dependency compatibility

## PHP and PHPUnit

- The application currently supports PHP `^8.2`.
- GitHub Actions runs the Laravel test suite on PHP `8.3`.
- PHPUnit `12.5` is the compatible upgrade line for that CI runtime.
- PHPUnit `13.5` requires PHP `8.4.1` or newer and must not be selected until the application's supported PHP floor and CI runtime are deliberately upgraded.

When changing Composer constraints, resolve dependencies from the repository's `composer.json`; do not reuse the default lock file copied from the temporary Laravel scaffold.

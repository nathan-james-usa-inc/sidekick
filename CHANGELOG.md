# Changelog

All notable changes to `sidekick` will be documented in this file.

## 5.0.1

- Fix models using `Ordered` or `CascadeUpdate` throwing a `LogicException` on Laravel 13. Both traits called `observe()` while the model was booting, and `observe()` creates a model instance, which Laravel 13 refuses during boot. Where Eloquent has `whenBooted()`, the observer is now added once the model has booted; older versions keep the previous call.

## 5.0.0

- **Sidekick 5.0.0 drops PHP 8.0 support.** PHP 8.1 is the new minimum. PHP 8.0 is end-of-life and below the minimum for Laravel 10.
- **Replace the legacy model attribute trait before upgrading to Laravel 11.3 or later.** On Eloquent models using Sidekick's `ModelHasAttribute` trait, switch to `ModelHasArrayableAttribute` and change calls to Sidekick's `hasAttribute()` to `hasArrayableAttribute()`. The replacement preserves the same lookup. Laravel 11.3 adds a conflicting Eloquent method. [Laravel upgrade guide](README.md#upgrading-to-laravel-113-or-later)
- Install this release by adding the fork as a VCS repository in your project's Composer configuration. [Installation guide](README.md#installation)
- Allow Illuminate contracts 9 through 13. Use Laravel 13.44 or later on PHP 8.6.
- Express StatsD support as `^3.0`, which includes 3.2.3. That release fixes the implicit nullable parameter on `Client::memory()`. The implicit nullable parameter on `Connection\TcpSocketException` remains upstream.
- Keep `jdorn/sql-formatter` to preserve query formatting. Doctrine changed whitespace in all three sample queries. Keep the current Flysystem S3 adapter and Laravel Package Tools ranges.
- Preserve whole-millisecond debounce waits with Carbon 2 and 3. Explicit conversion avoids the PHP deprecation for implicit conversion of fractional results to integers.
- Expand Testbench and PHPUnit coverage across the supported PHP and Laravel pairs. Composer advisory exceptions for Laravel 9 through 11 and Carbon 2 apply only in the legacy test jobs. Advisory reporting remains enabled.
- Upgrade Psalm with a baseline of existing findings, streamline the test runner, and update the development image to PHP 8.6 with opt-in Xdebug.

## 0.0.1 - 2021-06-17
- initial release

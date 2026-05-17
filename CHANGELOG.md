# Changelog

All notable changes to `banulakwin/laravel-metadata` will be documented in this file.

## Unreleased

## 1.0.1 — 2026-05-18

### Added
- `MetadataRegistryTest` — config merge and file-based definition overrides.
- `SyncMetadataTest` — `meta:sync` idempotency, typed decoding, `meta_group()` helper, soft-delete restore.

## 1.0.0 — 2026-05-17

### Added
- `MetadataRegistry` merges `config('meta')`, `config('metadata.definitions')`, and optional `app/Cms/Metadata/*.php` files.
- Optional definitions cache (`metadata.definitions_cache_ttl` / `definitions_cache_key`).
- `meta:sync` and `MetadataService` typed decoding use the merged registry.

### Added
- `metadata_entries` table: `group`, `key`, `value`, soft deletes, unique `(group, key)`.
- `MetadataService` with `get`, `getRaw`, `getGroup`, `getGroupDecoded`.
- Helper `meta_group(string $group): array<string, string|null>`.
- Command `php artisan meta:sync` inserts missing rows from config defaults without overwriting existing values.
- Facade `Meta` → `MetadataService`.
- Publish tags: `meta-config`, `metadata-config`, `metadata-migrations`.
- Config `metadata.register_migrations` for migration loading control.
- PHPUnit test suite with Orchestra Testbench.
- GitHub Actions CI workflow (tests, Pint, PHPStan).
- Laravel Pint code style configuration.
- PHPStan static analysis (level max).

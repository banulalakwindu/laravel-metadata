<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Register package migrations
    |--------------------------------------------------------------------------
    |
    | When true, migrations load from the package via loadMigrationsFrom() and
    | run with `php artisan migrate`. Set false if you published migration files
    | into database/migrations (tag: metadata-migrations) so they are not registered twice.
    |
    */

    'register_migrations' => (bool) env('METADATA_REGISTER_MIGRATIONS', true),

    /*
    |--------------------------------------------------------------------------
    | Inline definitions (optional)
    |--------------------------------------------------------------------------
    |
    | Same shape as config('meta'): top-level keys are group names; each value has
    | a `fields` array. Merged with config('meta') first; PHP files under definitions_path
    | then override/extend per-group fields (later sources win on duplicate keys).
    |
    */

    'definitions' => [],

    /*
    |--------------------------------------------------------------------------
    | File-based group definitions
    |--------------------------------------------------------------------------
    |
    | When empty, defaults to app_path('Cms/Metadata'). Each *.php file basename (without
    | .php) is the group name; the file must return ['fields' => [...]] like one entry in
    | config/meta.php. Run `php artisan meta:sync` to seed missing DB rows (same as page:sync).
    |
    */

    'definitions_path' => env('METADATA_DEFINITIONS_PATH', ''),

    'definitions_cache_ttl' => (int) env('METADATA_DEFINITIONS_CACHE_TTL', 0),

    'definitions_cache_key' => env('METADATA_DEFINITIONS_CACHE_KEY', 'metadata.definitions.registry'),

];

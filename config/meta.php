<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Metadata groups
    |--------------------------------------------------------------------------
    |
    | Top-level keys are group names (e.g. `site`, `integrations`). Each group
    | has a `fields` array: field key => `type` and optional `default`.
    |
    | You may also define fields in PHP under app/Cms/Metadata/{group}.php (see
    | config('metadata.definitions_path')) — merged with this file for `meta:sync`
    | and for typed reads via MetadataService.
    |
    | Publish this file to config/meta.php to customize:
    | php artisan vendor:publish --tag=meta-config
    |
    | Run `php artisan meta:sync` to insert missing rows from defaults (existing
    | values are never overwritten). Clears definitions cache when TTL is set.
    |
    */

];

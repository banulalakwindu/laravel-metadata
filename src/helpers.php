<?php

declare(strict_types=1);

use Banulakwin\Metadata\Services\MetadataService;

if (! function_exists('meta_group')) {
    /**
     * @return array<string, string|null>
     */
    function meta_group(string $group): array
    {
        return app(MetadataService::class)->getGroup($group);
    }
}

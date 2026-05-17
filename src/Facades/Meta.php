<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Facades;

use Banulakwin\Metadata\Services\MetadataService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array<string, string|null> getGroup(string $group)
 * @method static string|null getRaw(string $group, string $key)
 * @method static mixed get(string $group, string $key, mixed $default = null)
 * @method static array<string, mixed> getGroupDecoded(string $group)
 *
 * @see MetadataService
 */
final class Meta extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MetadataService::class;
    }
}

<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Support;

use InvalidArgumentException;

/**
 * Resolves metadata **field definitions** (groups + `fields`) from {@see config('meta')},
 * optional {@see config('metadata.definitions')}, and optional PHP files under
 * {@see config('metadata.definitions_path')} (same workflow idea as page-builder {@see PageRegistry}).
 */
final class MetadataRegistry
{
    /**
     * @return array<string, array{fields?: array<string, array<string, mixed>>}>
     */
    private static function definitionsFromConfig(): array
    {
        $fromMeta = (array) config('meta', []);
        $fromMetadata = (array) config('metadata.definitions', []);

        return self::mergeGroupDefinitions($fromMeta, $fromMetadata);
    }

    /**
     * @param  array<string, array<string, mixed>>  $base
     * @param  array<string, array<string, mixed>>  $overlay
     * @return array<string, array{fields: array<string, array<string, mixed>>}>
     */
    private static function mergeGroupDefinitions(array $base, array $overlay): array
    {
        $out = [];

        foreach (array_unique([...array_keys($base), ...array_keys($overlay)]) as $group) {
            $b = isset($base[$group]) && is_array($base[$group]) ? $base[$group] : [];
            $o = isset($overlay[$group]) && is_array($overlay[$group]) ? $overlay[$group] : [];
            $bFields = (array) ($b['fields'] ?? []);
            $oFields = (array) ($o['fields'] ?? []);
            $out[(string) $group] = [
                'fields' => array_replace($bFields, $oFields),
            ];
        }

        return $out;
    }

    /**
     * @return array<string, array{fields: array<string, array<string, mixed>>}>
     */
    private static function loadFromDisk(): array
    {
        $merged = self::definitionsFromConfig();

        $configured = config('metadata.definitions_path');
        $path = (is_string($configured) && $configured !== '')
            ? $configured
            : app_path('Cms' . DIRECTORY_SEPARATOR . 'Metadata');

        if (! is_dir($path)) {
            return $merged;
        }

        $fromFiles = [];

        foreach (glob($path . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
            $group = basename((string) $file, '.php');
            /** @var mixed $data */
            $data = require $file;
            self::validateGroup($group, $data);
            /** @var array<string, mixed> $data */
            $fromFiles[$group] = $data;
        }

        if ($fromFiles === []) {
            return $merged;
        }

        return self::mergeGroupDefinitions($merged, $fromFiles);
    }

    public static function forgetCache(): void
    {
        $ttl = (int) config('metadata.definitions_cache_ttl', 0);
        if ($ttl <= 0) {
            return;
        }

        $key = (string) config('metadata.definitions_cache_key', 'metadata.definitions.registry');
        cache()->forget($key);
    }

    /**
     * All group definitions (merged config + optional PHP files). Shape matches `config('meta')`.
     *
     * @return array<string, array{fields?: array<string, array<string, mixed>>}>
     */
    public static function all(): array
    {
        $ttl = (int) config('metadata.definitions_cache_ttl', 0);
        if ($ttl > 0) {
            $key = (string) config('metadata.definitions_cache_key', 'metadata.definitions.registry');

            /** @var array<string, array{fields?: array<string, array<string, mixed>>}> $cached */
            $cached = cache()->remember($key, $ttl, fn (): array => self::loadFromDisk());

            return $cached;
        }

        return self::loadFromDisk();
    }

    /**
     * Field definitions for one group (for public APIs / decoding).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function fieldsForGroup(string $group): array
    {
        $all = self::all();
        $g = $all[$group] ?? null;
        if (! is_array($g)) {
            return [];
        }

        $fields = $g['fields'] ?? [];

        return is_array($fields) ? $fields : [];
    }

    public static function validateGroup(string $groupKey, mixed $data): void
    {
        if (! is_array($data)) {
            throw new InvalidArgumentException("Metadata group [{$groupKey}] must return an array.");
        }

        if (! array_key_exists('fields', $data) || ! is_array($data['fields'])) {
            throw new InvalidArgumentException("Metadata group [{$groupKey}] must contain a 'fields' array.");
        }
    }
}

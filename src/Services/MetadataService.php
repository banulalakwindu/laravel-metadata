<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Services;

use Banulakwin\Metadata\Models\MetadataEntry;
use Banulakwin\Metadata\Support\MetadataRegistry;
use JsonException;

final class MetadataService
{
    /**
     * @return array<string, mixed>|null
     */
    private function fieldConfig(string $group, string $key): ?array
    {
        $fields = MetadataRegistry::fieldsForGroup($group);

        if (! isset($fields[$key]) || ! is_array($fields[$key])) {
            return null;
        }

        return $fields[$key];
    }

    /**
     * @param  array<string, mixed>  $fieldConfig
     *
     * @throws JsonException
     */
    private function decodeValue(string $type, string $stored, array $fieldConfig): mixed
    {
        return match ($type) {
            'integer', 'int' => (int) $stored,
            'boolean', 'bool' => filter_var($stored, FILTER_VALIDATE_BOOLEAN),
            'float', 'decimal', 'double' => (float) $stored,
            'json' => json_decode($stored, true, 512, JSON_THROW_ON_ERROR),
            'repeater' => json_decode($stored, true, 512, JSON_THROW_ON_ERROR),
            'group' => json_decode($stored, true, 512, JSON_THROW_ON_ERROR),
            default => $stored,
        };
    }

    /**
     * @return array<string, string|null>
     */
    public function getGroup(string $group): array
    {
        $rows = MetadataEntry::query()
            ->where('group', $group)
            ->orderBy('key')
            ->get(['key', 'value']);

        $pairs = [];
        foreach ($rows as $row) {
            $pairs[$row->key] = $row->value;
        }

        return $pairs;
    }

    /**
     * Raw string value from the database, or null if missing.
     */
    public function getRaw(string $group, string $key): ?string
    {
        $row = MetadataEntry::query()
            ->where('group', $group)
            ->where('key', $key)
            ->first(['value']);

        return $row?->value;
    }

    /**
     * Decode using merged registry field definitions when present; otherwise returns the raw string or null.
     *
     * @throws JsonException
     */
    public function get(string $group, string $key, mixed $default = null): mixed
    {
        $raw = $this->getRaw($group, $key);
        $fieldConfig = $this->fieldConfig($group, $key);

        if ($raw === null && $fieldConfig === null) {
            return $default;
        }

        if ($raw === null) {
            return $default;
        }

        if ($fieldConfig === null) {
            return $raw;
        }

        $type = (string) ($fieldConfig['type'] ?? 'text');

        return $this->decodeValue($type, $raw, $fieldConfig);
    }

    /**
     * All keys for the group with values decoded using config types where defined.
     *
     * @return array<string, mixed>
     *
     * @throws JsonException
     */
    public function getGroupDecoded(string $group): array
    {
        $rawPairs = $this->getGroup($group);
        $fields = MetadataRegistry::fieldsForGroup($group);
        $out = [];

        foreach ($rawPairs as $key => $stored) {
            $cfg = isset($fields[$key]) && is_array($fields[$key]) ? $fields[$key] : null;
            if ($cfg === null) {
                $out[$key] = $stored;

                continue;
            }
            $type = (string) ($cfg['type'] ?? 'text');
            $out[$key] = $stored === null ? null : $this->decodeValue($type, $stored, $cfg);
        }

        return $out;
    }
}

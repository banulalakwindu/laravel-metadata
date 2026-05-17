<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Console;

use Banulakwin\Metadata\Models\MetadataEntry;
use Banulakwin\Metadata\Support\MetadataRegistry;
use Illuminate\Console\Command;
use JsonException;

final class SyncMetadata extends Command
{
    protected $signature = 'meta:sync';

    protected $description = 'Insert missing metadata rows from config defaults (never overwrites existing values)';

    /**
     * @param  array<string, mixed>  $fieldConfig
     *
     * @throws JsonException
     */
    private function encodedDefault(array $fieldConfig): ?string
    {
        $type = $fieldConfig['type'] ?? 'text';

        return match ($type) {
            'repeater' => json_encode($fieldConfig['default'] ?? [], JSON_THROW_ON_ERROR),
            'group' => json_encode($this->buildDefaultStructure((array) ($fieldConfig['fields'] ?? [])), JSON_THROW_ON_ERROR),
            'json' => json_encode($fieldConfig['default'] ?? null, JSON_THROW_ON_ERROR),
            'image' => $this->nullableStringDefault($fieldConfig['default'] ?? null),
            'integer', 'int' => isset($fieldConfig['default']) ? (string) (int) $fieldConfig['default'] : null,
            'boolean', 'bool' => json_encode((bool) ($fieldConfig['default'] ?? false), JSON_THROW_ON_ERROR),
            'float', 'decimal', 'double' => isset($fieldConfig['default']) ? (string) (float) $fieldConfig['default'] : null,
            default => isset($fieldConfig['default']) ? (string) $fieldConfig['default'] : '',
        };
    }

    /**
     * @param  array<string, array<string, mixed>>  $fields
     * @return array<string, mixed>
     */
    private function buildDefaultStructure(array $fields): array
    {
        $result = [];

        foreach ($fields as $key => $cfg) {
            $cfg = (array) $cfg;
            $t = $cfg['type'] ?? 'text';
            $result[$key] = match ($t) {
                'repeater' => $cfg['default'] ?? [],
                'group' => $this->buildDefaultStructure((array) ($cfg['fields'] ?? [])),
                'json' => $cfg['default'] ?? null,
                'image' => $cfg['default'] ?? null,
                'integer', 'int' => (int) ($cfg['default'] ?? 0),
                'boolean', 'bool' => (bool) ($cfg['default'] ?? false),
                'float', 'decimal', 'double' => (float) ($cfg['default'] ?? 0.0),
                default => $cfg['default'] ?? '',
            };
        }

        return $result;
    }

    private function nullableStringDefault(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * @throws JsonException
     */
    public function handle(): int
    {
        MetadataRegistry::forgetCache();

        $groups = MetadataRegistry::all();

        foreach ($groups as $groupName => $groupConfig) {
            $groupConfig = (array) $groupConfig;
            $fields = (array) ($groupConfig['fields'] ?? []);

            foreach ($fields as $fieldKey => $fieldConfig) {
                $row = MetadataEntry::query()->withTrashed()->firstOrCreate(
                    [
                        'group' => (string) $groupName,
                        'key' => (string) $fieldKey,
                    ],
                    [
                        'value' => $this->encodedDefault((array) $fieldConfig),
                    ],
                );

                if ($row->trashed()) {
                    $row->restore();
                }
            }
        }

        $this->components->info('Metadata sync completed.');

        return self::SUCCESS;
    }
}

<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Support;

/**
 * Maps registry field `type` to a small set of input kinds for UIs (Filament, API consumers).
 */
final class MetadataValueInput
{
    /**
     * @return 'text'|'textarea'|'rich'|'image'|'toggle'|'json'
     */
    public static function kindFor(string $group, ?string $key): string
    {
        if ($key === null || $key === '') {
            return 'rich';
        }

        $fields = MetadataRegistry::fieldsForGroup($group);
        $f = $fields[$key] ?? null;
        if (! is_array($f)) {
            return 'rich';
        }

        $t = mb_strtolower((string) ($f['type'] ?? 'text'));

        return match (true) {
            $t === 'image' => 'image',
            in_array($t, ['boolean', 'bool'], true) => 'toggle',
            $t === 'textarea' => 'textarea',
            in_array($t, ['json', 'repeater', 'group'], true) => 'json',
            in_array($t, ['rich', 'html', 'richtext'], true) => 'rich',
            default => 'text',
        };
    }

    /**
     * @return array<string, mixed>
     */
    public static function fieldConfig(string $group, ?string $key): array
    {
        if ($key === null || $key === '') {
            return [];
        }

        $fields = MetadataRegistry::fieldsForGroup($group);
        $f = $fields[$key] ?? null;

        return is_array($f) ? $f : [];
    }

    public static function isNumericTextType(string $group, ?string $key): bool
    {
        $t = mb_strtolower((string) (self::fieldConfig($group, $key)['type'] ?? ''));

        return in_array($t, ['integer', 'int', 'float', 'decimal', 'double'], true);
    }
}

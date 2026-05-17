<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Tests\Unit;

use Banulakwin\Metadata\Models\MetadataEntry;
use Banulakwin\Metadata\Services\MetadataService;
use Banulakwin\Metadata\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class MetadataServiceTest extends TestCase
{
    #[Test]
    public function it_returns_empty_array_when_no_rows_exist(): void
    {
        $result = app(MetadataService::class)->getGroup('site');

        $this->assertEquals([], $result);
    }

    #[Test]
    public function it_returns_raw_value(): void
    {
        MetadataEntry::create([
            'group' => 'site',
            'key' => 'support_email',
            'value' => 'hello@example.com',
        ]);

        $result = app(MetadataService::class)->getRaw('site', 'support_email');

        $this->assertEquals('hello@example.com', $result);
    }

    #[Test]
    public function it_returns_null_for_missing_key(): void
    {
        $result = app(MetadataService::class)->getRaw('site', 'nonexistent');

        $this->assertNull($result);
    }

    #[Test]
    public function it_decodes_boolean_type(): void
    {
        MetadataEntry::create([
            'group' => 'site',
            'key' => 'maintenance',
            'value' => 'true',
        ]);

        $this->app['config']->set('meta.site.fields.maintenance', ['type' => 'boolean']);

        $result = app(MetadataService::class)->get('site', 'maintenance');

        $this->assertTrue($result);
    }

    #[Test]
    public function it_decodes_integer_type(): void
    {
        MetadataEntry::create([
            'group' => 'site',
            'key' => 'max_items',
            'value' => '42',
        ]);

        $this->app['config']->set('meta.site.fields.max_items', ['type' => 'integer']);

        $result = app(MetadataService::class)->get('site', 'max_items');

        $this->assertEquals(42, $result);
    }

    #[Test]
    public function it_returns_default_for_missing_key(): void
    {
        $result = app(MetadataService::class)->get('site', 'missing', 'fallback');

        $this->assertEquals('fallback', $result);
    }

    #[Test]
    public function it_decodes_group_with_multiple_keys(): void
    {
        MetadataEntry::create([
            'group' => 'site',
            'key' => 'name',
            'value' => 'My Site',
        ]);

        MetadataEntry::create([
            'group' => 'site',
            'key' => 'maintenance',
            'value' => 'false',
        ]);

        $this->app['config']->set('meta.site.fields.maintenance', ['type' => 'boolean']);

        $result = app(MetadataService::class)->getGroupDecoded('site');

        $this->assertEquals('My Site', $result['name']);
        $this->assertFalse($result['maintenance']);
    }
}

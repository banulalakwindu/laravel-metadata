<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Tests\Feature;

use Banulakwin\Metadata\Models\MetadataEntry;
use Banulakwin\Metadata\Services\MetadataService;
use Banulakwin\Metadata\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\Test;

class SyncMetadataTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app['config']->set('meta', [
            'site' => [
                'fields' => [
                    'support_email' => [
                        'type' => 'email',
                        'default' => 'hello@example.com',
                    ],
                    'maintenance' => [
                        'type' => 'boolean',
                        'default' => false,
                    ],
                    'max_items' => [
                        'type' => 'integer',
                        'default' => 10,
                    ],
                    'payload' => [
                        'type' => 'json',
                        'default' => ['a' => 1],
                    ],
                ],
            ],
        ]);
    }

    #[Test]
    public function it_inserts_defaults_for_missing_rows_only(): void
    {
        Artisan::call('meta:sync');

        $this->assertSame(4, MetadataEntry::query()->count());
        $this->assertSame(
            'hello@example.com',
            MetadataEntry::query()->where('group', 'site')->where('key', 'support_email')->value('value')
        );

        MetadataEntry::query()
            ->where('group', 'site')
            ->where('key', 'support_email')
            ->update(['value' => 'other@example.com']);

        Artisan::call('meta:sync');

        $this->assertSame(
            'other@example.com',
            MetadataEntry::query()->where('group', 'site')->where('key', 'support_email')->value('value')
        );
    }

    #[Test]
    public function metadata_service_returns_raw_group_and_decoded_values(): void
    {
        Artisan::call('meta:sync');

        $service = app(MetadataService::class);

        $this->assertArrayHasKey('support_email', $service->getGroup('site'));
        $this->assertSame('hello@example.com', $service->getRaw('site', 'support_email'));
        $this->assertSame(10, $service->get('site', 'max_items'));
        $this->assertFalse($service->get('site', 'maintenance'));
        $this->assertSame(['a' => 1], $service->get('site', 'payload'));

        $decoded = $service->getGroupDecoded('site');
        $this->assertSame(10, $decoded['max_items']);
        $this->assertFalse($decoded['maintenance']);
        $this->assertSame(['a' => 1], $decoded['payload']);
    }

    #[Test]
    public function meta_group_helper_returns_same_raw_pairs_as_metadata_service(): void
    {
        Artisan::call('meta:sync');

        $this->assertSame(
            app(MetadataService::class)->getGroup('site'),
            meta_group('site')
        );
    }

    #[Test]
    public function it_restores_trashed_rows_and_does_not_create_duplicate(): void
    {
        Artisan::call('meta:sync');

        MetadataEntry::query()
            ->where('group', 'site')
            ->where('key', 'support_email')
            ->firstOrFail()
            ->delete();

        $this->assertArrayNotHasKey('support_email', app(MetadataService::class)->getGroup('site'));

        Artisan::call('meta:sync');

        $this->assertSame(
            1,
            MetadataEntry::withTrashed()
                ->where('group', 'site')
                ->where('key', 'support_email')
                ->count()
        );
        $this->assertSame(
            'hello@example.com',
            app(MetadataService::class)->getRaw('site', 'support_email')
        );
    }
}

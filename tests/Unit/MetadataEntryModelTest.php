<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Tests\Unit;

use Banulakwin\Metadata\Models\MetadataEntry;
use Banulakwin\Metadata\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class MetadataEntryModelTest extends TestCase
{
    #[Test]
    public function it_creates_record(): void
    {
        $record = MetadataEntry::create([
            'group' => 'site',
            'key' => 'support_email',
            'value' => 'hello@example.com',
        ]);

        $this->assertDatabaseHas('metadata_entries', [
            'group' => 'site',
            'key' => 'support_email',
            'value' => 'hello@example.com',
        ]);
    }

    #[Test]
    public function it_uses_soft_deletes(): void
    {
        $record = MetadataEntry::create([
            'group' => 'site',
            'key' => 'phone',
            'value' => '123456789',
        ]);

        $record->delete();

        $this->assertSoftDeleted('metadata_entries', ['id' => $record->id]);
    }

    #[Test]
    public function it_restores_soft_deleted_record(): void
    {
        $record = MetadataEntry::create([
            'group' => 'integrations',
            'key' => 'analytics_id',
            'value' => 'UA-123',
        ]);

        $record->delete();
        $record->restore();

        $this->assertNotSoftDeleted('metadata_entries', ['id' => $record->id]);
    }

    #[Test]
    public function it_has_correct_fillable_attributes(): void
    {
        $this->assertEquals(
            ['group', 'key', 'value'],
            (new MetadataEntry)->getFillable()
        );
    }
}

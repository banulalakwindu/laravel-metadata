<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Tests\Unit;

use Banulakwin\Metadata\Console\SyncMetadata;
use Banulakwin\Metadata\Services\MetadataService;
use Banulakwin\Metadata\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ServiceProviderTest extends TestCase
{
    #[Test]
    public function it_registers_metadata_service(): void
    {
        $this->assertInstanceOf(
            MetadataService::class,
            app(MetadataService::class)
        );
    }

    #[Test]
    public function it_publishes_config_files(): void
    {
        $this->assertFileExists(__DIR__ . '/../../config/meta.php');
        $this->assertFileExists(__DIR__ . '/../../config/metadata.php');
    }

    #[Test]
    public function it_has_migration_files(): void
    {
        $migrationFiles = glob(__DIR__ . '/../../database/migrations/*_create_metadata_entries_table.php');
        $this->assertNotEmpty($migrationFiles);
    }

    #[Test]
    public function it_registers_sync_command_class(): void
    {
        $this->assertTrue(class_exists(SyncMetadata::class));
    }
}

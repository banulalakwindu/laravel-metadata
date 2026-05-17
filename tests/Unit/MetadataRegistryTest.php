<?php

declare(strict_types=1);

namespace Banulakwin\Metadata\Tests\Unit;

use Banulakwin\Metadata\Support\MetadataRegistry;
use Banulakwin\Metadata\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class MetadataRegistryTest extends TestCase
{
    #[Test]
    public function it_merges_config_meta_with_metadata_definitions(): void
    {
        $this->app['config']->set('meta', [
            'site' => [
                'fields' => [
                    'from_meta' => ['type' => 'text', 'default' => 'a'],
                ],
            ],
        ]);
        $this->app['config']->set('metadata.definitions', [
            'site' => [
                'fields' => [
                    'from_definitions' => ['type' => 'text', 'default' => 'b'],
                ],
            ],
        ]);
        $this->app['config']->set('metadata.definitions_cache_ttl', 0);

        MetadataRegistry::forgetCache();

        $all = MetadataRegistry::all();

        $this->assertArrayHasKey('from_meta', $all['site']['fields']);
        $this->assertArrayHasKey('from_definitions', $all['site']['fields']);
    }

    #[Test]
    public function it_lets_file_definitions_override_field_config_for_the_same_key(): void
    {
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'metadata_registry_test_' . uniqid();
        mkdir($dir, 0777, true);
        $path = $dir . DIRECTORY_SEPARATOR . 'site.php';
        file_put_contents($path, "<?php\nreturn ['fields' => ['overlap' => ['type' => 'text', 'default' => 'from_file']]];\n");

        $this->app['config']->set('meta', [
            'site' => [
                'fields' => [
                    'overlap' => ['type' => 'text', 'default' => 'from_config'],
                ],
            ],
        ]);
        $this->app['config']->set('metadata.definitions', []);
        $this->app['config']->set('metadata.definitions_path', $dir);
        $this->app['config']->set('metadata.definitions_cache_ttl', 0);

        MetadataRegistry::forgetCache();

        $this->assertSame(
            'from_file',
            MetadataRegistry::fieldsForGroup('site')['overlap']['default'] ?? null
        );

        unlink($path);
        rmdir($dir);
    }
}

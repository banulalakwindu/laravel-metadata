<?php

declare(strict_types=1);

namespace Banulakwin\Metadata;

use Banulakwin\Metadata\Console\SyncMetadata;
use Banulakwin\Metadata\Services\MetadataService;
use Illuminate\Support\ServiceProvider;

final class MetadataServiceProvider extends ServiceProvider
{
    private function registerPublishing(): void
    {
        $this->publishes([
            __DIR__ . '/../config/meta.php' => config_path('meta.php'),
        ], 'meta-config');

        $this->publishes([
            __DIR__ . '/../config/metadata.php' => config_path('metadata.php'),
        ], 'metadata-config');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'metadata-migrations');
    }

    private function registerMigrations(): void
    {
        if (! (bool) config('metadata.register_migrations', true)) {
            return;
        }

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/metadata.php', 'metadata');
        $this->mergeConfigFrom(__DIR__ . '/../config/meta.php', 'meta');

        $this->app->singleton(MetadataService::class);
    }

    public function boot(): void
    {
        $this->registerPublishing();
        $this->registerMigrations();

        if ($this->app->runningInConsole()) {
            $this->commands([
                SyncMetadata::class,
            ]);
        }
    }
}

<?php

namespace App\Providers;

use App\Filesystem\SupabaseS3Adapter;
use Carbon\Carbon;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (
            $this->app->environment('production')
            || isset($_SERVER['VERCEL'])
            || isset($_SERVER['VERCEL_URL'])
            || getenv('VERCEL') !== false
            || getenv('VERCEL_URL') !== false
        ) {
            URL::forceScheme('https');
        }

        // Set locale Carbon ke Bahasa Indonesia agar format tanggal tampil dalam Bahasa Indonesia
        Carbon::setLocale('id');

        Storage::extend('supabase-s3', function ($app, array $config) {
            $adapter = new SupabaseS3Adapter(
                key: trim((string) ($config['key'] ?? '')),
                secret: trim((string) ($config['secret'] ?? '')),
                region: trim((string) ($config['region'] ?? 'ap-northeast-1')),
                bucket: trim((string) ($config['bucket'] ?? '')),
                endpoint: trim((string) ($config['endpoint'] ?? '')),
                publicUrl: !empty($config['url']) ? trim((string) $config['url']) : null,
                root: trim((string) ($config['root'] ?? '')),
                defaultVisibility: trim((string) ($config['visibility'] ?? 'public')),
            );

            return new FilesystemAdapter(
                new Filesystem($adapter, $config),
                $adapter,
                $config
            );
        });
    }
}

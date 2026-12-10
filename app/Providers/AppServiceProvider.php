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
                key: (string) ($config['key'] ?? ''),
                secret: (string) ($config['secret'] ?? ''),
                region: (string) ($config['region'] ?? 'ap-northeast-1'),
                bucket: (string) ($config['bucket'] ?? ''),
                endpoint: (string) ($config['endpoint'] ?? ''),
                publicUrl: $config['url'] ?? null,
                root: (string) ($config['root'] ?? ''),
                defaultVisibility: (string) ($config['visibility'] ?? 'public'),
            );

            return new FilesystemAdapter(
                new Filesystem($adapter, $config),
                $adapter,
                $config
            );
        });
    }
}

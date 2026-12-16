<?php

$s3Key = env('SUPABASE_S3_KEY') ?: env('AWS_ACCESS_KEY_ID');
$s3Secret = env('SUPABASE_S3_SECRET') ?: env('AWS_SECRET_ACCESS_KEY');
$s3Bucket = env('SUPABASE_S3_BUCKET') ?: env('AWS_BUCKET');
$s3Region = env('SUPABASE_S3_REGION') ?: env('AWS_DEFAULT_REGION', 'ap-northeast-1');
$s3Endpoint = env('SUPABASE_S3_ENDPOINT') ?: env('AWS_ENDPOINT');
$s3Url = env('SUPABASE_S3_URL') ?: env('AWS_URL');

$useS3Storage = (bool) (
    $s3Key
    && $s3Secret
    && $s3Bucket
    && $s3Endpoint
);

$s3Defaults = [
    'driver' => 'supabase-s3',
    'key' => $s3Key,
    'secret' => $s3Secret,
    'region' => $s3Region,
    'bucket' => $s3Bucket,
    'url' => $s3Url,
    'endpoint' => $s3Endpoint,
    'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', true),
    'throw' => false,
    'report' => false,
];

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => $useS3Storage ? array_merge($s3Defaults, [
            'bucket' => env('SUPABASE_S3_PRIVATE_BUCKET') ?: env('AWS_PRIVATE_BUCKET') ?: $s3Bucket,
            'root' => env('SUPABASE_S3_PRIVATE_ROOT') ?: env('AWS_PRIVATE_ROOT', ''),
            'visibility' => 'private',
        ]) : [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
            'report' => false,
        ],

        'public' => $useS3Storage ? array_merge($s3Defaults, [
            'root' => env('SUPABASE_S3_PUBLIC_ROOT') ?: env('AWS_PUBLIC_ROOT', ''),
            'visibility' => 'public',
        ]) : [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => $s3Defaults,

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];

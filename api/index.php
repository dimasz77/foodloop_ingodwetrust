<?php

/*
|--------------------------------------------------------------------------
| Vercel Serverless Entry Point
|--------------------------------------------------------------------------
| Vercel mounts the deployment filesystem as read-only except /tmp.
| Redirect Laravel's writable storage & compiled view paths to /tmp
| before delegating to public/index.php.
*/

$tmpStorage = '/tmp/storage';
foreach ([
    $tmpStorage,
    $tmpStorage.'/app/public',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/framework/views',
    $tmpStorage.'/logs',
    '/tmp/views',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

putenv('APP_STORAGE='.$tmpStorage);
$_ENV['APP_STORAGE'] = $tmpStorage;
$_SERVER['APP_STORAGE'] = $tmpStorage;

putenv('VIEW_COMPILED_PATH=/tmp/views');
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/views';
$_SERVER['VIEW_COMPILED_PATH'] = '/tmp/views';

// Composer dijalankan vercel-php dengan --no-scripts, jadi manifest bootstrap/cache
// belum ada dan harus ditulis ke /tmp saat permintaan pertama.
foreach (['SERVICES', 'PACKAGES', 'CONFIG', 'ROUTES', 'EVENTS'] as $cache) {
    $key = "APP_{$cache}_CACHE";
    $path = '/tmp/foodloop-'.strtolower($cache).'.php';
    putenv("{$key}={$path}");
    $_ENV[$key] = $path;
    $_SERVER[$key] = $path;
}

require __DIR__.'/../public/index.php';

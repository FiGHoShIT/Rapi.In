<?php

// Prepare writable temporary storage directories required by Laravel on Vercel Serverless
$tmpStorage = '/tmp/storage';
foreach ([
    $tmpStorage.'/app/private/avatars',
    $tmpStorage.'/app/private/verifications',
    $tmpStorage.'/app/private/booking-evidences',
    $tmpStorage.'/app/private/review-photos',
    $tmpStorage.'/app/public',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/framework/views',
    $tmpStorage.'/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

// Prevent Symfony/Laravel Request from stripping '/api' prefix due to Vercel's api/index.php path
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';

require __DIR__.'/../public/index.php';

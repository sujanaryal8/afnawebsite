<?php

declare(strict_types=1);

$token = 'REPLACE_WITH_A_LONG_RANDOM_TOKEN';
$projectRoot = dirname(__DIR__);

if ($token === 'REPLACE_WITH_A_LONG_RANDOM_TOKEN' ||
    !hash_equals($token, (string) ($_GET['token'] ?? ''))) {
    http_response_code(404);
    exit('Not found.');
}

$target = $projectRoot.'/storage/app/public';
$link = __DIR__.'/storage';

if (!is_dir($target)) {
    http_response_code(500);
    exit('The Laravel public storage directory is missing.');
}

if (file_exists($link) || is_link($link)) {
    http_response_code(409);
    exit('The public storage path already exists. Remove this script.');
}

if (!function_exists('symlink') || !symlink($target, $link)) {
    http_response_code(500);
    exit('Could not create the storage link. Ask the hosting provider to create it, then remove this script.');
}

if (!unlink(__FILE__)) {
    http_response_code(500);
    exit('The link was created, but the setup script could not delete itself. Remove it immediately.');
}

echo 'Storage link created. Remove the script if your host did not delete it automatically.';

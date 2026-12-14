<?php

$theme = $_GET['theme'] ?? 'default';
$file  = $_GET['file'] ?? '';

$basePath = realpath(__DIR__ . '/../themes');

$themePath = realpath($basePath . '/' . $theme);

if (!$themePath || !str_starts_with($themePath, $basePath . DIRECTORY_SEPARATOR)) {
    http_response_code(404);
    exit('Theme not found');
}

$filePath = realpath($themePath . '/assets/' . $file);

if (!$filePath || !str_starts_with($filePath, $themePath . DIRECTORY_SEPARATOR . 'assets') || !is_file($filePath)) {
    http_response_code(404);
    exit('Asset not found');
}

$mimeTypes = [
    'css'  => 'text/css',
    'js'   => 'application/javascript',
    'png'  => 'image/png',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'svg'  => 'image/svg+xml',
    'webp' => 'image/webp',
];

$extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

if (!isset($mimeTypes[$extension])) {
    http_response_code(403);
    exit('File type not allowed');
}

header('Content-Type: ' . $mimeTypes[$extension]);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=3600');

readfile($filePath);

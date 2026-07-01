<?php
$baseDir = '/some/path';

$file = isset($_GET['file']) ? (string) $_GET['file'] : '';
$content = isset($_GET['content']) ? (string) $_GET['content'] : '';

// Strip directory components and validate the filename strictly.
$safeName = basename($file);
if ($safeName === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $safeName)) {
    http_response_code(400);
    die('Invalid filename.');
}

// Ensure the resolved target stays within the intended base directory.
$realBase = realpath($baseDir);
if ($realBase === false) {
    http_response_code(500);
    die('Base directory unavailable.');
}

$target = $realBase . DIRECTORY_SEPARATOR . $safeName;
$realTargetDir = realpath(dirname($target));
if ($realTargetDir !== $realBase) {
    http_response_code(400);
    die('Path traversal detected.');
}

file_put_contents($target, $content);
?>

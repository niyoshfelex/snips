<?php
$go = isset($_GET['go']) ? $_GET['go'] : '/';
// Strip CR/LF to prevent HTTP header injection.
$go = str_replace(array("\r", "\n"), '', $go);

$parts = parse_url($go);
// Only allow relative, same-site paths: reject any absolute URL that carries
// a scheme or host (open redirect), and reject protocol-relative "//host" URLs.
if ($parts === false || isset($parts['scheme']) || isset($parts['host']) || substr($go, 0, 2) === '//') {
    $go = '/';
}

header('Location: ' . $go);
die();

<?php     include("../common/header.php");   ?>
<!-- from http://www.ush.it/2009/02/08/php-filesystem-attack-vectors/ -->

<?php hint("will include the arg specified in the GET parameter \"library\", appends .php to end, escape with NULL byte %00"); ?>

<form action="/LFI-2/index.php" method="GET">
    <input type="text" name="library">
</form>

<?php
$library = isset($_GET['library']) ? (string)$_GET['library'] : '';
if (preg_match('/^[A-Za-z0-9_-]+$/', $library)) {
    $base = realpath(__DIR__ . '/includes');
    $target = realpath($base . '/' . basename($library) . '.php');
    if ($base !== false && $target !== false && strpos($target, $base . DIRECTORY_SEPARATOR) === 0) {
        include($target);
    } else {
        echo 'Invalid library.';
    }
} else {
    echo 'Invalid library.';
}
?>


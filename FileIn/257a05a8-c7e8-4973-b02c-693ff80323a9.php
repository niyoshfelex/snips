<?php     include("../common/header.php");   ?>

<!-- from http://www.ush.it/2009/02/08/php-filesystem-attack-vectors/ -->

<?php hint("will include the arg specified in the POST parameter \"library\", appends .php to end, use null byte %00 to bypass"); ?>


<form action="/LFI-7/index.php" method="POST">
    <input type="text" name="library">
</form>

<?php
$library = isset($_POST['library']) ? (string)$_POST['library'] : '';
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


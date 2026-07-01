<?php     include("../common/header.php");   ?>

<!-- from http://www.ush.it/2009/02/08/php-filesystem-attack-vectors/ -->

<?php hint("will include the arg specified in the POST parameter \"class\", appends .php to end, defeat with NULL byte %00"); ?>

<form action="/LFI-9/index.php" method="POST">
    <input type="text" name="class">
</form>

<?php
$class = isset($_POST['class']) ? (string)$_POST['class'] : '';
if (preg_match('/^[A-Za-z0-9_]+$/', $class)) {
    $base = realpath(__DIR__ . '/includes');
    $target = realpath($base . '/class_' . basename($class) . '.php');
    if ($base !== false && $target !== false && strpos($target, $base . DIRECTORY_SEPARATOR) === 0) {
        include($target);
    } else {
        echo 'Invalid class.';
    }
} else {
    echo 'Invalid class.';
}
?>


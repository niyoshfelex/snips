<?php     include("../common/header.php");   ?>

<!-- from http://www.ush.it/2009/02/08/php-filesystem-attack-vectors/ -->
<?php hint("will include the arg specified in the GET parameter \"file\", looks for .php at end - bypass by apending /. (slash plus dot)"); ?>


<form action="/LFI-3/index.php" method="GET">
    <input type="text" name="file">
</form>


<?php
$file = isset($_GET['file']) ? (string)$_GET['file'] : '';
if ($file !== '' && preg_match('/^[A-Za-z0-9_.-]+$/', $file) && strpos($file, '..') === false) {
    $base = realpath(__DIR__ . '/pages');
    $target = realpath($base . '/' . basename($file));
    if ($base !== false && $target !== false && strpos($target, $base . DIRECTORY_SEPARATOR) === 0
        && is_file($target) && substr($target, -4) !== '.php') {
        echo file_get_contents($target);
    } else {
        echo 'You are not allowed to see source files!'."\n";
    }
} else {
    echo 'You are not allowed to see source files!'."\n";
}
?>


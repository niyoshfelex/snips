<?php     include("../common/header.php");   ?>

<!-- from http://www.ush.it/2009/02/08/php-filesystem-attack-vectors/ -->
<?php hint("will include the arg specified in the POST parameter \"file\", looks for .php at end - bypass by apending /. (slash plus dot)"); ?>

<form action="/LFI-8/index.php" method="POST">
    <input type="text" name="file">
</form>


<?php
$file = isset($_POST['file']) ? (string)$_POST['file'] : '';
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


<!-- from http://hakipedia.com/index.php/Local_File_Inclusion -->
<?php     include("../common/header.php");   ?>

<?php hint("not everything you need to play with is in a text field"); ?>

<form action="/LFI-11/index.php" method="POST">
    <input type="text" name="file">
    <input type="hidden" name="style" name="stylepath">
</form>

<?php
$stylepath = isset($_POST['stylepath']) ? (string)$_POST['stylepath'] : '';
if (preg_match('/^[A-Za-z0-9_-]+$/', $stylepath)) {
    $base = realpath(__DIR__ . '/styles');
    $target = realpath($base . '/' . basename($stylepath) . '.php');
    if ($base !== false && $target !== false && strpos($target, $base . DIRECTORY_SEPARATOR) === 0) {
        include($target);
    } else {
        echo 'Invalid style.';
    }
} else {
    echo 'Invalid style.';
}
?>

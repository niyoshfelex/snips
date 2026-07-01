<?php     include("../common/header.php");   ?>

<!-- from https://pentesterlab.com/exercises/php_include_and_post_exploitation/course -->
<?php hint("will include the arg specified in the GET parameter \"page\""); ?>

<form action="/LFI-1/index.php" method="GET">
    <input type="text" name="page">
</form>

<?php
$page = isset($_GET["page"]) ? (string)$_GET["page"] : '';
if (preg_match('/^[A-Za-z0-9_-]+$/', $page)) {
    $base = realpath(__DIR__);
    $target = realpath($base . '/' . basename($page) . '.php');
    if ($base !== false && $target !== false && strpos($target, $base . DIRECTORY_SEPARATOR) === 0) {
        include($target);
    } else {
        echo 'Invalid page.';
    }
} else {
    echo 'Invalid page.';
}
?>

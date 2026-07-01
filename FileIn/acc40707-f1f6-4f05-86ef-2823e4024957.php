<!-- from https://github.com/ewilded/psychoPATH -->
<?php     include("../common/header.php");   ?>

<?php hint("think about simple strategies to deal with directory traversal"); ?>

<form action="/LFI-13/index.php" method="GET">
    <input type="text" name="file">
</form>

<?php
   if (isset($_GET['file']) && $_GET['file'] !== '')
   {
       $base = realpath(__DIR__ . '/pages');
       $target = realpath($base . '/' . basename((string)$_GET['file']));
       if ($base !== false && $target !== false && strpos($target, $base . DIRECTORY_SEPARATOR) === 0)
       {
           include($target);
       }
       else
       {
           echo 'Invalid file.';
       }
   }
   else
   {
       include("index.php");
   }
?>

<!-- from https://github.com/ewilded/psychoPATH -->
<?php     include("../common/header.php");   ?>

<?php hint("think about simple strategies to deal with directory traversal"); ?>

<form action="/LFI-14/index.php" method="POST">
    <input type="text" name="file">
    <input type="hidden" name="style" name="stylepath">
</form>

<?php
   if (isset($_POST['file']) && $_POST['file'] !== '')
   {
       $base = realpath(__DIR__ . '/pages');
       $target = realpath($base . '/' . basename((string)$_POST['file']));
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

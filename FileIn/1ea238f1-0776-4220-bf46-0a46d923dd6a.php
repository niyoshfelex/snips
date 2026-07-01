<!-- from http://hakipedia.com/index.php/Local_File_Inclusion -->
<?php     include("../common/header.php");   ?>

<?php hint("will include the arg specified in the POST parameter \"file\", strips prepended \"../\" strings, must encode / with %2f"); ?>

<form action="/LFI-10/index.php" method="POST">
    <input type="text" name="file">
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

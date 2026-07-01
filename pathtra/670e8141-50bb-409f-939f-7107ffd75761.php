
<?php

$UploadDir = '/var/www/';

if (!(isset($_GET['file'])))
  die();


$file = $_GET['file'];

// Reject stream wrappers (php://, data://, etc.).
if (strpos($file, '://') !== false)
  die();

// Strip directory components; only allow a bare filename.
$safeName = basename($file);
$path = $UploadDir . $safeName;

// Resolve and enforce containment within the upload directory.
$realBase = realpath($UploadDir);
$realPath = realpath($path);

if ($realBase === false || $realPath === false ||
    strpos($realPath, $realBase . DIRECTORY_SEPARATOR) !== 0)
  die();

$path = $realPath;

if (!is_file($path))
  die();

header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Cache-Control: public');
header('Content-Disposition: inline; filename="' . basename($path) . '";');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($path));

$handle = fopen($path, 'rb');

do {
$data = fread($handle, 8192);
if (strlen($data) == 0) {
break;
}
echo($data);
} while (true);

fclose($handle);
exit();
?>

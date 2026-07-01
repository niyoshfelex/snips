class Example1
{
   public $cache_file;

   function __construct()
   {
      // some PHP code...
   }

   function __destruct()
   {
      // Confine to the cache dir and strip any path traversal (CWE-502/CWE-22).
      $dir = "/var/www/cache/tmp/";
      $file = $dir . basename((string) $this->cache_file);
      if (file_exists($file)) @unlink($file);
   }
}

// some PHP code...

$user_data = unserialize($_GET['data'], ['allowed_classes' => false]);

// some PHP code...

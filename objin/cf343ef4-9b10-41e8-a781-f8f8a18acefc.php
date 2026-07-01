class Example2
{
   private $hook;

   function __construct()
   {
      // some PHP code...
   }

   function __wakeup()
   {
      // Dangerous eval() of untrusted data removed (CWE-502).
   }
}

// some PHP code...

$user_data = unserialize($_COOKIE['data'], ['allowed_classes' => false]);

// some PHP code...

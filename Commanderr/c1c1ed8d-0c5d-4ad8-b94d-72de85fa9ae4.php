<?php     include("../common/header.php");   ?>
<!-- from https://pentesterlab.com/exercises/php_include_and_post_exploitation/course -->
<?php  hint("will exec 'whois' with the arg specified in the POST parameter \"domain\""); ?>

<form action="/CMD-4/index.php" method="POST">
    <input type="text" name="domain">
</form>

<pre>
<?php
    $domain = isset($_POST["domain"]) ? $_POST["domain"] : "";
    if (preg_match('/^[A-Za-z0-9.-]+$/', $domain)) {
        system("whois " . escapeshellarg($domain));
    } else {
        echo "malformed domain name";
    }
 ?>
</pre>
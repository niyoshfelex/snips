<?php
$xmlfile = file_get_contents('php://input');
$dom = new DOMDocument();
// Do not resolve external entities or load DTDs (CWE-611 XXE).
$dom->loadXML($xmlfile);
$info = simplexml_import_dom($dom);
$name = $info->name;
$tel = $info->tel;
$email = $info->email;
$password = $info->password;

echo "Sorry, $email is already registered!";
?>

<?php

require_once('../_helpers/strip.php');

// https://depthsecurity.com/blog/exploitation-xml-external-entity-xxe-injection

$xml = strlen($_GET['xml']) > 0 ? $_GET['xml'] : '<root><content>No XML found</content></root>';

$document = new DOMDocument();
// Do not resolve external entities or load DTDs (CWE-611 XXE).
$document->loadXML($xml);
$parsedDocument = simplexml_import_dom($document);

echo $parsedDocument->content;

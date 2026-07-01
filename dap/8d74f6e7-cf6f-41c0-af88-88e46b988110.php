<?php
$host = $_GET['host'];
// Escape untrusted input for use in the DN and the filter (CWE-90).
$dn = ldap_escape($host, '', LDAP_ESCAPE_DN);
$filterValue = ldap_escape($host, '', LDAP_ESCAPE_FILTER);
$filter = "(|(sn=$filterValue*)(givenname=$filterValue*))";
$justthese = array("ou", "sn", "givenname", "mail");
$sr=ldap_search($ds, $dn, $filter, $justthese);
$info = ldap_get_entries($ds, $sr);
echo $info["count"]." entries returned
";?>

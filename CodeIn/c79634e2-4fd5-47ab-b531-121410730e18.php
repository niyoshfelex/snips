<?php

require_once('../_helpers/strip.php');

// first, get a variable name based on the user input
$variable = strlen($_GET['variable']) > 0 ? $_GET['variable'] : 'empty';
$empty = 'No variable given';

// Safely look up the requested variable by name without eval() (CWE-95).
if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $variable) && isset($$variable)) {
    echo $$variable;
} else {
    echo $empty;
}

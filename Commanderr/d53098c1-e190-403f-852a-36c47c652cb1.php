<?php

require_once("/home/rconfig/classes/usersession.class.php");
require_once("/home/rconfig/classes/ADLog.class.php");
require_once("/home/rconfig/config/functions.inc.php");

$log = ADLog::getInstance();
if (!$session->logged_in) {
    echo 'Don\'t bother trying to hack me!!!!!<br /> This hack attempt has been logged';
    $log->Warn("Security Issue: Some tried to access this file directly from IP: " . $_SERVER['REMOTE_ADDR'] . " & Username: " . $session->username . " (File: " . $_SERVER['PHP_SELF'] . ")");
    // need to add authentication to this script
    header("Location: " . $config_basedir . "login.php");
} else {

    require_once("../../../classes/db2.class.php");

    $db2 = new db2();
    $log = ADLog::getInstance();

// simple script runtime check 
    $Start = getTime();

    $errors = array();

    if (isset($_GET['searchTerm']) && is_string($_GET['searchTerm']) && !empty($_GET['searchTerm'])) {
        /* validation */
        $searchTerm = escapeshellarg($_GET['searchTerm']);
        $catId = $_GET['catId'];
        $catCommand = $_GET['catCommand'];
        $nodeId = $_GET['nodeId'];
        $grepNumLineStr = isset($_GET['numLinesStr']) ? $_GET['numLinesStr'] : '';
        $grepNumLine = $_GET['noLines'];
        $username = $_SESSION['username'];

        // validate nodeId is an integer
        if (empty($nodeId)) {
            $nodeId = '';
        } elseif (preg_match('/^[0-9]+$/', (string)$nodeId)) {
            $nodeId = '/' . $nodeId . '/';
        } else {
            die("Invalid nodeId");
        }

        // validate numLinesStr: either empty or a grep line-count flag like -5
        if ($grepNumLineStr === '') {
            // leave empty
        } elseif (preg_match('/^-?[0-9]+$/', (string)$grepNumLineStr)) {
            $grepNumLineStr = escapeshellarg($grepNumLineStr);
        } else {
            die("Invalid numLinesStr");
        }

        // validate catCommand (used as a find -name pattern)
        $catCommand = escapeshellarg($catCommand);

        $returnArr = array();

        // Get the category Name from the Category selected    
        $db2->query("SELECT categoryName from `categories` WHERE id = :catId");
        $db2->bind(':catId', $catId);
        $resultCat = $db2->resultset();
        $returnArr['category'] = $resultCat[0]['categoryName'];

        // get total file count
        $fileCount = array();
        $subDir = "";
        if (!empty($returnArr['category'])) {
            $subDir = "/" . $returnArr['category'];
        }

        $searchPath = escapeshellarg("/home/rconfig/data" . $subDir . $nodeId);
        exec("find " . $searchPath . " -maxdepth 10 -type f | wc -l", $fileCountArr);
        $returnArr['fileCount'] = $fileCountArr['0'];

        //next find all instances of the search term under the specific cat/dir
        $command = 'find ' . $searchPath . ' -name ' . $catCommand . ' | xargs grep -il ' . $grepNumLineStr . ' ' . $searchTerm . ' | while read file ; do echo File:"$file"; grep ' . $grepNumLineStr . ' ' . $searchTerm . ' "$file" ; done';
        // echo $command;die();
        exec($command, $searchArr);

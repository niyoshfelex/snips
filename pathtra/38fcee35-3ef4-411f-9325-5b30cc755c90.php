<?php
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    header('Content-Type: application/json');
    $fileContent = array('file' => false);

    if (isset($_POST['file'])) {
        $baseDir = '/var/www/html/';
        $requested = (string) $_POST['file'];

        // Reject stream wrappers (php://, data://, etc.).
        if (strpos($requested, '://') !== false) {
            echo json_encode($fileContent);
            exit();
        }

        // Strip any directory components; only allow a bare filename.
        $safeName = basename($requested);
        $target = $baseDir . $safeName;

        // Resolve and enforce containment within the base directory.
        $realBase = realpath($baseDir);
        $realTarget = realpath($target);

        if ($realBase !== false && $realTarget !== false
            && strpos($realTarget, $realBase . DIRECTORY_SEPARATOR) === 0
            && is_file($realTarget)) {
            $fileContent['file'] = file_get_contents($realTarget);
        }
    }

    echo json_encode($fileContent);
}

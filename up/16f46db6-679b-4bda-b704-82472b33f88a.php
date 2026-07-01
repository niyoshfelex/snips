<?php
if (isset($_GET["source"]))
    die(highlight_file(__FILE__));

session_start();

if (!isset($_SESSION["home"])) {
    $_SESSION["home"] = bin2hex(random_bytes(20));
}
$userdir = "images/{$_SESSION["home"]}/";
if (!file_exists($userdir)) {
    mkdir($userdir);
}

// Strict allowlist: real image type => safe extension.
$allowed_ext = array(
    "jpg",
    "jpeg",
    "png",
    "gif",
);
$type_to_ext = array(
    IMAGETYPE_JPEG => "jpg",
    IMAGETYPE_PNG  => "png",
    IMAGETYPE_GIF  => "gif",
);


if (isset($_POST["upload"])) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("yuuuge fail");
    }

    $tmp_name = $_FILES["image"]["tmp_name"];
    $name = $_FILES["image"]["name"];
    $parts = explode(".", $name);
    $ext = strtolower(array_pop($parts));

    // Enforce a strict extension allowlist (case-insensitive).
    if (!in_array($ext, $allowed_ext, TRUE)) {
        die("lol nice try, but im not stupid dude...");
    }

    // Verify the real image type from the content, not the name.
    $image_type = exif_imagetype($tmp_name);
    if ($image_type === FALSE || !isset($type_to_ext[$image_type])) {
        die("not an image.");
    }

    $image_size = getimagesize($tmp_name);
    if ($image_size === FALSE || $image_size[0] !== 1337 || $image_size[1] !== 1337) {
        die("lol noob, your pic is not l33t enough");
    }

    // Rename to a safe generated filename with the verified extension.
    $safe_name = bin2hex(random_bytes(16)) . "." . $type_to_ext[$image_type];
    move_uploaded_file($tmp_name, $userdir . $safe_name);
}

echo "<h3>Your <a href=$userdir>files</a>:</h3><ul>";
foreach(glob($userdir . "*") as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

?>

<h1>Upload your pics!</h1>
<form method="POST" action="?" enctype="multipart/form-data">
    <input type="file" name="image">
    <input type="submit" name=upload>
</form>
<!-- /?source -->

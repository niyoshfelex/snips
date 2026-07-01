class Challenge {
    const UPLOAD_DIRECTORY = './solutions/';

    // Allowlist of safe, non-executable extensions for solution files,
    // each mapped to the expected MIME content type.
    const ALLOWED_TYPES = array(
        'txt'  => array('text/plain'),
        'pdf'  => array('application/pdf'),
        'zip'  => array('application/zip', 'application/x-zip-compressed'),
        'png'  => array('image/png'),
        'jpg'  => array('image/jpeg'),
        'jpeg' => array('image/jpeg'),
    );

    private $file;

    public function __construct($file) {
        $this->file = $file;
    }

    public function __destruct() {
        // Basic sanity checks on the uploaded file.
        if (!is_array($this->file)
            || !isset($this->file['tmp_name'], $this->file['name'])
            || !is_uploaded_file($this->file['tmp_name'])) {
            return;
        }

        // Validate the extension against the allowlist (executable
        // extensions such as .php are therefore rejected).
        $ext = strtolower(pathinfo($this->file['name'], PATHINFO_EXTENSION));
        if (!array_key_exists($ext, self::ALLOWED_TYPES)) {
            return;
        }

        // Verify the real content type of the file, not the client-supplied one.
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $this->file['tmp_name']) : false;
        if ($finfo) {
            finfo_close($finfo);
        }
        if ($mime === false || !in_array($mime, self::ALLOWED_TYPES[$ext], true)) {
            return;
        }

        // Store under a safe, generated filename with the allowlisted
        // extension. The attacker-supplied name is never used verbatim.
        $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
        move_uploaded_file(
            $this->file['tmp_name'],
            self::UPLOAD_DIRECTORY . $safeName
        );
    }
}

$challenge = new Challenge($_FILES['solution']);

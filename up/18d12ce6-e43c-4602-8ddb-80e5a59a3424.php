
	// Allowlist of real image types mapped to safe extensions.
	$allowed = array(
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
	);

	$uploaded_tmp = $_FILES[ 'uploaded' ][ 'tmp_name' ];

	// Verify the actual file content, not the client-supplied MIME type.
	$finfo = finfo_open( FILEINFO_MIME_TYPE );
	$real_type = $finfo ? finfo_file( $finfo, $uploaded_tmp ) : false;
	if( $finfo ) {
		finfo_close( $finfo );
	}

	// Is it really an image?
	if( is_uploaded_file( $uploaded_tmp ) &&
		$real_type !== false && isset( $allowed[ $real_type ] ) &&
		getimagesize( $uploaded_tmp ) !== false &&
		( $uploaded_size < 100000 ) ) {

		// Use a safe generated filename with an allowlisted extension.
		$target_dir  = dirname( $target_path ) . DIRECTORY_SEPARATOR;
		$safe_name   = bin2hex( random_bytes( 16 ) ) . '.' . $allowed[ $real_type ];
		$target_path = $target_dir . $safe_name;

		// Can we move the file to the upload folder?
		if( !move_uploaded_file( $uploaded_tmp, $target_path ) ) {
			// No
			$html .= '<pre>Your image was not uploaded.</pre>';
		}
		else {
			// Yes!
			$html .= "<pre>{$target_path} succesfully uploaded!</pre>";
		}
	}
	else {
		// Invalid file
		$html .= '<pre>Your image was not uploaded. We can only accept JPEG or PNG images.</pre>';
	}
}

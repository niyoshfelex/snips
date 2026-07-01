<?php

if( isset( $_POST[ 'Upload' ] ) ) {
	// Where are we going to be writing to?
	$upload_dir = DVWA_WEB_PAGE_TO_ROOT . "hackable/uploads/";

	// Allowlist of image types mapped to safe extensions.
	$allowed = array(
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/gif'  => 'gif',
	);

	$tmp_name = $_FILES[ 'uploaded' ][ 'tmp_name' ];

	// Verify the real content type from the file bytes, not the client.
	$finfo = finfo_open( FILEINFO_MIME_TYPE );
	$mime  = $finfo ? finfo_file( $finfo, $tmp_name ) : false;
	if( $finfo ) {
		finfo_close( $finfo );
	}

	if( !is_uploaded_file( $tmp_name ) || $mime === false || !isset( $allowed[ $mime ] ) || getimagesize( $tmp_name ) === false ) {
		// Not a valid image
		$html .= '<pre>Your image was not uploaded. We can only accept JPEG, PNG or GIF images.</pre>';
	}
	else {
		// Generate a safe server-side filename with an allowlisted extension.
		$safe_name   = bin2hex( random_bytes( 16 ) ) . '.' . $allowed[ $mime ];
		$target_path = $upload_dir . $safe_name;

		// Can we move the file to the upload folder?
		if( !move_uploaded_file( $tmp_name, $target_path ) ) {
			// No
			$html .= '<pre>Your image was not uploaded.</pre>';
		}
		else {
			// Yes!
			$html .= "<pre>{$target_path} succesfully uploaded!</pre>";
		}
	}
}

?>

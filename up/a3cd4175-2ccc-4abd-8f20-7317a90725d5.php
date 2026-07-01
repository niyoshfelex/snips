	$uploaded_name = $_FILES[ 'uploaded' ][ 'name' ];
	$uploaded_ext  = substr( $uploaded_name, strrpos( $uploaded_name, '.' ) + 1);
	$uploaded_size = $_FILES[ 'uploaded' ][ 'size' ];
	$uploaded_tmp  = $_FILES[ 'uploaded' ][ 'tmp_name' ];

	// Map the real (verified) image type to a safe extension.
	$type_to_ext = array(
		IMAGETYPE_JPEG => 'jpg',
		IMAGETYPE_PNG  => 'png',
	);
	$image_info = getimagesize( $uploaded_tmp );
	$image_type = $image_info ? $image_info[2] : false;

	// Is it an image?
	if( is_uploaded_file( $uploaded_tmp ) &&
		( strtolower( $uploaded_ext ) == "jpg" || strtolower( $uploaded_ext ) == "jpeg" || strtolower( $uploaded_ext ) == "png" ) &&
		( $uploaded_size < 100000 ) &&
		$image_type !== false && isset( $type_to_ext[ $image_type ] ) ) {

		// Never reuse the client filename: generate a random safe name
		// with an allowlisted image extension so it cannot execute as PHP.
		$target_dir  = dirname( $target_path ) . DIRECTORY_SEPARATOR;
		$safe_name   = bin2hex( random_bytes( 16 ) ) . '.' . $type_to_ext[ $image_type ];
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
		$html .= '<pre>Your image was not uploaded. We can only accept JPEG or PNG images.</pre>'

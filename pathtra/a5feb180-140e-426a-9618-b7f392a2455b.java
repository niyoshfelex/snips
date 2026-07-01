Intent in = getIntent();
String path = in.getStringExtra("path");
if(path == null)
return;
try {
	File baseDir = getFilesDir();
	File target = new File(baseDir, path);
	String canonicalBase = baseDir.getCanonicalPath() + File.separator;
	String canonicalTarget = target.getCanonicalPath();
	if(!canonicalTarget.startsWith(canonicalBase))
	{
		Log.e(TAG, "Attempt to write outside app-private directory");
		return;
	}
	writeToFile(canonicalTarget);
} catch (IOException e) {
	Log.e(TAG, "Invalid path", e);
	return;
}

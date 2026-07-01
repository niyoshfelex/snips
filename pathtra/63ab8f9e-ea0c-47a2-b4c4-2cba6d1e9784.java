def path = System.console().readLine 'Enter file path:'
def base = new File("/safe_dir/").getCanonicalPath() + File.separator
File f = new File(path);
if (f.getCanonicalPath().startsWith(base))
{
	f.delete()
}

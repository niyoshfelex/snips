import java.util.zip.ZipFile;
import java.util.zip.ZipEntry;
⋮
public void extract(ZipFile zip) {
     ⋮
     String toDir = "/my/target/directory/";
     Enumeration entries = zip.entries();
     while (entries.hasMoreElements()) {
        ZipEntry zipEntry = entries.nextElement();
        ⋮
        File file = new File(toDir, zipEntry.getName());
        // Prevent Zip Slip: ensure the resolved path stays within toDir
        String canonicalDir = new File(toDir).getCanonicalPath();
        String canonicalDest = file.getCanonicalPath();
        if (!canonicalDest.startsWith(canonicalDir + File.separator)) {
            throw new IOException("Zip entry is outside of the target directory: " + zipEntry.getName());
        }
        InputStream istr = zipFile.getInputStream(zipEntry);
        final OutputStream os = Files.newOutputStream(file.toPath());
        bos  = new BufferedOutputStream(os);
        IOUtils.copy(bis, bos);
	
    }
}

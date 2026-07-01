#include <stdio.h>
#include <stdlib.h>
#include <unistd.h>
#include <fcntl.h>
#include <errno.h>

#define MY_TMP_FILE "/tmp/file.tmp"


int main(int argc, char* argv[])
{
    FILE * tmpFile;
    /* Atomically create the file, failing if it already exists or is a
       symlink, eliminating the access()/fopen() TOCTOU race. */
    int fd = open(MY_TMP_FILE, O_WRONLY | O_CREAT | O_EXCL | O_NOFOLLOW, 0600);
    if (fd == -1) {
        if (errno == EEXIST) {
            printf("File exists!\n");
        }
        return EXIT_FAILURE;
    }

    tmpFile = fdopen(fd, "w");
    if (tmpFile == NULL) {
        close(fd);
        return EXIT_FAILURE;
    }
 
    fputs("Some text...\n", tmpFile);
 
    fclose(tmpFile);
    /* You successfully overwrote /etc/passwd (at least if you ran this as root) */
 
    return EXIT_SUCCESS;
}

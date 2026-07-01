using System;
using System.IO;
using System.IO.Compression;

namespace myApp
{
    class Program
    {
    static void Main(string[] args)
    {
        string zipPath = "/home/snoopy/extract/evil.zip";
        Console.WriteLine("Enter Path of Zip File to extract:");
        string zipPath = Console.ReadLine();
        Console.WriteLine("Enter Path of Destination Folder");
        string extractPath = Console.ReadLine();

        using (ZipArchive archive = ZipFile.OpenRead(zipPath))
        {
            foreach (ZipArchiveEntry entry in archive.Entries)
            {
 
                    string destRoot = Path.GetFullPath(extractPath);
                    if (!destRoot.EndsWith(Path.DirectorySeparatorChar))
                        destRoot += Path.DirectorySeparatorChar;
                    string destPath = Path.GetFullPath(Path.Combine(destRoot, entry.FullName));
                    if (!destPath.StartsWith(destRoot, StringComparison.Ordinal))
                    {
                        Console.WriteLine("Skipping entry outside extract path: " + entry.FullName);
                        continue;
                    }
                    entry.ExtractToFile(destPath);
                    Console.WriteLine(extractPath);
                }
            }
        } 
    }
}


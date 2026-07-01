using Microsoft.AspNetCore.Mvc;

namespace WebFox.Controllers.PathTraversal
{
    public class PathTraversalTest1 : ControllerBase
    {
        private const string RootFolder = @"C:\Temp\Data\";

        [HttpGet("{path}")]
        public void Test(string path)
        {
            var rootFull = System.IO.Path.GetFullPath(RootFolder);
            if (!rootFull.EndsWith(System.IO.Path.DirectorySeparatorChar))
                rootFull += System.IO.Path.DirectorySeparatorChar;
            var fileName = System.IO.Path.GetFileName(path);
            var fullPath = System.IO.Path.GetFullPath(System.IO.Path.Combine(rootFull, fileName));
            if (!fullPath.StartsWith(rootFull, System.StringComparison.Ordinal))
                throw new System.UnauthorizedAccessException("Path traversal attempt detected.");
            System.IO.File.Delete(fullPath);
        }


    }
}

using System.IO;
using Microsoft.AspNetCore.Mvc;

namespace WebFox.Controllers.PathTraversal
{
    public class PathTraversalTest3 : ControllerBase
    {
        private const string RootFolder = @"C:\Temp\Data\"; 
        
        [HttpGet("{userInput}")]
        public void Test(string userInput)    
        {
            string[] lines = { "First line", "Second line", "Third line" };
            var rootFull = Path.GetFullPath(RootFolder);
            if (!rootFull.EndsWith(Path.DirectorySeparatorChar))
                rootFull += Path.DirectorySeparatorChar;
            var fullPath = Path.GetFullPath(Path.Combine(rootFull, userInput));
            if (!fullPath.StartsWith(rootFull, System.StringComparison.Ordinal))
                throw new System.UnauthorizedAccessException("Path traversal attempt detected.");
            using (var outputFile = new StreamWriter(fullPath))
            {
                foreach (var line in lines)
                    outputFile.WriteLine(line);
            }
        }
    }
}
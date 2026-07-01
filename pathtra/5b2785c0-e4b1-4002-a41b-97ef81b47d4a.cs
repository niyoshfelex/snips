using System;
using System.IO;
using Microsoft.AspNetCore.Mvc;

namespace WebFox.Controllers.PathTraversal
{
    public class PathTraversalTest2 : ControllerBase
    {
        private const string RootFolder = @"C:\Temp\Data\";

        [HttpGet("{userInput}")]
        public void Test(string userInput)    
        {    
            try
            {
                var rootFull = Path.GetFullPath(RootFolder);
                if (!rootFull.EndsWith(Path.DirectorySeparatorChar))
                    rootFull += Path.DirectorySeparatorChar;
                var fileName = Path.GetFileName(userInput);
                var fullPath = Path.GetFullPath(Path.Combine(rootFull, fileName));
                if (!fullPath.StartsWith(rootFull, StringComparison.Ordinal))
                    throw new UnauthorizedAccessException("Path traversal attempt detected.");
                System.IO.File.Delete(fullPath);
            }    
            catch (IOException ioExp)    
            {    
                Console.WriteLine(ioExp.Message);    
            }
            Console.ReadKey();    
        }
    }
}
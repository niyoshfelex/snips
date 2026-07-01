
using Microsoft.AspNetCore.Mvc;
using System;
using System.Collections.Generic;
using System.Diagnostics;

namespace WebFox.Controllers
{
    [Route("api/[controller]")]
    [ApiController]
    public class OsInjection : ControllerBase
    {
        // Strict allowlist of executables that are permitted to run.
        private static readonly IReadOnlyDictionary<string, string> AllowedBinaries =
            new Dictionary<string, string>(StringComparer.Ordinal)
            {
                ["hostname"] = "/bin/hostname",
                ["uptime"] = "/usr/bin/uptime",
                ["whoami"] = "/usr/bin/whoami",
            };

        [HttpGet("{binFile}")]
        public string os(string binFile)
        {
            if (binFile == null || !AllowedBinaries.TryGetValue(binFile, out string resolvedPath))
            {
                throw new ArgumentException("The requested executable is not permitted.", nameof(binFile));
            }

            Process p = new Process();
            p.StartInfo.FileName = resolvedPath; // Only allowlisted, fully qualified paths reach here.
            p.StartInfo.UseShellExecute = false;
            p.StartInfo.RedirectStandardOutput = true;
            p.Start();
            string output = p.StandardOutput.ReadToEnd();
            p.Dispose();
            return output;
        }
    }
}
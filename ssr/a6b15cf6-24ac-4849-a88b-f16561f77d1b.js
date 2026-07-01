const express = require('express');
const router = express.Router()
const request = require('request');
const dns = require('dns');
const net = require('net');

// Reject IPs in private, loopback, link-local and metadata ranges.
const isPrivateIp = (ip) => {
    if (net.isIPv4(ip)) {
        const p = ip.split('.').map(Number);
        if (p[0] === 0) return true;                       // 0.0.0.0/8
        if (p[0] === 127) return true;                     // 127.0.0.0/8 loopback
        if (p[0] === 10) return true;                      // 10.0.0.0/8
        if (p[0] === 172 && p[1] >= 16 && p[1] <= 31) return true; // 172.16.0.0/12
        if (p[0] === 192 && p[1] === 168) return true;     // 192.168.0.0/16
        if (p[0] === 169 && p[1] === 254) return true;     // 169.254.0.0/16 link-local + metadata
        return false;
    }
    if (net.isIPv6(ip)) {
        const lower = ip.toLowerCase();
        if (lower === '::1') return true;                  // loopback
        if (lower === '::') return true;                   // unspecified
        if (lower.startsWith('fe80')) return true;         // link-local
        // fc00::/7 unique-local (fc.. or fd..)
        if (lower.startsWith('fc') || lower.startsWith('fd')) return true;
        return false;
    }
    return true;
};

// Validate scheme and resolve host, blocking private/internal targets (SSRF).
const isPublicUrl = (rawUrl, cb) => {
    let parsed;
    try {
        parsed = new URL(rawUrl);
    } catch (e) {
        return cb(false);
    }
    if (parsed.protocol !== 'http:' && parsed.protocol !== 'https:') {
        return cb(false);
    }
    const host = parsed.hostname;
    // If host is already a literal IP, check it directly.
    if (net.isIP(host)) {
        return cb(!isPrivateIp(host));
    }
    dns.lookup(host, { all: true }, (err, addresses) => {
        if (err || !addresses || addresses.length === 0) {
            return cb(false);
        }
        // Reject if ANY resolved address is private.
        const ok = addresses.every(a => !isPrivateIp(a.address));
        cb(ok);
    });
};

router.post('/downlad-url', (req, res) => {
    isPublicUrl(req.body.url, (ok) => {
        if (!ok) {
            return res.status(400).send('Invalid or disallowed URL');
        }
        downloadURL(req.body.url, () =>{
            res.send('Done')
        })
    });
});

const downloadURL = (url, onend) => {
    const opts = {
      uri: url,
      method: 'GET',
      // Do not follow redirects to arbitrary (possibly internal) hosts.
      followAllRedirects: false,
      followRedirect: false
    }

    request(opts)
      .on('data', ()=>{})
      .on('end', () => onend())
      .on('error', (err) => console.log(err, 'controller.url.download.error'))
}

module.exports = router

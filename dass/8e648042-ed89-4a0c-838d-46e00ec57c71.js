const express = require('express');
const router = express.Router()


router.post("/list-users", (req, res) => { 
    var obj = req.body.users;
    var someArr = [];

    // Potential DoS if obj.length is large.
    for (var i = 0; i < obj.length; i++) { 
        someArr.push(obj[i]);
    } 

    //doing something with the code
    const escapeHtml = (s) => String(s).replace(/[&<>"'`]/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;'
    })[c]);
    res.type('text/plain');
    res.send(someArr.map(escapeHtml).join(','));
});


module.exports = router

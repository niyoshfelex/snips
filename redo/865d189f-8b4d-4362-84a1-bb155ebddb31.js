const express = require('express');
const router = express.Router()


router.get("/tstMe", (req, res) => {
    // Linear-time, anchored regex (no nested quantifier) plus a length bound
    // to prevent catastrophic backtracking (ReDoS).
    var r = /^[a-z]+$/;

    const id = req.params.id;
    if (typeof id !== 'string' || id.length > 100) {
        return res.send(false);
    }
    let match = r.test(id);
    res.send(match)

});


module.exports = router

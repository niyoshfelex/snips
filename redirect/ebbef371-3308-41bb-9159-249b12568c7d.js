
console.log('WIP')
const express = require('express');
const router = express.Router()

router.get('/login',function(req, res){
    let followPath = req.query.path;
    if(req.session.isAuthenticated()){
        res.redirect('http://example.com/'+followPath); //false positive
    }else{
        res.redirect('/');
    }
}); 

// Only allow safe relative paths; reject absolute/external URLs (open redirect).
function safeRedirectTarget(target) {
    if (typeof target !== 'string') return '/';
    if (target.startsWith('/') && !target.startsWith('//') && !target.startsWith('/\\')) {
        return encodeURI(target);
    }
    return '/';
}

router.get('/goto',function(req, res){
    let url = safeRedirectTarget(req.query.url);
    res.redirect(url);
});


module.exports = router

const express = require('express');
const router = express.Router()

const lodash = require('lodash');

// Recursively strip dangerous keys that could pollute Object.prototype.
const FORBIDDEN_KEYS = ['__proto__', 'constructor', 'prototype'];
function sanitize(value) {
    if (Array.isArray(value)) {
        return value.map(sanitize);
    }
    if (value && typeof value === 'object') {
        const clean = {};
        for (const key of Object.keys(value)) {
            if (FORBIDDEN_KEYS.includes(key)) {
                continue;
            }
            clean[key] = sanitize(value[key]);
        }
        return clean;
    }
    return value;
}

function check(req, res) {

    let config = {};
    const parsed = sanitize(JSON.parse(req.body.config));
    // isAdmin must never be settable through user-supplied config.
    if (parsed && typeof parsed === 'object') {
        delete parsed.isAdmin;
    }
    lodash.defaultsDeep(config, parsed);

    let user = getCurrentUser();
    if(!user){
      user = {};
    }
    
    if (user.isAdmin && user.isAdmin === true) {
        res.send('Welcome Admin')
    }else{
        res.send('Welcome User')
    }
}

//fake function that get current user from session or db
function getCurrentUser(){
  return false;
}


router.post('/check-user',check)

module.exports = router

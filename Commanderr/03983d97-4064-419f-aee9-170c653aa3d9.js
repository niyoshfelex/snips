const express = require('express');
const router = express.Router()

const { execFile, spawn }  = require('child_process');

// Only allow plain paths / hostnames: no shell metacharacters.
const SAFE_ARG = /^[A-Za-z0-9._\-\/:]+$/;

router.post('/ping', (req,res) => {
    const target = req.body.url;
    if (typeof target !== 'string' || !SAFE_ARG.test(target)) {
        return res.status(400).send('error');
    }
    // Run a fixed binary with the user value passed as a separate argument
    // (no shell), so metacharacters cannot inject additional commands.
    execFile('ping', ['-c', '1', target], (error) => {
        if (error) {
            return res.send('error');
        }
        res.send('pong')
    })

})

router.post('/gzip', (req,res) => {
    const filePath = req.query.file_path;
    if (typeof filePath !== 'string' || !SAFE_ARG.test(filePath)) {
        return res.status(400).send('error');
    }
    execFile(
        'gzip', [filePath],
        function (err, data) {
          console.log('err: ', err)
          console.log('data: ', data);
          res.send('done');
    });
})

router.get('/run', (req,res) => {
   let cmd = req.params.cmd;
   runMe(cmd,res)
});

function runMe(cmd,res){
//    return spawn(cmd);

    const cmdRunning = spawn(cmd, []);
    cmdRunning.on('close', (code) => {
        res.send(`child process exited with code ${code}`);
    });
}

module.exports = router

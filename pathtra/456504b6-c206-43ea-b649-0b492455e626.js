const express = require('express')
const fs = require('fs')
const path = require('path')
const app = express()
const port = 3000

// Base directory that served files are confined to.
const BASE_DIR = path.resolve(__dirname, 'files')

app.get('/', (req, res) => {
  try {
    const file = readFile(req.query.name).toString()
    res.send(file)
  } catch (e) {
    res.status(400).send('Invalid path')
  }
})


function readFile(userPath){

    // Only a filename is expected; strip any directory components.
    const safeName = path.basename(String(userPath || ''))
    const resolved = path.resolve(BASE_DIR, safeName)
    const rel = path.relative(BASE_DIR, resolved)
    if (rel.startsWith('..') || path.isAbsolute(rel)) {
      throw new Error('Invalid path')
    }
    return fs.readFileSync(resolved);

  }



app.listen(port, () => {
  console.log(`Example app listening at http://localhost:${port}`)
})

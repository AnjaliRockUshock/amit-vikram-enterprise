const express = require('express');
const path = require('path');

const app = express();
const port = Number(process.env.PORT) || 3000;
const host = process.env.HOST || '127.0.0.1';

app.use(express.static(path.join(__dirname, 'public')));

app.listen(port, host, () => {
  console.log(`Storefront running at http://${host}:${port}`);
});

const express = require('express');
const path = require('path');
const app = express();
const port = 3000;

// Обработка callback — отдаём HTML страницу с JS для парсинга токена
app.get('/callback', (req, res) => {
  res.sendFile(path.join(__dirname, 'callback.html'));
});

app.listen(port, () => {
  console.log(`Server is running on http://localhost:${port}`);
})
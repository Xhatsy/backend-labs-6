const express = require('express');
const app = express();
const port = 3001;

// обработка маршрута для callback
app.get('/callback', (req, res) => {
    const code = req.query.code;
    if (code) {
        res.send(`<h1>Received code: ${code}</h1>`);
    } else {
        res.send('<h1>No code received</h1>');
    }
});

// Запуск сервера
app.listen(port, () => {
    console.log(`Server is running on http://localhost:${port}`);
});

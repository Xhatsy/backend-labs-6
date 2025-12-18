const express = require('express');
const swaggerUi = require('swagger-ui-express');
const YAML = require('yamljs');
const app = express();
const port = 3000;

// Загружаем OpenAPI спецификацию
const swaggerDocument = YAML.load('./openapi.yaml');

app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(swaggerDocument));

// Пример защищённой ручки
app.get('/secure-endpoint', (req, res) => {
  res.json({ message: 'Доступ к защищённому ресурсу получен!' });
});

app.listen(port, () => {
  console.log(` Сервер запущен: http://localhost:${port}`);
  console.log(` Документация доступна на: http://localhost:${port}/api-docs`);
});

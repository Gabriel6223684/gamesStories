const express = require("express");
const path = require("path");

const app = express();
const PORT = 3000;

app.use("/assets", express.static(path.join(__dirname, "./app/views/assets")));

const routes = require("./app/routes/routes.js");
app.use(routes);

app.listen(PORT, () => {
  console.log(`Servidor rodando em http://localhost:${PORT}`);
});

const express = require("express");
const path = require("path");

const app = express();

// ✅ LIBERA arquivos estáticos PRIMEIRO
app.use(express.static(path.join(__dirname, "frontend")));

// ❌ login / auth vem DEPOIS
app.use((req, res, next) => {
  // sua lógica de autenticação
  next();
});

app.listen(3000);

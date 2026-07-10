const express = require("express");
const path = require("path");

const router = express.Router();

router.get("/", (req, res) => {
  const arquivo = path.resolve(__dirname, "../src/index.html");
  console.log("INDEX:", arquivo);
  res.sendFile(arquivo);
});

module.exports = router;

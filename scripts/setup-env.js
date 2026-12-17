const fs = require("fs");

if (!fs.existsSync(".env")) fs.copyFileSync(".env.example", ".env");
if (!fs.existsSync("database/database.sqlite"))
  fs.writeFileSync("database/database.sqlite", "");

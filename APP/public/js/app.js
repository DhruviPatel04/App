"use strict";

// Core dependencies
const express = require("express");
const bodyParser = require("body-parser");
const cors = require("cors");

// Route imports
const apiRoutes = require("./routes/apiRoutes");

// Create the Express app
const app = express();

// ----------------------
// MIDDLEWARE
// ----------------------

// Enable CORS
app.use(cors());

// Parse incoming JSON requests
app.use(bodyParser.json());

// Parse URL-encoded requests
app.use(bodyParser.urlencoded({ extended: true }));

// ----------------------
// ROUTES
// ----------------------
app.use("/api", apiRoutes);

// ----------------------
// ERROR HANDLING
// ----------------------

// Catch 404 errors
app.use((req, res, next) => {
  res.status(404).json({ message: "Resource not found" });
});

// Generic error handler
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(err.status || 500).json({
    message: err.message || "Internal server error",
  });
});

// ----------------------
// SERVER START
// ----------------------
const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
  console.log(`Server is running on port ${PORT}`);
});

module.exports = app;

"use strict";

// Mock database - replace with your real DB logic
let users = [
  { id: 1, name: "Alice", email: "alice@example.com", role: "user" },
  { id: 2, name: "Bob", email: "bob@example.com", role: "admin" },
];

// ----------------------
// GET ALL USERS
// ----------------------
exports.getAllUsers = (req, res) => {
  res.status(200).json({
    success: true,
    data: users,
  });
};

// ----------------------
// GET SINGLE USER BY ID
// ----------------------
exports.getUserById = (req, res) => {
  const userId = parseInt(req.params.id);
  const user = users.find((u) => u.id === userId);

  if (!user) {
    return res.status(404).json({ success: false, message: "User not found" });
  }

  res.status(200).json({
    success: true,
    data: user,
  });
};

// ----------------------
// CREATE NEW USER
// ----------------------
exports.createUser = (req, res) => {
  const { name, email, role } = req.body;

  const newUser = {
    id: users.length + 1,
    name,
    email,
    role: role || "user",
  };

  users.push(newUser);

  res.status(201).json({
    success: true,
    message: "User created successfully",
    data: newUser,
  });
};

// ----------------------
// UPDATE EXISTING USER
// ----------------------
exports.updateUser = (req, res) => {
  const userId = parseInt(req.params.id);
  const user = users.find((u) => u.id === userId);

  if (!user) {
    return res.status(404).json({ success: false, message: "User not found" });
  }

  const { name, email, role } = req.body;
  if (name) user.name = name;
  if (email) user.email = email;
  if (role) user.role = role;

  res.status(200).json({
    success: true,
    message: "User updated successfully",
    data: user,
  });
};

// ----------------------
// DELETE USER
// ----------------------
exports.deleteUser = (req, res) => {
  const userId = parseInt(req.params.id);
  const index = users.findIndex((u) => u.id === userId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "User not found" });
  }

  users.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "User deleted successfully",
  });
};

"use strict";

// Mock database - replace with actual DB connection
let settings = {
  id: 1,
  description: "Default site description",
  shortDescription: "Short desc",
  logo: "logo.png",
  photo: "banner.jpg",
  address: "123 Main St",
  phone: "123-456-7890",
  email: "info@example.com",
};

// ----------------------
// GET SETTINGS
// ----------------------
exports.getSettings = (req, res) => {
  res.status(200).json({
    success: true,
    data: settings,
  });
};

// ----------------------
// UPDATE SETTINGS
// ----------------------
exports.updateSettings = (req, res) => {
  const {
    description,
    shortDescription,
    logo,
    photo,
    address,
    phone,
    email,
  } = req.body;

  if (description) settings.description = description;
  if (shortDescription) settings.shortDescription = shortDescription;
  if (logo) settings.logo = logo;
  if (photo) settings.photo = photo;
  if (address) settings.address = address;
  if (phone) settings.phone = phone;
  if (email) settings.email = email;

  res.status(200).json({
    success: true,
    message: "Settings updated successfully",
    data: settings,
  });
};

// ----------------------
// RESET SETTINGS TO DEFAULT
// ----------------------
exports.resetSettings = (req, res) => {
  settings = {
    id: 1,
    description: "Default site description",
    shortDescription: "Short desc",
    logo: "logo.png",
    photo: "banner.jpg",
    address: "123 Main St",
    phone: "123-456-7890",
    email: "info@example.com",
  };

  res.status(200).json({
    success: true,
    message: "Settings reset to default",
    data: settings,
  });
};

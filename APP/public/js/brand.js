"use strict";

// Mock database for brands - replace with real DB queries
let brands = [
  { id: 1, title: "Primark", slug: "primark", status: "active" },
  { id: 2, title: "Mango", slug: "mango", status: "active" },
];

// ----------------------
// GET ALL BRANDS
// ----------------------
exports.getAllBrands = (req, res) => {
  res.status(200).json({
    success: true,
    data: brands,
  });
};

// ----------------------
// GET SINGLE BRAND
// ----------------------
exports.getBrandById = (req, res) => {
  const brandId = parseInt(req.params.id);
  const brand = brands.find((b) => b.id === brandId);

  if (!brand) {
    return res.status(404).json({
      success: false,
      message: "Brand not found",
    });
  }

  res.status(200).json({
    success: true,
    data: brand,
  });
};

// ----------------------
// CREATE NEW BRAND
// ----------------------
exports.createBrand = (req, res) => {
  const { title, slug, status } = req.body;
  const newBrand = {
    id: brands.length + 1,
    title,
    slug,
    status: status || "inactive",
  };
  brands.push(newBrand);

  res.status(201).json({
    success: true,
    message: "Brand created successfully",
    data: newBrand,
  });
};

// ----------------------
// UPDATE BRAND
// ----------------------
exports.updateBrand = (req, res) => {
  const brandId = parseInt(req.params.id);
  const brand = brands.find((b) => b.id === brandId);

  if (!brand) {
    return res.status(404).json({
      success: false,
      message: "Brand not found",
    });
  }

  const { title, slug, status } = req.body;

  if (title) brand.title = title;
  if (slug) brand.slug = slug;
  if (status) brand.status = status;

  res.status(200).json({
    success: true,
    message: "Brand updated successfully",
    data: brand,
  });
};

// ----------------------
// DELETE BRAND
// ----------------------
exports.deleteBrand = (req, res) => {
  const brandId = parseInt(req.params.id);
  const index = brands.findIndex((b) => b.id === brandId);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: "Brand not found",
    });
  }

  const deletedBrand = brands.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Brand deleted successfully",
    data: deletedBrand[0],
  });
};

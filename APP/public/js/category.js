"use strict";

// Mock database for categories - replace with real DB queries
let categories = [
  {
    id: 1,
    title: "Electronics",
    slug: "electronics",
    status: "active",
  },
  {
    id: 2,
    title: "Clothing",
    slug: "clothing",
    status: "active",
  },
];

// ----------------------
// GET ALL CATEGORIES
// ----------------------
exports.getAllCategories = (req, res) => {
  res.status(200).json({
    success: true,
    data: categories,
  });
};

// ----------------------
// GET SINGLE CATEGORY
// ----------------------
exports.getCategoryById = (req, res) => {
  const categoryId = parseInt(req.params.id);
  const category = categories.find((c) => c.id === categoryId);

  if (!category) {
    return res.status(404).json({
      success: false,
      message: "Category not found",
    });
  }

  res.status(200).json({
    success: true,
    data: category,
  });
};

// ----------------------
// CREATE NEW CATEGORY
// ----------------------
exports.createCategory = (req, res) => {
  const { title, slug, status } = req.body;
  const newCategory = {
    id: categories.length + 1,
    title,
    slug,
    status: status || "inactive",
  };
  categories.push(newCategory);

  res.status(201).json({
    success: true,
    message: "Category created successfully",
    data: newCategory,
  });
};

// ----------------------
// UPDATE CATEGORY
// ----------------------
exports.updateCategory = (req, res) => {
  const categoryId = parseInt(req.params.id);
  const category = categories.find((c) => c.id === categoryId);

  if (!category) {
    return res.status(404).json({
      success: false,
      message: "Category not found",
    });
  }

  const { title, slug, status } = req.body;

  if (title) category.title = title;
  if (slug) category.slug = slug;
  if (status) category.status = status;

  res.status(200).json({
    success: true,
    message: "Category updated successfully",
    data: category,
  });
};

// ----------------------
// DELETE CATEGORY
// ----------------------
exports.deleteCategory = (req, res) => {
  const categoryId = parseInt(req.params.id);
  const index = categories.findIndex((c) => c.id === categoryId);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: "Category not found",
    });
  }

  const deletedCategory = categories.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Category deleted successfully",
    data: deletedCategory[0],
  });
};

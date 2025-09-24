"use strict";

// Mock database - replace with actual DB
let postCategories = [
  { id: 1, title: "News", slug: "news", status: "active" },
  { id: 2, title: "Tutorials", slug: "tutorials", status: "active" },
];

// ----------------------
// GET ALL POST CATEGORIES
// ----------------------
exports.getAllCategories = (req, res) => {
  res.status(200).json({
    success: true,
    data: postCategories,
  });
};

// ----------------------
// GET CATEGORY BY ID
// ----------------------
exports.getCategoryById = (req, res) => {
  const catId = parseInt(req.params.id);
  const category = postCategories.find((c) => c.id === catId);

  if (!category) {
    return res.status(404).json({ success: false, message: "Category not found" });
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

  if (!title || !slug) {
    return res.status(400).json({
      success: false,
      message: "Title and slug are required",
    });
  }

  const newCategory = {
    id: postCategories.length + 1,
    title,
    slug,
    status: status || "active",
  };

  postCategories.push(newCategory);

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
  const catId = parseInt(req.params.id);
  const category = postCategories.find((c) => c.id === catId);

  if (!category) {
    return res.status(404).json({ success: false, message: "Category not found" });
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
  const catId = parseInt(req.params.id);
  const index = postCategories.findIndex((c) => c.id === catId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Category not found" });
  }

  postCategories.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Category deleted successfully",
  });
};
  
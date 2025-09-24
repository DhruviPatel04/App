"use strict";

// Mock database - replace with actual DB
let postTags = [
  { id: 1, title: "JavaScript", slug: "javascript", status: "active" },
  { id: 2, title: "PHP", slug: "php", status: "active" },
];

// ----------------------
// GET ALL POST TAGS
// ----------------------
exports.getAllTags = (req, res) => {
  res.status(200).json({
    success: true,
    data: postTags,
  });
};

// ----------------------
// GET TAG BY ID
// ----------------------
exports.getTagById = (req, res) => {
  const tagId = parseInt(req.params.id);
  const tag = postTags.find((t) => t.id === tagId);

  if (!tag) {
    return res.status(404).json({ success: false, message: "Tag not found" });
  }

  res.status(200).json({
    success: true,
    data: tag,
  });
};

// ----------------------
// CREATE NEW TAG
// ----------------------
exports.createTag = (req, res) => {
  const { title, slug, status } = req.body;

  if (!title || !slug) {
    return res.status(400).json({
      success: false,
      message: "Title and slug are required",
    });
  }

  const newTag = {
    id: postTags.length + 1,
    title,
    slug,
    status: status || "active",
  };

  postTags.push(newTag);

  res.status(201).json({
    success: true,
    message: "Tag created successfully",
    data: newTag,
  });
};

// ----------------------
// UPDATE TAG
// ----------------------
exports.updateTag = (req, res) => {
  const tagId = parseInt(req.params.id);
  const tag = postTags.find((t) => t.id === tagId);

  if (!tag) {
    return res.status(404).json({ success: false, message: "Tag not found" });
  }

  const { title, slug, status } = req.body;

  if (title) tag.title = title;
  if (slug) tag.slug = slug;
  if (status) tag.status = status;

  res.status(200).json({
    success: true,
    message: "Tag updated successfully",
    data: tag,
  });
};

// ----------------------
// DELETE TAG
// ----------------------
exports.deleteTag = (req, res) => {
  const tagId = parseInt(req.params.id);
  const index = postTags.findIndex((t) => t.id === tagId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Tag not found" });
  }

  postTags.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Tag deleted successfully",
  });
};

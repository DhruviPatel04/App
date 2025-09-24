"use strict";

// Mock database - replace with actual DB
let posts = [
  {
    id: 1,
    title: "First Post",
    slug: "first-post",
    summary: "This is the summary of the first post",
    description: "Detailed description of the first post",
    quote: "An inspiring quote",
    photo: null,
    tags: "news,update",
    postCatId: 1,
    postTagId: 1,
    addedBy: 1,
    status: "active",
  },
];

// ----------------------
// GET ALL POSTS
// ----------------------
exports.getAllPosts = (req, res) => {
  res.status(200).json({
    success: true,
    data: posts,
  });
};

// ----------------------
// GET POST BY ID
// ----------------------
exports.getPostById = (req, res) => {
  const postId = parseInt(req.params.id);
  const post = posts.find((p) => p.id === postId);

  if (!post) {
    return res.status(404).json({ success: false, message: "Post not found" });
  }

  res.status(200).json({
    success: true,
    data: post,
  });
};

// ----------------------
// CREATE NEW POST
// ----------------------
exports.createPost = (req, res) => {
  const {
    title,
    slug,
    summary,
    description,
    quote,
    photo,
    tags,
    postCatId,
    postTagId,
    addedBy,
  } = req.body;

  if (!title || !slug || !summary) {
    return res.status(400).json({
      success: false,
      message: "title, slug, and summary are required",
    });
  }

  const newPost = {
    id: posts.length + 1,
    title,
    slug,
    summary,
    description: description || "",
    quote: quote || "",
    photo: photo || null,
    tags: tags || "",
    postCatId: postCatId || null,
    postTagId: postTagId || null,
    addedBy: addedBy || null,
    status: "active",
  };

  posts.push(newPost);

  res.status(201).json({
    success: true,
    message: "Post created successfully",
    data: newPost,
  });
};

// ----------------------
// UPDATE POST
// ----------------------
exports.updatePost = (req, res) => {
  const postId = parseInt(req.params.id);
  const post = posts.find((p) => p.id === postId);

  if (!post) {
    return res.status(404).json({ success: false, message: "Post not found" });
  }

  const {
    title,
    slug,
    summary,
    description,
    quote,
    photo,
    tags,
    postCatId,
    postTagId,
    addedBy,
    status,
  } = req.body;

  if (title) post.title = title;
  if (slug) post.slug = slug;
  if (summary) post.summary = summary;
  if (description) post.description = description;
  if (quote) post.quote = quote;
  if (photo) post.photo = photo;
  if (tags) post.tags = tags;
  if (postCatId) post.postCatId = postCatId;
  if (postTagId) post.postTagId = postTagId;
  if (addedBy) post.addedBy = addedBy;
  if (status) post.status = status;

  res.status(200).json({
    success: true,
    message: "Post updated successfully",
    data: post,
  });
};

// ----------------------
// DELETE POST
// ----------------------
exports.deletePost = (req, res) => {
  const postId = parseInt(req.params.id);
  const index = posts.findIndex((p) => p.id === postId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Post not found" });
  }

  posts.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Post deleted successfully",
  });
};

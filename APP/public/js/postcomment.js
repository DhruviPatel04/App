"use strict";

// Mock database - replace with actual DB
let postComments = [
  {
    id: 1,
    postId: 1,
    userId: 1,
    comment: "Great post!",
    repliedComment: null,
    parentId: null,
    status: "active",
  },
  {
    id: 2,
    postId: 1,
    userId: 2,
    comment: "Thanks for sharing!",
    repliedComment: "You're welcome!",
    parentId: 1,
    status: "active",
  },
];

// ----------------------
// GET ALL COMMENTS
// ----------------------
exports.getAllComments = (req, res) => {
  res.status(200).json({
    success: true,
    data: postComments,
  });
};

// ----------------------
// GET COMMENT BY ID
// ----------------------
exports.getCommentById = (req, res) => {
  const commentId = parseInt(req.params.id);
  const comment = postComments.find((c) => c.id === commentId);

  if (!comment) {
    return res.status(404).json({ success: false, message: "Comment not found" });
  }

  res.status(200).json({
    success: true,
    data: comment,
  });
};

// ----------------------
// CREATE NEW COMMENT
// ----------------------
exports.createComment = (req, res) => {
  const { postId, userId, comment, parentId, repliedComment, status } = req.body;

  if (!postId || !userId || !comment) {
    return res.status(400).json({
      success: false,
      message: "postId, userId, and comment are required",
    });
  }

  const newComment = {
    id: postComments.length + 1,
    postId,
    userId,
    comment,
    parentId: parentId || null,
    repliedComment: repliedComment || null,
    status: status || "active",
  };

  postComments.push(newComment);

  res.status(201).json({
    success: true,
    message: "Comment created successfully",
    data: newComment,
  });
};

// ----------------------
// UPDATE COMMENT
// ----------------------
exports.updateComment = (req, res) => {
  const commentId = parseInt(req.params.id);
  const comment = postComments.find((c) => c.id === commentId);

  if (!comment) {
    return res.status(404).json({ success: false, message: "Comment not found" });
  }

  const { comment: newComment, repliedComment, status } = req.body;

  if (newComment) comment.comment = newComment;
  if (repliedComment !== undefined) comment.repliedComment = repliedComment;
  if (status) comment.status = status;

  res.status(200).json({
    success: true,
    message: "Comment updated successfully",
    data: comment,
  });
};

// ----------------------
// DELETE COMMENT
// ----------------------
exports.deleteComment = (req, res) => {
  const commentId = parseInt(req.params.id);
  const index = postComments.findIndex((c) => c.id === commentId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Comment not found" });
  }

  postComments.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Comment deleted successfully",
  });
};

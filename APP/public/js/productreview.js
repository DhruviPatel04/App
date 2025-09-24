"use strict";

// Mock database - replace with actual DB
let productReviews = [
  {
    id: 1,
    userId: 1,
    productId: 1,
    rate: 5,
    review: "Excellent product!",
    status: "active",
  },
];

// ----------------------
// GET ALL PRODUCT REVIEWS
// ----------------------
exports.getAllReviews = (req, res) => {
  res.status(200).json({
    success: true,
    data: productReviews,
  });
};

// ----------------------
// GET REVIEW BY ID
// ----------------------
exports.getReviewById = (req, res) => {
  const reviewId = parseInt(req.params.id);
  const review = productReviews.find((r) => r.id === reviewId);

  if (!review) {
    return res.status(404).json({ success: false, message: "Review not found" });
  }

  res.status(200).json({
    success: true,
    data: review,
  });
};

// ----------------------
// ADD NEW REVIEW
// ----------------------
exports.addReview = (req, res) => {
  const { userId, productId, rate, review } = req.body;

  if (!userId || !productId || rate === undefined) {
    return res.status(400).json({
      success: false,
      message: "userId, productId, and rate are required",
    });
  }

  const newReview = {
    id: productReviews.length + 1,
    userId,
    productId,
    rate,
    review: review || "",
    status: "active",
  };

  productReviews.push(newReview);

  res.status(201).json({
    success: true,
    message: "Review added successfully",
    data: newReview,
  });
};

// ----------------------
// UPDATE REVIEW
// ----------------------
exports.updateReview = (req, res) => {
  const reviewId = parseInt(req.params.id);
  const review = productReviews.find((r) => r.id === reviewId);

  if (!review) {
    return res.status(404).json({ success: false, message: "Review not found" });
  }

  const { rate, review: reviewText, status } = req.body;

  if (rate !== undefined) review.rate = rate;
  if (reviewText !== undefined) review.review = reviewText;
  if (status) review.status = status;

  res.status(200).json({
    success: true,
    message: "Review updated successfully",
    data: review,
  });
};

// ----------------------
// DELETE REVIEW
// ----------------------
exports.deleteReview = (req, res) => {
  const reviewId = parseInt(req.params.id);
  const index = productReviews.findIndex((r) => r.id === reviewId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Review not found" });
  }

  productReviews.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Review deleted successfully",
  });
};

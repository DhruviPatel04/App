"use strict";

// Mock database - replace with actual DB
let wishlists = [
  {
    id: 1,
    userId: 1,
    productId: 1,
    cartId: null,
    quantity: 1,
    price: 50,
    amount: 50,
  },
];

// ----------------------
// GET ALL WISHLIST ITEMS
// ----------------------
exports.getAllWishlists = (req, res) => {
  res.status(200).json({
    success: true,
    data: wishlists,
  });
};

// ----------------------
// GET WISHLIST ITEM BY ID
// ----------------------
exports.getWishlistById = (req, res) => {
  const wishlistId = parseInt(req.params.id);
  const item = wishlists.find((w) => w.id === wishlistId);

  if (!item) {
    return res.status(404).json({ success: false, message: "Wishlist item not found" });
  }

  res.status(200).json({
    success: true,
    data: item,
  });
};

// ----------------------
// ADD NEW ITEM TO WISHLIST
// ----------------------
exports.addToWishlist = (req, res) => {
  const { userId, productId, cartId, quantity, price } = req.body;

  if (!userId || !productId || !quantity || !price) {
    return res.status(400).json({
      success: false,
      message: "userId, productId, quantity, and price are required",
    });
  }

  const newItem = {
    id: wishlists.length + 1,
    userId,
    productId,
    cartId: cartId || null,
    quantity,
    price,
    amount: quantity * price,
  };

  wishlists.push(newItem);

  res.status(201).json({
    success: true,
    message: "Item added to wishlist",
    data: newItem,
  });
};

// ----------------------
// UPDATE WISHLIST ITEM
// ----------------------
exports.updateWishlistItem = (req, res) => {
  const wishlistId = parseInt(req.params.id);
  const item = wishlists.find((w) => w.id === wishlistId);

  if (!item) {
    return res.status(404).json({ success: false, message: "Wishlist item not found" });
  }

  const { quantity, price, cartId } = req.body;

  if (quantity) item.quantity = quantity;
  if (price) item.price = price;
  if (cartId !== undefined) item.cartId = cartId;
  item.amount = item.quantity * item.price; // recalc amount

  res.status(200).json({
    success: true,
    message: "Wishlist item updated successfully",
    data: item,
  });
};

// ----------------------
// DELETE WISHLIST ITEM
// ----------------------
exports.deleteWishlistItem = (req, res) => {
  const wishlistId = parseInt(req.params.id);
  const index = wishlists.findIndex((w) => w.id === wishlistId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Wishlist item not found" });
  }

  wishlists.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Wishlist item removed",
  });
};

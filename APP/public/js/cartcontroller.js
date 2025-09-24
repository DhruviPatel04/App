"use strict";

// Mock database - replace with real DB later
let carts = [
  {
    id: 1,
    userId: 1,
    productId: 1,
    quantity: 2,
    price: 50,
    amount: 100,
    status: "new",
    orderId: null, // optional if part of an order
  },
];

// ----------------------
// GET ALL CART ITEMS
// ----------------------
exports.getAllCarts = (req, res) => {
  res.status(200).json({
    success: true,
    data: carts,
  });
};

// ----------------------
// GET CART BY ID
// ----------------------
exports.getCartById = (req, res) => {
  const cartId = parseInt(req.params.id);
  const cart = carts.find((c) => c.id === cartId);

  if (!cart) {
    return res.status(404).json({ success: false, message: "Cart item not found" });
  }

  res.status(200).json({
    success: true,
    data: cart,
  });
};

// ----------------------
// CREATE NEW CART ITEM
// ----------------------
exports.addToCart = (req, res) => {
  const { userId, productId, quantity, price, orderId } = req.body;

  if (!userId || !productId || !quantity || !price) {
    return res.status(400).json({
      success: false,
      message: "userId, productId, quantity, and price are required",
    });
  }

  const newCartItem = {
    id: carts.length + 1,
    userId,
    productId,
    quantity,
    price,
    amount: quantity * price,
    status: "new",
    orderId: orderId || null,
  };

  carts.push(newCartItem);

  res.status(201).json({
    success: true,
    message: "Cart item added successfully",
    data: newCartItem,
  });
};

// ----------------------
// UPDATE CART ITEM
// ----------------------
exports.updateCartItem = (req, res) => {
  const cartId = parseInt(req.params.id);
  const cart = carts.find((c) => c.id === cartId);

  if (!cart) {
    return res.status(404).json({ success: false, message: "Cart item not found" });
  }

  const { quantity, price, status, orderId } = req.body;

  if (quantity) cart.quantity = quantity;
  if (price) cart.price = price;
  cart.amount = cart.quantity * cart.price; // recalc amount
  if (status) cart.status = status;
  if (orderId !== undefined) cart.orderId = orderId;

  res.status(200).json({
    success: true,
    message: "Cart item updated successfully",
    data: cart,
  });
};

// ----------------------
// DELETE CART ITEM
// ----------------------
exports.deleteCartItem = (req, res) => {
  const cartId = parseInt(req.params.id);
  const index = carts.findIndex((c) => c.id === cartId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Cart item not found" });
  }

  carts.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Cart item deleted successfully",
  });
};

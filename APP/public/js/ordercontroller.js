"use strict";

// Mock database - replace with real DB later
let orders = [
  {
    id: 1,
    orderNumber: "ORD1001",
    userId: 1,
    items: [{ productId: 1, quantity: 2, price: 50 }],
    shippingId: 1,
    totalAmount: 100,
    paymentMethod: "cod",
    paymentStatus: "unpaid",
    status: "new",
  },
];

// ----------------------
// GET ALL ORDERS
// ----------------------
exports.getAllOrders = (req, res) => {
  res.status(200).json({
    success: true,
    data: orders,
  });
};

// ----------------------
// GET SINGLE ORDER BY ID
// ----------------------
exports.getOrderById = (req, res) => {
  const orderId = parseInt(req.params.id);
  const order = orders.find((o) => o.id === orderId);

  if (!order) {
    return res.status(404).json({ success: false, message: "Order not found" });
  }

  res.status(200).json({
    success: true,
    data: order,
  });
};

// ----------------------
// CREATE NEW ORDER
// ----------------------
exports.createOrder = (req, res) => {
  const {
    orderNumber,
    userId,
    items,
    shippingId,
    totalAmount,
    paymentMethod,
    paymentStatus,
    status,
  } = req.body;

  const newOrder = {
    id: orders.length + 1,
    orderNumber,
    userId,
    items,
    shippingId,
    totalAmount,
    paymentMethod: paymentMethod || "cod",
    paymentStatus: paymentStatus || "unpaid",
    status: status || "new",
  };

  orders.push(newOrder);

  res.status(201).json({
    success: true,
    message: "Order created successfully",
    data: newOrder,
  });
};

// ----------------------
// UPDATE ORDER
// ----------------------
exports.updateOrder = (req, res) => {
  const orderId = parseInt(req.params.id);
  const order = orders.find((o) => o.id === orderId);

  if (!order) {
    return res.status(404).json({ success: false, message: "Order not found" });
  }

  const {
    items,
    shippingId,
    totalAmount,
    paymentMethod,
    paymentStatus,
    status,
  } = req.body;

  if (items) order.items = items;
  if (shippingId) order.shippingId = shippingId;
  if (totalAmount) order.totalAmount = totalAmount;
  if (paymentMethod) order.paymentMethod = paymentMethod;
  if (paymentStatus) order.paymentStatus = paymentStatus;
  if (status) order.status = status;

  res.status(200).json({
    success: true,
    message: "Order updated successfully",
    data: order,
  });
};

// ----------------------
// DELETE ORDER
// ----------------------
exports.deleteOrder = (req, res) => {
  const orderId = parseInt(req.params.id);
  const index = orders.findIndex((o) => o.id === orderId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Order not found" });
  }

  orders.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Order deleted successfully",
  });
};

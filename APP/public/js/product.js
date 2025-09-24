"use strict";

// Example placeholder: replace with your database model
let products = [
  { id: 1, name: "Product A", price: 100, stock: 10 },
  { id: 2, name: "Product B", price: 200, stock: 5 },
];

// ----------------------
// GET ALL PRODUCTS
// ----------------------
exports.getAllProducts = (req, res) => {
  res.status(200).json({
    success: true,
    data: products,
  });
};

// ----------------------
// GET SINGLE PRODUCT BY ID
// ----------------------
exports.getProductById = (req, res) => {
  const productId = parseInt(req.params.id);
  const product = products.find((p) => p.id === productId);

  if (!product) {
    return res.status(404).json({ success: false, message: "Product not found" });
  }

  res.status(200).json({
    success: true,
    data: product,
  });
};

// ----------------------
// CREATE NEW PRODUCT
// ----------------------
exports.createProduct = (req, res) => {
  const { name, price, stock } = req.body;
  const newProduct = {
    id: products.length + 1,
    name,
    price,
    stock,
  };

  products.push(newProduct);

  res.status(201).json({
    success: true,
    message: "Product created successfully",
    data: newProduct,
  });
};

// ----------------------
// UPDATE EXISTING PRODUCT
// ----------------------
exports.updateProduct = (req, res) => {
  const productId = parseInt(req.params.id);
  const product = products.find((p) => p.id === productId);

  if (!product) {
    return res.status(404).json({ success: false, message: "Product not found" });
  }

  const { name, price, stock } = req.body;
  if (name) product.name = name;
  if (price) product.price = price;
  if (stock) product.stock = stock;

  res.status(200).json({
    success: true,
    message: "Product updated successfully",
    data: product,
  });
};

// ----------------------
// DELETE PRODUCT
// ----------------------
exports.deleteProduct = (req, res) => {
  const productId = parseInt(req.params.id);
  const index = products.findIndex((p) => p.id === productId);

  if (index === -1) {
    return res.status(404).json({ success: false, message: "Product not found" });
  }

  products.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Product deleted successfully",
  });
};

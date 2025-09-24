"use strict";

// Mock database - replace with actual DB calls
let banners = [
  {
    id: 1,
    title: "Summer Sale",
    slug: "summer-sale",
    photo: "summer.jpg",
    description: "Hot summer discounts",
    status: "active",
  },
  {
    id: 2,
    title: "Winter Collection",
    slug: "winter-collection",
    photo: "winter.jpg",
    description: "New winter arrivals",
    status: "inactive",
  },
];

// ----------------------
// GET ALL BANNERS
// ----------------------
exports.getAllBanners = (req, res) => {
  res.status(200).json({
    success: true,
    data: banners,
  });
};

// ----------------------
// GET SINGLE BANNER
// ----------------------
exports.getBannerById = (req, res) => {
  const bannerId = parseInt(req.params.id);
  const banner = banners.find((b) => b.id === bannerId);

  if (!banner) {
    return res.status(404).json({
      success: false,
      message: "Banner not found",
    });
  }

  res.status(200).json({
    success: true,
    data: banner,
  });
};

// ----------------------
// CREATE NEW BANNER
// ----------------------
exports.createBanner = (req, res) => {
  const { title, slug, photo, description, status } = req.body;
  const newBanner = {
    id: banners.length + 1,
    title,
    slug,
    photo: photo || null,
    description: description || null,
    status: status || "inactive",
  };
  banners.push(newBanner);

  res.status(201).json({
    success: true,
    message: "Banner created successfully",
    data: newBanner,
  });
};

// ----------------------
// UPDATE BANNER
// ----------------------
exports.updateBanner = (req, res) => {
  const bannerId = parseInt(req.params.id);
  const banner = banners.find((b) => b.id === bannerId);

  if (!banner) {
    return res.status(404).json({
      success: false,
      message: "Banner not found",
    });
  }

  const { title, slug, photo, description, status } = req.body;

  if (title) banner.title = title;
  if (slug) banner.slug = slug;
  if (photo) banner.photo = photo;
  if (description) banner.description = description;
  if (status) banner.status = status;

  res.status(200).json({
    success: true,
    message: "Banner updated successfully",
    data: banner,
  });
};

// ----------------------
// DELETE BANNER
// ----------------------
exports.deleteBanner = (req, res) => {
  const bannerId = parseInt(req.params.id);
  const index = banners.findIndex((b) => b.id === bannerId);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: "Banner not found",
    });
  }

  const deletedBanner = banners.splice(index, 1);

  res.status(200).json({
    success: true,
    message: "Banner deleted successfully",
    data: deletedBanner[0],
  });
};

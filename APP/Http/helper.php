<?php

use App\Models\Message;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Shipping;
use App\Models\Cart;

class AppHelper
{
    public static function unreadMessages()
    {
        return Message::whereNull('read_at')->orderBy('created_at', 'desc')->get();
    }

    public static function fetchCategories($type = 'all')
    {
        if ($type === 'all') {
            return Category::orderBy('id', 'DESC')->get();
        }
        return Category::has('products')->orderBy('id', 'DESC')->get();
    }

    public static function fetchPostTags($type = 'all')
    {
        if ($type === 'all') {
            return PostTag::orderBy('id', 'DESC')->get();
        }
        return PostTag::has('posts')->orderBy('id', 'DESC')->get();
    }

    public static function fetchPostCategories($type = 'all')
    {
        if ($type === 'all') {
            return PostCategory::orderBy('id', 'DESC')->get();
        }
        return PostCategory::has('posts')->orderBy('id', 'DESC')->get();
    }

    public static function generateHeaderCategories()
    {
        $categories = Category::getAllParentWithChild();
        if (!$categories) return;

        echo '<li class="menu-item position-relative">';
        echo '<a href="javascript:void(0)" class="item-link">CATEGORY<i class="icon icon-caret-down"></i></a>';
        echo '<div class="sub-menu"><ul class="sub-menu_list">';
        foreach ($categories as $category) {
            echo '<li><a href="' . route('product-cat', $category->slug) . '" class="sub-menu_link">' . $category->title . '</a></li>';
        }
        echo '</ul></div></li>';
    }

    public static function cartQuantity($userId = null)
    {
        if (!auth()->check()) return 0;
        $userId = $userId ?? auth()->id();

        return Cart::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('order_id')->orWhere('order_id', '');
            })
            ->sum('quantity');
    }

    public static function fetchCartProducts($userId = null)
    {
        if (!auth()->check()) return collect();
        $userId = $userId ?? auth()->id();

        return Cart::with('product')->where('user_id', $userId)->whereNull('order_id')->get();
    }

    public static function cartTotalPrice($userId = null)
    {
        if (!auth()->check()) return 0;
        $userId = $userId ?? auth()->id();

        return Cart::where('user_id', $userId)->whereNull('order_id')->sum('amount');
    }

    public static function wishlistQuantity($userId = null)
    {
        if (!auth()->check()) return 0;
        $userId = $userId ?? auth()->id();

        return Wishlist::where('user_id', $userId)->whereNull('cart_id')->sum('quantity');
    }

    public static function wishlistTotalPrice($userId = null)
    {
        if (!auth()->check()) return 0;
        $userId = $userId ?? auth()->id();

        return Wishlist::where('user_id', $userId)->whereNull('cart_id')->sum('price');
    }

    public static function fetchWishlistProducts($userId = null)
    {
        if (!auth()->check()) return collect();
        $userId = $userId ?? auth()->id();

        return Wishlist::with('product')->where('user_id', $userId)->whereNull('cart_id')->get();
    }

    public static function orderGrandTotal($orderId, $userId = null)
    {
        $order = Order::find($orderId);
        if (!$order) return 0;

        $shippingFee = (float) $order->shipping->price;
        $orderTotal = self::orderTotalPrice($orderId, $userId);

        return number_format($orderTotal + $shippingFee, 2, '.', '');
    }

    public static function monthlyEarnings()
    {
        $orders = Order::where('status', 'delivered')->get();
        $total = 0;

        foreach ($orders as $order) {
            $total += $order->cart_info->sum('price');
        }

        return number_format($total, 2, '.', '');
    }

    public static function allShippings()
    {
        return Shipping::orderBy('id', 'DESC')->get();
    }
}

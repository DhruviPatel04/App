<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductReview;

class Item extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'products';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',
        'cat_id',
        'child_cat_id',
        'price',
        'brand_id',
        'discount',
        'status',
        'photo',
        'size',
        'stock',
        'is_featured',
        'condition'
    ];

    public function mainCategory()
    {
        return $this->hasOne(Category::class, 'id', 'cat_id');
    }

    public function subCategory()
    {
        return $this->hasOne(Category::class, 'id', 'child_cat_id');
    }

    public function relatedItems()
    {
        return $this->hasMany(Item::class, 'cat_id', 'cat_id')
                    ->where('status', 'active')
                    ->orderBy('id', 'DESC')
                    ->limit(8);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class, 'product_id', 'id')
                    ->with('user_info')
                    ->where('status', 'active')
                    ->orderBy('id', 'DESC');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class)->whereNotNull('order_id');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class)->whereNotNull('cart_id');
    }

    public function brandInfo()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id');
    }

    public static function getAllItems()
    {
        return self::with(['mainCategory', 'subCategory'])
                    ->orderBy('id', 'DESC')
                    ->paginate(10);
    }

    public static function getItemBySlug($slug)
    {
        return self::with(['mainCategory', 'relatedItems', 'reviews'])
                    ->where('slug', $slug)
                    ->first();
    }

    public static function countActiveItems()
    {
        return self::where('status', 'active')->count() ?? 0;
    }
}

<?php

namespace App\Models;


use MongoDB\Laravel\Eloquent\Model;

class ItemReview extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'product_reviews';

    protected $fillable = [
        'user_id',
        'product_id',
        'rate',
        'review',
        'status'
    ];

    public function reviewer()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function item()
    {
        return $this->hasOne(Product::class, 'id', 'product_id');
    }

    public static function getAllReviews()
    {
        return self::with('reviewer')->paginate(10);
    }

    public static function getUserReviews()
    {
        $userId = auth()->id();
        return self::where('user_id', $userId)->with('reviewer')->paginate(10);
    }

    public function brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'product_id', 'id');
    }

    public function wishlistItems()
    {
        return $this->hasMany(Wishlist::class, 'product_id', 'id');
    }
}

class PreviewModel extends Model
{
    protected $fillable = [
        'parent_reference',
        'preview_url',
        'current_status'
    ];
    public static function getActivePreviewsByParent($parentId)
    {
    }
}
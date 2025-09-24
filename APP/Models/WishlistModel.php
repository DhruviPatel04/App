<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class UserWishlist extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'wishlists';

    protected $fillable = [
        'user_id',
        'product_id',
        'cart_id',
        'price',
        'amount',
        'quantity'
    ];

    public function wishlistProduct()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

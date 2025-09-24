<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CartModel extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'carts';

    protected $guarded = [];

    protected $allowedFields = [
        'user_reference',
        'product_reference',
        'order_reference',
        'item_count',
        'total_amount',
        'unit_price',
        'current_status'
    ];

    public function linkedProduct()
    {
        return $this->belongsTo(Product::class, 'product_id', '_id');
    }

    public function relatedOrder()
    {
        return $this->belongsTo(Order::class, 'order_id', '_id');
    }

    public static function fetchUserCart($userId = null)
    {
        $userId = $userId ?? auth()->id();

        return self::with('linkedProduct')
            ->where('user_id', $userId)
            ->whereNull('order_id')
            ->get();
    }
}

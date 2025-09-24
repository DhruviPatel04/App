<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CouponModel extends Model
{
    protected $fillable = [
        'coupon_code',
        'discount_type',
        'discount_value',
        'current_status'
    ];

    public function associatedOrder()
    {
        return $this->belongsTo(Order::class);
    }

    public static function getByCode($code)
    {
        return self::where('coupon_code', $code)->first();
    }

    public function calculateDiscount($totalAmount)
    {
        if ($this->discount_type === "fixed") {
            return $this->discount_value;
        }

        if ($this->discount_type === "percent") {
            return ($this->discount_value / 100) * $totalAmount;
        }

        return 0;
    }
}
        return self::where('parent_reference', $parentId)
            ->where('current_status', 'active')
            ->get();

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class BrandModel extends Model
{
    protected $guarded = [];

    protected $allowedFields = ['title_name', 'slug_name', 'state'];

    public function linkedProducts()
    {
        return $this->hasMany(Product::class, 'brand_id', 'id')
                    ->where('status', 'active');
    }

    public static function fetchProductsBySlug($brandSlug)
    {
        return self::with('linkedProducts')
                   ->where('slug', $brandSlug)
                   ->first();
    }
}

<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\BlogPost;

class BlogCategory extends Model
{
    protected $fillable = ['title', 'slug', 'status'];

    public function posts()
    {
        return $this->hasMany(BlogPost::class, 'category_id', 'id')
                    ->where('status', 'active');
    }

    public static function fetchCategoryWithPosts($slug)
    {
        return self::with('posts')
                   ->where('slug', $slug)
                   ->first();
    }
}
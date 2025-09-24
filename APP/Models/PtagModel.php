<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class BlogTag extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'status'
    ];

    public function taggedPosts()
    {
        return $this->belongsToMany(BlogPost::class, null, 'post_tag_ids', 'post_ids')
                    ->where('status', 'active');
    }
}

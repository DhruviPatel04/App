<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title',
        'tags',
        'summary',
        'slug',
        'content',
        'feature_image',
        'quote',
        'category_id',
        'tag_id',
        'author_id',
        'status'
    ];

    public function categoryDetail()
    {
        return $this->hasOne(PostCategory::class, 'id', 'category_id');
    }

    public function tagDetail()
    {
        return $this->hasOne(PostTag::class, 'id', 'tag_id');
    }

    public function authorDetail()
    {
        return $this->hasOne(\App\User::class, 'id', 'author_id');
    }

    public function topLevelComments()
    {
        return $this->hasMany(PostComment::class)
                    ->whereNull('parent_id')
                    ->where('status', 'active')
                    ->with('userDetail')
                    ->orderBy('id', 'DESC');
    }

    public function allComments()
    {
        return $this->hasMany(PostComment::class)
                    ->where('status', 'active');
    }

    public static function fetchAllPosts()
    {
        return self::with(['categoryDetail', 'authorDetail'])
                   ->orderBy('id', 'DESC')
                   ->paginate(10);
    }

    public static function fetchPostBySlug($slug)
    {
        return self::with(['tagDetail', 'authorDetail'])
                   ->where('slug', $slug)
                   ->where('status', 'active')
                   ->first();
    }

    public static function fetchPostsByTag($tagSlug)
    {
        return self::where('tags', $tagSlug)
                   ->paginate(8);
    }

    public static function activePostsCount()
    {
        return self::where('status', 'active')->count() ?? 0;
    }
}

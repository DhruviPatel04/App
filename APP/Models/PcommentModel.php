<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = [
        'user_id',
        'post_id',
        'comment',
        'replied_comment',
        'parent_id',
        'status'
    ];

    public function author()
    {
        return $this->hasOne(\App\User::class, 'id', 'user_id');
    }

    public function relatedPost()
    {
        return $this->belongsTo(BlogPost::class, 'post_id', 'id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id')
                    ->where('status', 'active');
    }

    public static function fetchAllComments()
    {
        return self::with('author')
                   ->paginate(10);
    }

    public static function fetchUserComments($userId = null)
    {
        $userId = $userId ?? auth()->id();

        return self::where('user_id', $userId)
                   ->with('author')
                   ->paginate(10);
    }
}

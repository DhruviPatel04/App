<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class bannerModel extends Model
{
    protected $fillable = ['title','slug','description','photo','status'];
}

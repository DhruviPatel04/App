<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CategoryModel extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'current_status',
        'parent_flag',
        'parent_reference',
        'creator_id'
    ];

    public function parentCategory()
    {
        return $this->hasOne(CategoryModel::class, '_id', 'parent_reference');
    }

    public function childCategories()
    {
        return $this->hasMany(CategoryModel::class, 'parent_reference', '_id')
            ->where('current_status', 'active');
    }

    public function assignedProducts()
    {
        return $this->hasMany(Product::class, 'cat_id', '_id')
            ->where('status', 'active');
    }

    public function subCategoryProducts()
    {
        return $this->hasMany(Product::class, 'child_cat_id', '_id')
            ->where('status', 'active');
    }

    public static function fetchAllCategories()
    {
        return self::orderBy('name', 'DESC')
            ->with('parentCategory')
            ->paginate(10);
    }

    public static function promoteChildren($childIds)
    {
        return self::whereIn('_id', $childIds)
            ->update(['parent_flag' => 1]);
    }

    public static function fetchChildByParent($parentId)
    {
        return self::where('parent_reference', $parentId)
            ->orderBy('name', 'ASC')
            ->pluck('name', '_id');
    }

    public static function fetchAllParentsWithChildren()
    {
        return self::with('childCategories')
            ->where('parent_flag', 1)
            ->where('current_status', 'active')
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function fetchProductsByCategorySlug($slug)
    {
        return self::with('assignedProducts')
            ->where('slug', $slug)
            ->first();
    }

    public static function fetchProductsBySubCategorySlug($slug)
    {
        return self::with('subCategoryProducts')
            ->where('slug', $slug)
            ->first();
    }

    public static function activeCategoryCount()
    {
        return self::where('current_status', 'active')->count() ?? 0;
    }
}

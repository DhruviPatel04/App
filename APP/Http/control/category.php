<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category as CategoryModel;
use Illuminate\Support\Str;
use Intervention\Image\Image;
use Illuminate\Support\Facades\File;

class CategoryManagerController extends Controller
{
    public function listCategories()
    {
        $categories = CategoryModel::getAllCategory();
        return view('backend.category.index')->with('categories', $categories);
    }

    public function createCategoryForm()
    {
        $parentCategories = CategoryModel::where('is_parent', 1)->orderBy('title', 'ASC')->get();
        return view('backend.category.create')->with('parentCategories', $parentCategories);
    }

    public function storeCategory(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|required',
            'summary' => 'string|nullable',
            'photo' => 'required|nullable',
            'status' => 'required|in:active,inactive',
            'is_parent' => 'sometimes|in:1',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $categoryData = $request->all();
        $slug = Str::slug($request->title);
        $slugCount = CategoryModel::where('slug', $slug)->count();
        if ($slugCount > 0) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        $categoryData['slug'] = $slug;
        $categoryData['is_parent'] = $request->input('is_parent', 0);

        $createStatus = CategoryModel::create($categoryData);
        if ($createStatus) {
            request()->session()->flash('success', 'Category added successfully');
        } else {
            request()->session()->flash('error', 'Error occurred, please try again!');
        }

        return redirect()->route('category.index');
    }

    public function showCategory($categoryId)
    {
    }

    public function editCategoryForm($categoryId)
    {
        $parentCategories = CategoryModel::where('is_parent', 1)->get();
        $categoryItem = CategoryModel::findOrFail($categoryId);
        return view('backend.category.edit')
            ->with('category', $categoryItem)
            ->with('parentCategories', $parentCategories);
    }

    public function updateCategory(Request $request, $categoryId)
    {
        $categoryItem = CategoryModel::findOrFail($categoryId);

        $this->validate($request, [
            'title' => 'required|string|required',
            'summary' => 'string|nullable',
            'photo' => 'required|string|nullable',
            'status' => 'required|in:active,inactive',
            'is_parent' => 'sometimes|in:1',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $updatedData = $request->all();
        $updatedData['is_parent'] = $request->input('is_parent', 0);

        $updateStatus = $categoryItem->fill($updatedData)->save();
        if ($updateStatus) {
            request()->session()->flash('success', 'Category updated successfully');
        } else {
            request()->session()->flash('error', 'Error occurred, please try again!');
        }

        return redirect()->route('category.index');
    }

    public function deleteCategory($categoryId)
    {
        $categoryItem = CategoryModel::findOrFail($categoryId);
        $childCategoryIds = CategoryModel::where('parent_id', $categoryId)->pluck('id');

        $deleteStatus = $categoryItem->delete();

        if ($deleteStatus) {
            if (count($childCategoryIds) > 0) {
                CategoryModel::shiftChild($childCategoryIds);
            }
            request()->session()->flash('success', 'Category deleted');
        } else {
            request()->session()->flash('error', 'Error while deleting category');
        }

        return redirect()->route('category.index');
    }

    public function getChildCategories(Request $request)
    {
        $parentCategory = CategoryModel::findOrFail($request->id);
        $childCategories = CategoryModel::getChildByParentID($request->id);

        if (count($childCategories) <= 0) {
            return response()->json(['status' => false, 'msg' => '', 'data' => null]);
        } else {
            return response()->json(['status' => true, 'msg' => '', 'data' => $childCategories]);
        }
    }
}

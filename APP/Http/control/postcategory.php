<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostCategory;
use Illuminate\Support\Str;

class PostCategoryController extends Controller
{
    public function list()
    {
        $categories = PostCategory::orderBy('id', 'DESC')->paginate(10);
        return view('backend.postcategory.index')->with('categories', $categories);
    }

    public function createForm()
    {
        return view('backend.postcategory.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);

        $inputData = $request->all();
        $slug = Str::slug($request->title);
        $exists = PostCategory::where('slug', $slug)->count();

        if ($exists > 0) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        $inputData['slug'] = $slug;
        $category = PostCategory::create($inputData);

        if ($category) {
            request()->session()->flash('success', 'Post category added successfully');
        } else {
            request()->session()->flash('error', 'Failed to add post category');
        }

        return redirect()->route('post-category.index');
    }

    public function editForm($id)
    {
        $category = PostCategory::findOrFail($id);
        return view('backend.postcategory.edit')->with('category', $category);
    }

    public function update(Request $request, $id)
    {
        $category = PostCategory::findOrFail($id);

        $this->validate($request, [
            'title' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);

        $inputData = $request->all();
        $updated = $category->fill($inputData)->save();

        if ($updated) {
            request()->session()->flash('success', 'Post category updated successfully');
        } else {
            request()->session()->flash('error', 'Failed to update post category');
        }

        return redirect()->route('post-category.index');
    }

    public function delete($id)
    {
        $category = PostCategory::findOrFail($id);
        $deleted = $category->delete();

        if ($deleted) {
            request()->session()->flash('success', 'Post category deleted successfully');
        } else {
            request()->session()->flash('error', 'Failed to delete post category');
        }

        return redirect()->route('post-category.index');
    }
}

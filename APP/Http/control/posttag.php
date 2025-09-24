<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\PostTag;

class PostTagController extends Controller
{
    public function listTags()
    {
        $tags = PostTag::orderBy('id', 'DESC')->paginate(10);
        return view('backend.posttag.index')->with('tags', $tags);
    }

    public function createForm()
    {
        return view('backend.posttag.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);

        $tagData = $request->all();
        $slugBase = Str::slug($request->title);
        $slugExists = PostTag::where('slug', $slugBase)->count();
        $tagData['slug'] = $slugExists > 0 ? $slugBase . '-' . time() . '-' . rand(100, 999) : $slugBase;

        $created = PostTag::create($tagData);

        $created
            ? session()->flash('success', 'Post tag added successfully')
            : session()->flash('error', 'Failed to add post tag');

        return redirect()->route('post-tag.index');
    }

    public function editForm($tagId)
    {
        $tag = PostTag::findOrFail($tagId);
        return view('backend.posttag.edit')->with('tag', $tag);
    }

    public function update(Request $request, $tagId)
    {
        $tag = PostTag::findOrFail($tagId);

        $request->validate([
            'title' => 'required|string',
            'status' => 'required|in:active,inactive'
        ]);

        $updateData = $request->all();
        $updated = $tag->fill($updateData)->save();

        $updated
            ? session()->flash('success', 'Post tag updated successfully')
            : session()->flash('error', 'Failed to update post tag');

        return redirect()->route('post-tag.index');
    }

    public function delete($tagId)
    {
        $tag = PostTag::findOrFail($tagId);
        $deleted = $tag->delete();

        $deleted
            ? session()->flash('success', 'Post tag deleted successfully')
            : session()->flash('error', 'Failed to delete post tag');

        return redirect()->route('post-tag.index');
    }
}

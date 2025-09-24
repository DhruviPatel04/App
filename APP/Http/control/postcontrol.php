<?php

namespace App\Http\Control;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\User;

class PostControl extends Controller
{
    public function listPosts()
    {
        $allPosts = Post::getAllPost();
        return view('backend.post.index')->with('allPosts', $allPosts);
    }

    public function createForm()
    {
        $categories = PostCategory::all();
        $tags = PostTag::all();
        $users = User::all();
        return view('backend.post.create')
            ->with('categories', $categories)
            ->with('tags', $tags)
            ->with('users', $users);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'quote' => 'required|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|string',
            'tags' => 'nullable|array',
            'added_by' => 'required|exists:users,id',
            'post_cat_id' => 'required|exists:post_categories,id',
            'status' => 'required|in:active,inactive'
        ]);

        $postData = $request->all();
        $slugBase = Str::slug($request->title);
        $existingSlugCount = Post::where('slug', $slugBase)->count();
        $postData['slug'] = $existingSlugCount > 0 ? $slugBase . '-' . time() . '-' . rand(100, 999) : $slugBase;
        $postData['tags'] = $request->has('tags') ? implode(',', $request->tags) : '';

        $created = Post::create($postData);

        $created
            ? session()->flash('success', 'Post successfully created')
            : session()->flash('error', 'Failed to create post');

        return redirect()->route('post.index');
    }

    public function editForm($postId)
    {
        $post = Post::findOrFail($postId);
        $categories = PostCategory::all();
        $tags = PostTag::all();
        $users = User::all();

        return view('backend.post.edit')
            ->with('post', $post)
            ->with('categories', $categories)
            ->with('tags', $tags)
            ->with('users', $users);
    }

    public function update(Request $request, $postId)
    {
        $post = Post::findOrFail($postId);

        $request->validate([
            'title' => 'required|string',
            'quote' => 'required|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|string',
            'tags' => 'nullable|array',
            'added_by' => 'required|exists:users,id',
            'post_cat_id' => 'required|exists:post_categories,id',
            'status' => 'required|in:active,inactive'
        ]);

        $updateData = $request->all();
        $updateData['tags'] = $request->has('tags') ? implode(',', $request->tags) : '';

        $updated = $post->fill($updateData)->save();

        $updated
            ? session()->flash('success', 'Post successfully updated')
            : session()->flash('error', 'Failed to update post');

        return redirect()->route('post.index');
    }

    public function delete($postId)
    {
        $post = Post::findOrFail($postId);
        $deleted = $post->delete();

        $deleted
            ? session()->flash('success', 'Post successfully deleted')
            : session()->flash('error', 'Failed to delete post');

        return redirect()->route('post.index');
    }
}

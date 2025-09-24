<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostComment;
use App\User;
use Notification;
use App\Notifications\StatusNotification;

class CommentManager extends Controller
{
    public function list()
    {
        $records = PostComment::getAllComments();
        return view('backend.comment.index')->with('comments', $records);
    }

    public function add(Request $req)
    {
        $post = Post::getPostBySlug($req->slug);
        $payload = $req->all();
        $payload['user_id'] = $req->user()->id;
        $payload['status'] = 'active';

        $created = PostComment::create($payload);

        $admins = User::where('role', 'admin')->get();
        $notify = [
            'title' => 'New Comment Added',
            'actionURL' => route('blog.detail', $post->slug),
            'fas' => 'fas fa-comment'
        ];
        Notification::send($admins, new StatusNotification($notify));

        if ($created) {
            session()->flash('success', 'Your comment has been posted');
        } else {
            session()->flash('error', 'Unable to submit your comment');
        }
        return back();
    }

    public function modify($cid)
    {
        $entry = PostComment::find($cid);
        if (!$entry) {
            session()->flash('error', 'Comment not found');
            return back();
        }
        return view('backend.comment.edit')->with('comment', $entry);
    }

    public function change(Request $req, $cid)
    {
        $entry = PostComment::find($cid);
        if (!$entry) {
            session()->flash('error', 'Comment not found');
            return back();
        }

        $payload = $req->all();
        $updated = $entry->fill($payload)->update();

        if ($updated) {
            session()->flash('success', 'Comment updated successfully');
        } else {
            session()->flash('error', 'Update failed, please retry');
        }
        return redirect()->route('comment.index');
    }

    public function remove($cid)
    {
        $entry = PostComment::find($cid);
        if (!$entry) {
            session()->flash('error', 'Comment not found');
            return back();
        }

        $deleted = $entry->delete();
        if ($deleted) {
            session()->flash('success', 'Comment removed');
        } else {
            session()->flash('error', 'Failed to remove comment');
        }
        return back();
    }

    public function createForm()
    {
        return;
    }

    public function view($cid)
    {
        return;
    }
}

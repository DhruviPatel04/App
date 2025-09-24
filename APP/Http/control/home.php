<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Models\Order;
use App\Models\ProductReview;
use App\Models\PostComment;
use App\Rules\MatchOldPassword;
use Hash;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        return view('user.index');
    }

    public function profileView()
    {
        $currentUser = auth()->user();
        return view('user.users.profile')->with('profile', $currentUser);
    }

    public function profileUpdate(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $input = $request->all();
        $updated = $user->fill($input)->save();

        if ($updated) {
            request()->session()->flash('success', 'Successfully updated your profile');
        } else {
            request()->session()->flash('error', 'Please try again!');
        }

        return redirect()->back();
    }

    public function orderList()
    {
        $userOrders = Order::where('user_id', auth()->user()->id)
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('user.order.index')->with('orders', $userOrders);
    }

    public function orderShow($orderId)
    {
        $order = Order::find($orderId);
        return view('user.order.show')->with('order', $order);
    }

    public function orderDelete($orderId)
    {
        $order = Order::find($orderId);

        if (!$order) {
            request()->session()->flash('error', 'Order not found');
            return redirect()->back();
        }

        if (in_array($order->status, ['process', 'delivered', 'cancel'])) {
            return redirect()->back()->with('error', 'You cannot delete this order now');
        }

        $deleted = $order->delete();
        if ($deleted) {
            request()->session()->flash('success', 'Order successfully deleted');
        } else {
            request()->session()->flash('error', 'Order could not be deleted');
        }

        return redirect()->route('user.order.index');
    }

    public function reviewList()
    {
        $userReviews = ProductReview::getAllUserReview();
        return view('user.review.index')->with('reviews', $userReviews);
    }

    public function reviewEdit($reviewId)
    {
        $review = ProductReview::find($reviewId);
        return view('user.review.edit')->with('review', $review);
    }

    public function reviewUpdate(Request $request, $reviewId)
    {
        $review = ProductReview::find($reviewId);

        if (!$review) {
            request()->session()->flash('error', 'Review not found');
            return redirect()->route('user.productreview.index');
        }

        $input = $request->all();
        $updated = $review->fill($input)->update();

        if ($updated) {
            request()->session()->flash('success', 'Review updated');
        } else {
            request()->session()->flash('error', 'Something went wrong! Please try again');
        }

        return redirect()->route('user.productreview.index');
    }

    public function reviewDelete($reviewId)
    {
        $review = ProductReview::find($reviewId);
        $deleted = $review->delete();

        if ($deleted) {
            request()->session()->flash('success', 'Review deleted');
        } else {
            request()->session()->flash('error', 'Something went wrong! Try again');
        }

        return redirect()->route('user.productreview.index');
    }

    public function commentList()
    {
        $userComments = PostComment::getAllUserComments();
        return view('user.comment.index')->with('comments', $userComments);
    }

    public function commentEdit($commentId)
    {
        $comment = PostComment::find($commentId);

        if (!$comment) {
            request()->session()->flash('error', 'Comment not found');
            return redirect()->back();
        }

        return view('user.comment.edit')->with('comment', $comment);
    }

    public function commentUpdate(Request $request, $commentId)
    {
        $comment = PostComment::find($commentId);

        if (!$comment) {
            request()->session()->flash('error', 'Comment not found');
            return redirect()->back();
        }

        $input = $request->all();
        $updated = $comment->fill($input)->update();

        if ($updated) {
            request()->session()->flash('success', 'Comment updated');
        } else {
            request()->session()->flash('error', 'Something went wrong! Please try again');
        }

        return redirect()->route('user.post-comment.index');
    }

    public function commentDelete($commentId)
    {
        $comment = PostComment::find($commentId);

        if (!$comment) {
            request()->session()->flash('error', 'Post Comment not found');
            return redirect()->back();
        }

        $deleted = $comment->delete();

        if ($deleted) {
            request()->session()->flash('success', 'Post Comment deleted');
        } else {
            request()->session()->flash('error', 'Error occurred, please try again');
        }

        return back();
    }

    public function passwordChangeForm()
    {
        return view('user.layouts.userPasswordChange');
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('user')->with('success', 'Password changed successfully');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductReview;
use App\User;
use Notification;
use App\Notifications\StatusNotification;

class ReviewManager extends Controller
{
    public function showAll()
    {
        $records = ProductReview::getAllReview();
        return view('backend.review.index')->with('reviews', $records);
    }

    public function add(Request $req)
    {
        $this->validate($req, [
            'rate' => 'required|numeric|min:1'
        ]);

        $product = Product::getProductBySlug($req->slug);
        $payload = $req->all();
        $payload['product_id'] = $product->id;
        $payload['user_id'] = $req->user()->id;
        $payload['status'] = 'active';

        $created = ProductReview::create($payload);

        $admins = User::where('role', 'admin')->get();
        $notify = [
            'title' => 'New Product Review Submitted',
            'actionURL' => route('product-detail', $product->slug),
            'fas' => 'fa-star'
        ];
        Notification::send($admins, new StatusNotification($notify));

        if ($created) {
            session()->flash('success', 'Your review has been added successfully.');
        } else {
            session()->flash('error', 'Review submission failed, please try again.');
        }

        return back();
    }

    public function editForm($rid)
    {
        $review = ProductReview::find($rid);
        return view('backend.review.edit')->with('review', $review);
    }

    public function updateReview(Request $req, $rid)
    {
        $review = ProductReview::find($rid);
        if (!$review) {
            session()->flash('error', 'Review not found.');
            return redirect()->route('review.index');
        }

        $payload = $req->all();
        $updated = $review->fill($payload)->update();

        if ($updated) {
            session()->flash('success', 'Review updated successfully.');
        } else {
            session()->flash('error', 'Could not update review, try again.');
        }

        return redirect()->route('review.index');
    }

    public function remove($rid)
    {
        $review = ProductReview::find($rid);
        if (!$review) {
            session()->flash('error', 'Review not found.');
            return redirect()->route('review.index');
        }

        $deleted = $review->delete();
        if ($deleted) {
            session()->flash('success', 'Review deleted successfully.');
        } else {
            session()->flash('error', 'Failed to delete review, retry.');
        }

        return redirect()->route('review.index');
    }

    public function createForm()
    {
        return;
    }

    public function view($rid)
    {
        return;
    }
}

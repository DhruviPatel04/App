<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;

class FavoritesController extends Controller
{
    protected $catalog;

    public function __construct(Product $product)
    {
        $this->catalog = $product;
    }

    public function deleteFavorite(Request $input)
    {
        $favItem = Wishlist::find($input->id);

        if ($favItem) {
            $favItem->delete();
            session()->flash('success', 'Item removed from favorites');
            return back();
        }

        session()->flash('error', 'Unable to remove item');
        return back();
    }

    public function saveFavorite(Request $input)
    {
        if (!$input->slug) {
            session()->flash('error', 'Invalid item');
            return back();
        }

        $productData = Product::where('slug', $input->slug)->first();

        if (!$productData) {
            session()->flash('error', 'Invalid item');
            return back();
        }

        $checkExisting = Wishlist::where('user_id', auth()->id())
            ->whereNull('cart_id')
            ->where('product_id', $productData->id)
            ->first();

        if ($checkExisting) {
            session()->flash('error', 'Item already saved');
            return back();
        }

        $newFav = new Wishlist();
        $newFav->user_id = auth()->id();
        $newFav->product_id = $productData->id;
        $newFav->price = $productData->price - ($productData->price * $productData->discount) / 100;
        $newFav->quantity = 1;
        $newFav->amount = $newFav->price * $newFav->quantity;

        if ($newFav->product->stock <= 0 || $newFav->product->stock < $newFav->quantity) {
            return back()->with('error', 'Not enough stock available');
        }

        $newFav->save();
        session()->flash('success', 'Item added to favorites');
        return back();
    }
}

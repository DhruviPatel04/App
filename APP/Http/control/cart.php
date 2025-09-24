<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Models\Product as ProductModel;
use App\Models\Wishlist as WishlistModel;
use App\Models\Cart as CartModel;
use Illuminate\Support\Str;
use Helper;

class ShoppingCartController extends Controller
{
    protected $productModel = null;

    public function __construct(ProductModel $product)
    {
        $this->productModel = $product;
    }

    public function addProductToCart(Request $request)
    {
        if (empty($request->slug)) {
            request()->session()->flash('error', 'Invalid product');
            return back();
        }

        $productItem = ProductModel::where('slug', $request->slug)->first();
        if (empty($productItem)) {
            request()->session()->flash('error', 'Invalid product');
            return back();
        }

        $existingCart = CartModel::where('user_id', auth()->user()->id)
            ->where('order_id', null)
            ->where('product_id', $productItem->id)
            ->first();

        if ($existingCart) {
            $existingCart->quantity += 1;
            $existingCart->amount += $productItem->price;
            if ($existingCart->product->stock < $existingCart->quantity || $existingCart->product->stock <= 0) {
                return back()->with('error', 'Stock not sufficient!');
            }
            $existingCart->save();
        } else {
            $newCart = new CartModel;
            $newCart->user_id = auth()->user()->id;
            $newCart->product_id = $productItem->id;
            $newCart->price = $productItem->price - ($productItem->price * $productItem->discount) / 100;
            $newCart->quantity = 1;
            $newCart->amount = $newCart->price * $newCart->quantity;
            if ($newCart->product->stock < $newCart->quantity || $newCart->product->stock <= 0) {
                return back()->with('error', 'Stock not sufficient!');
            }
            $newCart->save();

            WishlistModel::where('user_id', auth()->user()->id)
                ->where('cart_id', null)
                ->update(['cart_id' => $newCart->id]);
        }

        request()->session()->flash('success', 'Product has been added to cart');
        return back();
    }

    public function addSingleProductToCart(Request $request)
    {
        $request->validate([
            'slug' => 'required',
            'quant' => 'required',
        ]);

        $productItem = ProductModel::where('slug', $request->slug)->first();
        $quantity = $request->quant[1];

        if (!$productItem || $quantity < 1) {
            request()->session()->flash('error', 'Invalid product');
            return back();
        }

        if ($productItem->stock < $quantity) {
            return back()->with('error', 'Out of stock, you can add other products.');
        }

        $existingCart = CartModel::where('user_id', auth()->user()->id)
            ->where('order_id', null)
            ->where('product_id', $productItem->id)
            ->first();

        if ($existingCart) {
            $existingCart->quantity += $quantity;
            $existingCart->amount += $productItem->price * $quantity;
            if ($existingCart->product->stock < $existingCart->quantity || $existingCart->product->stock <= 0) {
                return back()->with('error', 'Stock not sufficient!');
            }
            $existingCart->save();
        } else {
            $newCart = new CartModel;
            $newCart->user_id = auth()->user()->id;
            $newCart->product_id = $productItem->id;
            $newCart->price = $productItem->price - ($productItem->price * $productItem->discount) / 100;
            $newCart->quantity = $quantity;
            $newCart->amount = $productItem->price * $quantity;
            if ($newCart->product->stock < $newCart->quantity || $newCart->product->stock <= 0) {
                return back()->with('error', 'Stock not sufficient!');
            }
            $newCart->save();
        }

        request()->session()->flash('success', 'Product has been added to cart');
        return back();
    }

    public function removeFromCart(Request $request)
    {
        $cartItem = CartModel::find($request->id);
        if ($cartItem) {
            $cartItem->delete();
            request()->session()->flash('success', 'Cart removed successfully');
            return back();
        }

        request()->session()->flash('error', 'Error, please try again');
        return back();
    }

    public function updateCart(Request $request)
    {
        if ($request->quant) {
            $errors = [];
            $successMessage = '';

            foreach ($request->quant as $key => $quantity) {
                $cartId = $request->qty_id[$key];
                $cartItem = CartModel::find($cartId);

                if ($quantity > 0 && $cartItem) {
                    if ($cartItem->product->stock < $quantity) {
                        request()->session()->flash('error', 'Out of stock');
                        return back();
                    }

                    $cartItem->quantity = ($cartItem->product->stock > $quantity) ? $quantity : $cartItem->product->stock;

                    if ($cartItem->product->stock <= 0) continue;

                    $priceAfterDiscount = $cartItem->product->price - ($cartItem->product->price * $cartItem->product->discount) / 100;
                    $cartItem->amount = $priceAfterDiscount * $quantity;
                    $cartItem->save();

                    $successMessage = 'Cart updated successfully!';
                } else {
                    $errors[] = 'Cart invalid!';
                }
            }

            return back()->with($errors)->with('success', $successMessage);
        } else {
            return back()->with('Cart invalid!');
        }
    }

    public function checkoutPage(Request $request)
    {
        return view('frontend.pages.checkout');
    }
}

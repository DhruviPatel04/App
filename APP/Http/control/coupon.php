<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon as CouponModel;
use App\Models\Cart as CartModel;

class CouponManagerController extends Controller
{
    public function listCoupons()
    {
        $couponsList = CouponModel::orderBy('id', 'DESC')->paginate(10);
        return view('backend.coupon.index')->with('coupons', $couponsList);
    }

    public function createCouponForm()
    {
        return view('backend.coupon.create');
    }

    public function storeCoupon(Request $request)
    {
        $this->validate($request, [
            'code' => 'string|required',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric',
            'status' => 'required|in:active,inactive'
        ]);

        $couponData = $request->all();
        $createStatus = CouponModel::create($couponData);

        if ($createStatus) {
            request()->session()->flash('success', 'Coupon added');
        } else {
            request()->session()->flash('error', 'Please try again!');
        }

        return redirect()->route('coupon.index');
    }

    public function showCoupon($couponId)
    {
    }

    public function editCouponForm($couponId)
    {
        $couponItem = CouponModel::find($couponId);

        if ($couponItem) {
            return view('backend.coupon.edit')->with('coupon', $couponItem);
        } else {
            return view('backend.coupon.index')->with('error', 'Coupon not found');
        }
    }

    public function updateCoupon(Request $request, $couponId)
    {
        $couponItem = CouponModel::find($couponId);

        $this->validate($request, [
            'code' => 'string|required',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric',
            'status' => 'required|in:active,inactive'
        ]);

        $updatedData = $request->all();
        $updateStatus = $couponItem->fill($updatedData)->save();

        if ($updateStatus) {
            request()->session()->flash('success', 'Coupon updated');
        } else {
            request()->session()->flash('error', 'Please try again!');
        }

        return redirect()->route('coupon.index');
    }

    public function deleteCoupon($couponId)
    {
        $couponItem = CouponModel::find($couponId);

        if ($couponItem) {
            $deleteStatus = $couponItem->delete();
            if ($deleteStatus) {
                request()->session()->flash('success', 'Coupon deleted');
            } else {
                request()->session()->flash('error', 'Error, please try again');
            }
            return redirect()->route('coupon.index');
        } else {
            request()->session()->flash('error', 'Coupon not found');
            return redirect()->back();
        }
    }

    public function applyCoupon(Request $request)
    {
        $couponItem = CouponModel::where('code', $request->coupon_code)->first();

        if (!$couponItem) {
            request()->session()->flash('error', 'Invalid coupon code, please try again');
            return back();
        }

        $totalCartPrice = CartModel::where('user_id', auth()->user()->id)
            ->where('order_id', null)
            ->sum('price');

        session()->put('coupon', [
            'id' => $couponItem->id,
            'code' => $couponItem->code,
            'value' => $couponItem->discount($totalCartPrice)
        ]);

        request()->session()->flash('success', 'Coupon successfully applied');
        return redirect()->back();
    }
}

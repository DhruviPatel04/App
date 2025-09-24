<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Shipping;
use App\User;
use PDF; 
use Illuminate\Support\Str;


class OrderController extends Controller
{
    public function listOrders()
    {
        $allOrders = Order::orderBy('id', 'DESC')->paginate(10);
        return view('backend.order.index')->with('orders', $allOrders);
    }

    public function showOrder($orderId)
    {
        $orderItem = Order::find($orderId);
        return view('backend.order.show')->with('order', $orderItem);
    }

    public function editOrder($orderId)
    {
        $orderItem = Order::find($orderId);
        return view('backend.order.edit')->with('order', $orderItem);
    }

    public function updateOrder(Request $request, $orderId)
    {
        $orderItem = Order::find($orderId);
        $request->validate([
            'status' => 'required|in:new,process,delivered,cancel'
        ]);

        $updateData = $request->all();

        if ($request->status === 'delivered') {
            foreach ($orderItem->cart as $cartItem) {
                $product = $cartItem->product;
                $product->stock -= $cartItem->quantity;
                $product->save();
            }
        }

        $saved = $orderItem->fill($updateData)->save();

        if ($saved) {
            request()->session()->flash('success', 'Order updated successfully');
        } else {
            request()->session()->flash('error', 'Error while updating order');
        }

        return redirect()->route('order.index');
    }

    public function deleteOrder($orderId)
    {
        $orderItem = Order::find($orderId);

        if ($orderItem) {
            $deleted = $orderItem->delete();
            if ($deleted) {
                request()->session()->flash('success', 'Order deleted successfully');
            } else {
                request()->session()->flash('error', 'Error occurred while deleting order');
            }
            return redirect()->route('order.index');
        }

        request()->session()->flash('error', 'Order not found');
        return redirect()->back();
    }

    public function createOrderForm()
    {
        // Placeholder for order creation form if needed
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name' => 'string|required',
            'last_name'  => 'string|required',
            'address1'   => 'string|required',
            'address2'   => 'string|nullable',
            'coupon'     => 'nullable|numeric',
            'phone'      => 'numeric|required',
            'post_code'  => 'string|nullable',
            'email'      => 'string|required',
            'payment_method' => 'required|in:cod,cardpay,paypal',
        ]);

        $cartItems = Cart::where('user_id', auth()->user()->id)->where('order_id', null)->get();

        if ($cartItems->isEmpty()) {
            request()->session()->flash('error', 'Cart is empty');
            return back();
        }

        $orderData = $request->all();
        $orderData['order_number'] = 'ORD-' . strtoupper(Str::random(10));
        $orderData['user_id'] = $request->user()->id;
        $orderData['shipping_id'] = $request->shipping;
        $shippingPrice = Shipping::where('id', $orderData['shipping_id'])->pluck('price')->first() ?? 0;

        $orderData['sub_total'] = Helper::totalCartPrice();
        $orderData['quantity'] = Helper::cartCount();
        $orderData['coupon'] = session('coupon')['value'] ?? 0;

        $orderData['total_amount'] = Helper::totalCartPrice() + $shippingPrice - ($orderData['coupon'] ?? 0);
        $orderData['status'] = 'new';

        if ($request->payment_method === 'paypal' || $request->payment_method === 'cardpay') {
            $orderData['payment_method'] = $request->payment_method;
            $orderData['payment_status'] = 'paid';
        } else {
            $orderData['payment_method'] = 'cod';
            $orderData['payment_status'] = 'Unpaid';
        }

        $newOrder = Order::create($orderData);

        foreach ($cartItems as $item) {
            Product::where('id', $item->product_id)->increment('order_count', (int) $item->quantity);
        }

        Cart::where('user_id', auth()->user()->id)->where('order_id', null)->update(['order_id' => $newOrder->id]);

        session()->forget('cart');
        session()->forget('coupon');

        request()->session()->flash('success', 'Your order has been placed successfully');
        return redirect()->route('home');
    }

    public function trackOrderPage()
    {
        return view('frontend.pages.order-track');
    }

    public function trackOrder(Request $request)
    {
        $orderItem = Order::where('user_id', auth()->user()->id)
            ->where('order_number', $request->order_number)
            ->first();

        if (!$orderItem) {
            request()->session()->flash('error', 'Invalid order number. Please try again!');
            return back();
        }

        $statusMessage = match ($orderItem->status) {
            'new' => 'Your order has been placed.',
            'process' => 'Your order is currently processing.',
            'delivered' => 'Your order has been delivered. Thank you for shopping with us.',
            'cancel' => 'Sorry, your order has been canceled.',
            default => 'Unknown order status.'
        };

        request()->session()->flash($orderItem->status === 'cancel' ? 'error' : 'success', $statusMessage);
        return redirect()->route('home');
    }

    public function generatePdf(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $orderItem = Order::with(['cart_info.product', 'shipping', 'coupon'])->find($request->id);

        if (!$orderItem) {
            return abort(404);
        }

        $couponData = $orderItem->coupon;
        $discount = 0;

        if ($couponData) {
            $couponItem = Coupon::where('code', $orderItem->coupon)->where('status', 'active')->first();
            if ($couponItem) {
                $discount = $couponItem->type === 'percentage'
                    ? ($orderItem->total_amount * $couponItem->value) / 100
                    : $couponItem->value;
            }
        }

        $shippingCharge = $orderItem->shipping->price ?? 0;
        $totalAfterDiscount = $orderItem->total_amount - $discount;

        $cartDetails = $orderItem->cart_info->map(function ($cart) {
            return [
                'title' => $cart->product->title ?? 'N/A',
                'quantity' => $cart->quantity,
                'price' => $cart->price
            ];
        })->toArray();

        $fileName = $orderItem->order_number . '-' . $orderItem->first_name . '.pdf';

        $pdf = PDF::loadView('backend.order.pdf', [
            'order' => $orderItem,
            'cartData' => $cartDetails,
            'shippingCharge' => $shippingCharge,
            'discount' => $discount,
            'totalAfterDiscount' => $totalAfterDiscount
        ]);

        return $pdf->stream($fileName);
    }

    public function incomeChart()
    {
        $year = \Carbon\Carbon::now()->year;
        $deliveredOrders = Order::with(['cart_info'])->whereYear('created_at', $year)
            ->where('status', 'delivered')->get();

        $monthlyTotals = [];

        foreach ($deliveredOrders->groupBy(fn($order) => \Carbon\Carbon::parse($order->created_at)->format('m')) as $month => $orders) {
            foreach ($orders as $order) {
                $amount = $order->cart_info->sum('amount');
                $monthInt = intval($month);
                $monthlyTotals[$monthInt] = ($monthlyTotals[$monthInt] ?? 0) + $amount;
            }
        }

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthName = date('F', mktime(0, 0, 0, $i, 1));
            $chartData[$monthName] = number_format((float)($monthlyTotals[$i] ?? 0), 2, '.', '');
        }

        return $chartData;
    }
}

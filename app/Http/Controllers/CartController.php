<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $discount = 0;
        $coupon = $request->session()->get('applied_coupon');

        if ($coupon) {
            if ($coupon['type'] === 'percent') {
                $discount = ($coupon['value'] / 100) * $subtotal;
            } elseif ($coupon['type'] === 'fixed') {
                $discount = $coupon['value'];
            }
        }

        $total = max(0, $subtotal - $discount);

        // Sửa: đặt $now ra ngoài và truyền vào closure
        $now = now();

        $coupons = Coupon::where('active', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->get();

        return view('user.cart.index', compact('cart', 'total', 'coupon', 'coupons'));
    }

    public function add(Request $request, Product $product)
    {
        if (! $product->isInStock()) {
            return back()->with('error', 'Sản phẩm đã hết hàng.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'price'    => (float) $product->price,
                'image'    => $product->image,
                'quantity' => $quantity,
            ];
        }

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(Request $request, Product $product)
    {
        $quantity = max(0, (int) $request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$product->id])) {
            if ($quantity === 0) {
                unset($cart[$product->id]);
            } else {
                $cart[$product->id]['quantity'] = $quantity;
            }

            $request->session()->put('cart', $cart);
        }

        return back()->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            $request->session()->put('cart', $cart);
        }

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function applyCoupon(Request $request)
    {
        $code = $request->input('coupon_code');
        $coupon = Coupon::where('code', $code)->where('active', true)->first();

        if (!$coupon) {
            return back()->with('coupon_error', 'Mã giảm giá không tồn tại hoặc đã bị vô hiệu hóa.');
        }

        $now = Carbon::now();
        if ($coupon->starts_at && $coupon->starts_at > $now) {
            return back()->with('coupon_error', 'Mã giảm giá chưa có hiệu lực.');
        }

        if ($coupon->ends_at && $coupon->ends_at < $now) {
            return back()->with('coupon_error', 'Mã giảm giá đã hết hạn.');
        }

        if ($coupon->max_uses && $coupon->used >= $coupon->max_uses) {
            return back()->with('coupon_error', 'Mã giảm giá đã được sử dụng hết.');
        }

        $cart = $request->session()->get('cart', []);
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        if ($subtotal < $coupon->min_order) {
            return back()->with('coupon_error', 'Đơn hàng chưa đủ điều kiện để áp dụng mã giảm giá.');
        }

        $request->session()->put('applied_coupon', $coupon);

        return back()->with('coupon_success', 'Áp dụng mã giảm giá thành công!');
    }
}
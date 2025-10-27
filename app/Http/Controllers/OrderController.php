<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = auth()->user()->orders()->with('orderItems.product')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }

        $products = Product::whereIn('id', array_keys($cart))->get();

        $subtotal = 0;
        foreach ($products as $product) {
            $subtotal += $product->price * $cart[$product->id]['quantity'];
        }

        $discount = 0;
        $coupon = session('applied_coupon');

        if ($coupon) {
            if ($coupon['type'] === 'percent') {
                $discount = ($coupon['value'] / 100) * $subtotal;
            } elseif ($coupon['type'] === 'fixed') {
                $discount = $coupon['value'];
            }
        }

        $total = max(0, $subtotal - $discount);

        return view('orders.create', compact('products', 'cart', 'subtotal', 'discount', 'total', 'coupon'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:500',
            'shipping_phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_amount' => 0,
                'status' => 'pending',
                'shipping_name' => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_phone' => $request->shipping_phone,
                'notes' => $request->notes,
            ]);

            $total = 0;

            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                if (!$product) continue;

                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('quantity', $item['quantity']);
            }

            $discount = 0;
            $coupon = session('applied_coupon');

            if ($coupon) {
                if ($coupon['type'] === 'percent') {
                    $discount = ($coupon['value'] / 100) * $total;
                } elseif ($coupon['type'] === 'fixed') {
                    $discount = $coupon['value'];
                }
            }

            $finalTotal = max(0, $total - $discount);

            // Nếu đơn hàng miễn phí hoàn toàn → tự động thanh toán
            if ($finalTotal === 0) {
                $order->update([
                    'total_amount' => 0,
                    'payment_status' => 1,
                    'status' => 'paid',
                    'paid_amount' => 0,
                    'payment_method' => 'free',
                    'paid_at' => now(),
                ]);

                session()->forget('cart');
                session()->forget('applied_coupon');

                DB::commit();

                return redirect()->route('orders.show', $order)
                    ->with('success', 'Đơn hàng được xác nhận miễn phí do áp dụng mã giảm giá.');
            }

            $order->update(['total_amount' => $finalTotal]);

            session()->forget('cart');
            session()->forget('applied_coupon');

            DB::commit();

            return redirect()->route('orders.show', $order)->with('success', 'Đặt hàng thành công!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.');
        }
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load('orderItems.product', 'user');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load('orderItems.product');
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'shipping_address' => 'required|string|max:500',
            'shipping_phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        $order->update($request->only(['status', 'shipping_address', 'shipping_phone', 'notes']));

        return redirect()->route('orders.show', $order)->with('success', 'Cập nhật đơn hàng thành công!');
    }

    public function destroy(Order $order)
    {
        $user = auth()->user();

        if ($order->user_id === $user->id && $order->status === 'pending') {
            foreach ($order->orderItems as $item) {
                $item->product->increment('quantity', $item->quantity);
            }
            $order->update(['status' => 'cancelled']);
            return redirect()->route('orders.show', $order)->with('success', 'Đơn hàng đã được hủy.');
        }

        if ($user->isAdmin()) {
            if (in_array($order->status, ['pending', 'processing'])) {
                foreach ($order->orderItems as $item) {
                    $item->product->increment('quantity', $item->quantity);
                }
            }
            $order->delete();
            return redirect()->route('orders.index')->with('success', 'Xóa đơn hàng thành công!');
        }

        abort(403);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\{Review, Order, OrderItem, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Người dùng gửi đánh giá mới
    public function store(Request $r, Product $product)
    {
        $data = $r->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:5000',
        ]);

        $userId = Auth::id();

        // Kiểm tra đã mua sản phẩm chưa
        $hasBought = Order::where('user_id', $userId)
            ->whereIn('status', ['paid', 'completed', 'delivered', 1, '1', 'success'])
            ->whereHas('orderItems', fn($q) =>
                $q->where('product_id', $product->id)
            )
            ->exists();

        abort_unless($hasBought, 403, 'Bạn chưa mua sản phẩm này');

        // Lấy order_id đầu tiên
        $orderId = OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn($q) => $q->where('user_id', $userId))
            ->value('order_id');

        Review::create([
            'user_id'    => $userId,
            'product_id' => $product->id,
            'order_id'   => $orderId,
            'rating'     => $data['rating'],
            'comment'    => $data['comment'] ?? null,
            'status'     => 'approved', // Hoặc 'pending'
        ]);

        return back()->with('ok', 'Đã gửi đánh giá!');
    }

    // Form sửa đánh giá
    public function edit(Review $review)
    {
        abort_unless(Auth::id() === $review->user_id, 403);
        return view('reviews.edit', compact('review'));
    }

    // Cập nhật đánh giá
    public function update(Request $r, Review $review)
    {
        abort_unless(Auth::id() === $review->user_id, 403);

        $data = $r->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:5000',
        ]);

        $review->update($data);
        return redirect()->back()->with('ok', 'Đã cập nhật đánh giá!');
    }

    // Xoá đánh giá
    public function destroy(Review $review)
    {
        abort_unless(Auth::id() === $review->user_id, 403);
        $review->delete();
        return back()->with('ok', 'Đã xoá đánh giá.');
    }

    // Trang quản trị đánh giá (Admin)
    public function index()
    {
        $reviews = Review::with(['user', 'product'])->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        return back()->with('ok', 'Đã duyệt đánh giá');
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        return back()->with('ok', 'Đã từ chối đánh giá');
    }
}

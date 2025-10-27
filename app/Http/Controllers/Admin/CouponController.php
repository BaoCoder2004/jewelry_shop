<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type'        => 'required|in:percent,fixed',
            'value'       => 'required|integer|min:1',
            'min_order'   => 'nullable|integer|min:0',
            'max_uses'    => 'nullable|integer|min:1',
            'starts_at'   => 'nullable|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
            'active'      => 'boolean',
        ]);

        // Gán ngày bắt đầu mặc định nếu không nhập
        if (empty($data['starts_at'])) {
            $data['starts_at'] = now();
        }

        $data['code'] = strtoupper(Str::random(10));

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')
                         ->with('success', 'Thêm mã khuyến mãi thành công.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type'        => 'required|in:percent,fixed',
            'value'       => 'required|integer|min:1',
            'min_order'   => 'nullable|integer|min:0',
            'max_uses'    => 'nullable|integer|min:1',
            'starts_at'   => 'nullable|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
            'active'      => 'boolean',
        ]);

        // Gán ngày bắt đầu mặc định nếu không nhập khi cập nhật
        if (empty($data['starts_at'])) {
            $data['starts_at'] = now();
        }

        $coupon->update($data);

        return redirect()->route('admin.coupons.index')
                         ->with('success', 'Cập nhật mã khuyến mãi thành công.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
                         ->with('success', 'Đã xóa mã khuyến mãi.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;

class AdminOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $query = Order::with(['user', 'orderItems.product']);

        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $orders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return redirect()->route('admin.orders.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.orders.index');
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['user', 'orderItems.product']);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $order->update($request->only([
            'status',
            'shipping_name',
            'shipping_phone',
            'shipping_address',
            'notes',
            'tracking_number',
        ]));

        return redirect()->route('admin.orders.show', $order)->with('success', 'Cập nhật đơn hàng thành công!');
    }

    public function destroy(Order $order)
    {
        if (in_array($order->status, ['pending', 'processing'])) {
            foreach ($order->orderItems as $item) {
                $item->product->increment('quantity', $item->quantity);
            }
        }

        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Xóa đơn hàng thành công!');
    }

    public function confirmPayment(Request $request, Order $order)
    {
        try {
            DB::beginTransaction();

            $payment = Payment::where('order_id', $order->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            if (!$payment) {
                return back()->with('error', 'Không tìm thấy yêu cầu thanh toán để xác nhận.');
            }

            $payment->update([
                'status' => 'completed',
                'response_data' => array_merge($payment->response_data ?? [], [
                    'confirmed_at' => now()->toISOString(),
                    'confirmed_by' => auth()->id(),
                    'admin_name' => auth()->user()->name
                ])
            ]);

            $order->update(['status' => 'processing']);
            DB::commit();

            return back()->with('success', 'Đã xác nhận thanh toán thành công! Đơn hàng đã chuyển sang trạng thái xử lý.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Payment confirmation error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi xác nhận thanh toán: ' . $e->getMessage());
        }
    }

    public function rejectPayment(Request $request, Order $order)
    {
        try {
            DB::beginTransaction();

            $payment = Payment::where('order_id', $order->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            if (!$payment) {
                return back()->with('error', 'Không tìm thấy yêu cầu thanh toán để từ chối.');
            }

            $payment->update([
                'status' => 'failed',
                'response_data' => array_merge($payment->response_data ?? [], [
                    'rejected_at' => now()->toISOString(),
                    'rejected_by' => auth()->id(),
                    'admin_name' => auth()->user()->name,
                    'rejection_reason' => $request->input('rejection_reason', 'Không tìm thấy chuyển khoản')
                ])
            ]);

            DB::commit();
            return back()->with('success', 'Đã từ chối thanh toán. Khách hàng có thể thử lại.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Payment rejection error: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi từ chối thanh toán: ' . $e->getMessage());
        }
    }
}

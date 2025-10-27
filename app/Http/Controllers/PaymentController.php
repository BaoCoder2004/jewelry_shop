<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Coupon;
use App\Services\MoMoService;
use App\Services\CashOnDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $momoService;
    protected $codService;

    public function __construct(
        MoMoService $momoService,
        CashOnDeliveryService $codService
    ) {
        $this->middleware('auth');
        $this->momoService = $momoService;
        $this->codService = $codService;
    }

    public function showPaymentForm(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return redirect()->route('orders.index')->with('error', 'Bạn không có quyền truy cập đơn hàng này.');
        }
        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order)->with('error', 'Đơn hàng này không thể thanh toán.');
        }
        return view('payments.show', compact('order'));
    }

    public function processCodPayment(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Bạn không có quyền truy cập.']);
        }
        if ($order->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Đơn hàng không thể thanh toán.']);
        }

        $request->validate(['address' => 'required|string|max:255']);

        try {
            DB::beginTransaction();

            $codResult = $this->codService->processPayment(
                $order,
                $order->total_amount,
                $request->input('address')
            );

            if (!$codResult['success']) {
                throw new \Exception($codResult['message']);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'cod',
                'amount' => $order->total_amount,
                'transaction_id' => 'COD_' . time(),
                'status' => 'pending',
                'payment_url' => null,
                'qr_code' => null,
                'response_data' => $codResult['data'] ?? []
            ]);

            $order->update([
                'status' => 'confirmed',
                'payment_status' => 'pending_cod',
                'shipping_address' => $request->input('address'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $codResult['message'],
                'payment_id' => $payment->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('COD payment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xử lý thanh toán: ' . $e->getMessage()
            ]);
        }
    }

    public function processMoMoPayment(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Không có quyền.']);
        }
        if ($order->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Đơn hàng không thể thanh toán.']);
        }

        try {
            DB::beginTransaction();

            $result = $this->momoService->createPayment($order, $order->total_amount);
            if (!$result['success']) {
                throw new \Exception($result['message']);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'momo',
                'amount' => $order->total_amount,
                'transaction_id' => $result['transaction_id'],
                'status' => 'processing',
                'payment_url' => $result['payment_url'],
                'qr_code' => $result['qr_code'],
                'response_data' => $result['response_data']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'payment_url' => $result['payment_url'],
                'qr_code' => $result['qr_code'],
                'payment_id' => $payment->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('MoMo error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'MoMo lỗi: ' . $e->getMessage()]);
        }
    }

    public function paymentReturn(Request $request)
    {
        $order = Order::where('order_number', $request->get('orderId'))->first();
        if (!$order) {
            return redirect()->route('orders.index')->with('error', 'Đơn không tồn tại.');
        }

        $code = $request->get('resultCode');
        $transId = $request->get('transId');

        $payment = Payment::where('order_id', $order->id)
            ->where('transaction_id', $transId)
            ->first();
        if (!$payment) {
            return redirect()->route('orders.show', $order)->with('error', 'Thanh toán không hợp lệ.');
        }

        if ($code == 0) {
            $payment->update(['status' => 'completed']);
            $order->update(['status' => 'processing', 'payment_status' => 'paid']);

            // Ghi nhận coupon nếu có
            if (session()->has('applied_coupon')) {
                $coupon = session('applied_coupon');
                if ($coupon && method_exists($coupon, 'increment')) {
                    $coupon->increment('used');
                    $coupon->users()->syncWithoutDetaching([auth()->id()]);
                }
                session()->forget('applied_coupon');
            }

            return redirect()->route('orders.show', $order)->with('success', 'Thanh toán thành công!');
        }

        $payment->update(['status' => 'failed']);
        return redirect()->route('orders.show', $order)->with('error', 'Thanh toán thất bại.');
    }

    public function paymentNotify(Request $request)
    {
        Log::info('MoMo IPN: ' . json_encode($request->all()));

        $order = Order::where('order_number', $request->get('orderId'))->first();
        if (!$order) return response('Order not found', 404);

        if (!$this->momoService->verifyPayment(
            $request->get('requestId'),
            $request->get('orderId'),
            $request->get('amount'),
            $request->get('transId'),
            $request->get('signature')
        )) {
            Log::error('MoMo verify failed');
            return response('Invalid', 400);
        }

        $payment = Payment::where('order_id', $order->id)
            ->where('transaction_id', $request->get('transId'))
            ->first();
        if (!$payment) return response('Payment not found', 404);

        if ($request->get('resultCode') == 0) {
            $payment->update(['status' => 'completed']);
            $order->update(['status' => 'processing', 'payment_status' => 'paid']);
        } else {
            $payment->update(['status' => 'failed']);
        }

        return response('OK', 200);
    }

    public function checkPaymentStatus(Payment $payment)
    {
        if ($payment->order->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Không có quyền.']);
        }
        return response()->json([
            'success' => true,
            'status' => $payment->status,
            'text' => $payment->status
        ]);
    }

    public function success(Order $order)
    {
        if (auth()->id() !== $order->user_id && !(auth()->user()?->isAdmin())) {
            abort(403);
        }
        return view('payments.success', compact('order'));
    }
}

<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\VnpayService;
use App\Models\Order;
use App\Models\Payment;

class VnpayController extends Controller
{
    private const STATUS_PENDING = 0;
    private const STATUS_PAID = 1;

    /**
     * Khởi tạo giao diện thanh toán VNPAY
     */
    public function create(Request $request, Order $order, VnpayService $vnpay)
    {
        $url = $vnpay->buildPaymentUrl([
            'amount' => (int) $order->total_amount, 
            'txn_ref' => $order->order_number ?? $order->id,
            'order_info' => 'Thanh toán đơn hàng #' . ($order->order_number ?? $order->id),
            'locale' => $request->input('language', 'vn'),
        ]);

        Log::info("Redirect to VNPAY: {$url}");
        return redirect()->away($url);
    }


    /**
     * Callback sau khi thanh toán xong (Return URL)
     */
    public function return(Request $request, VnpayService $vnpay)
    {
        $data = $request->query();

        if (!$vnpay->verifySignature($data)) {
            return redirect()->route('orders.index')->with('error', 'Chữ ký không hợp lệ');
        }

        $orderCode = $data['vnp_TxnRef'] ?? null;
        $order = Order::where('order_number', $orderCode)->first() ?: Order::find($orderCode);
        if (!$order) {
            return redirect()->route('orders.index')->with('error', 'Không tìm thấy đơn hàng');
        }

        $amount = isset($data['vnp_Amount']) ? ((int) $data['vnp_Amount']) / 100 : null;
        if ((int) $order->total_amount !== (int) $amount) {
            return redirect()->route('orders.show', $order)->with('error', 'Sai số tiền');
        }

        if ((int) ($order->payment_status ?? self::STATUS_PENDING) === self::STATUS_PAID) {
            return redirect()->route('orders.show', $order)->with('success', 'Thanh toán đã xác nhận.');
        }

        if (($data['vnp_ResponseCode'] ?? null) === '00') {
            DB::transaction(function () use ($order, $data, $amount) {
                $order->update([
                    'payment_method' => 'vnpay',
                    'status' => self::STATUS_PAID,
                    'payment_status' => self::STATUS_PAID,
                    'paid_amount' => $amount,
                    'vnp_transaction_no' => $data['vnp_TransactionNo'] ?? null,
                    'vnp_bank_code' => $data['vnp_BankCode'] ?? null,
                    'paid_at' => now(),
                ]);

                Payment::updateOrCreate(
                    [
                        'order_id' => $order->id,
                        'payment_method' => 'vnpay',
                        'transaction_id' => $data['vnp_TransactionNo'] ?? ($order->order_number ?? $order->id),
                    ],
                    [
                        'amount' => $amount,
                        'status' => 'completed',
                        'payment_url' => null,
                        'qr_code' => null,
                        'response_data' => $data,
                    ]
                );
            });

            return redirect()->route('payment.success', $order);
        }

        return redirect()->route('orders.show', $order)
            ->with('error', 'Thanh toán thất bại: ' . ($data['vnp_ResponseCode'] ?? 'UNKNOWN'));
    }

    /**
     * IPN callback từ VNPAY (notify URL)
     */
    public function ipn(Request $request, VnpayService $vnpay)
    {
        $data = $request->all();

        if (!$vnpay->verifySignature($data)) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
        }

        $orderCode = $data['vnp_TxnRef'] ?? null;
        $order = Order::where('order_number', $orderCode)->first() ?: Order::find($orderCode);
        if (!$order) {
            return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
        }

        $amount = isset($data['vnp_Amount']) ? ((int) $data['vnp_Amount']) / 100 : null;
        if ((int) $order->total_amount !== (int) $amount) {
            return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
        }

        if ((int) ($order->payment_status ?? self::STATUS_PENDING) === self::STATUS_PAID) {
            Payment::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'payment_method' => 'vnpay',
                    'transaction_id' => $order->vnp_transaction_no ?? ($data['vnp_TransactionNo'] ?? $order->id),
                ],
                [
                    'amount' => $amount,
                    'status' => 'completed',
                    'payment_url' => null,
                    'qr_code' => null,
                    'response_data' => $data,
                ]
            );
            return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
        }

        if (($data['vnp_ResponseCode'] ?? null) === '00') {
            DB::transaction(function () use ($order, $data, $amount) {
                $order->update([
                    'payment_method' => 'vnpay',
                    'status' => self::STATUS_PAID,
                    'payment_status' => self::STATUS_PAID,
                    'paid_amount' => $amount,
                    'vnp_transaction_no' => $data['vnp_TransactionNo'] ?? null,
                    'vnp_bank_code' => $data['vnp_BankCode'] ?? null,
                    'paid_at' => now(),
                ]);

                Payment::updateOrCreate(
                    [
                        'order_id' => $order->id,
                        'payment_method' => 'vnpay',
                        'transaction_id' => $data['vnp_TransactionNo'] ?? $order->id,
                    ],
                    [
                        'amount' => $amount,
                        'status' => 'completed',
                        'payment_url' => null,
                        'qr_code' => null,
                        'response_data' => $data,
                    ]
                );
            });

            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
        }

        return response()->json(['RspCode' => '00', 'Message' => 'Confirm Failure']);
    }
}
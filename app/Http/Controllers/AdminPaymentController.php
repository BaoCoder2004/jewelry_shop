<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $payments = Payment::with(['order.user'])
            ->latest()
            ->paginate(20);

        $paymentStats = [
            'total'        => Payment::count(),
            'pending'      => Payment::where('status', 'pending')->count(),
            'completed'    => Payment::where('status', 'completed')->count(),
            'failed'       => Payment::where('status', 'failed')->count(),
            'total_amount' => Payment::where('status', 'completed')->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'paymentStats'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.orderItems.product']);
        return view('admin.payments.show', compact('payment'));
    }

    public function confirmCodPayment(Payment $payment)
    {
        if ($payment->payment_method !== 'cash_on_delivery') {
            return response()->json(['success' => false, 'message' => 'Chỉ xác nhận COD']);
        }

        DB::beginTransaction();
        try {
            $payment->update([
                'status'        => 'completed',
                'response_data' => array_merge($payment->response_data ?? [], [
                    'confirmed_by' => auth()->id(),
                    'confirmed_at' => now()->toISOString(),
                    'admin_notes'  => 'Xác nhận thanh toán COD'
                ]),
            ]);

            $payment->order->update([
                'status'         => 'processing',
                'payment_status' => 'paid',
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Đã xác nhận COD']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('COD confirm error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi: '.$e->getMessage()]);
        }
    }

    public function confirmMoMoPayment(Payment $payment)
    {
        if ($payment->payment_method !== 'momo') {
            return response()->json(['success' => false, 'message' => 'Chỉ xác nhận MoMo']);
        }

        DB::beginTransaction();
        try {
            $payment->update([
                'status'        => 'completed',
                'response_data' => array_merge($payment->response_data ?? [], [
                    'confirmed_by' => auth()->id(),
                    'confirmed_at' => now()->toISOString(),
                    'admin_notes'  => 'Xác nhận MoMo'
                ]),
            ]);

            $payment->order->update([
                'status'         => 'processing',
                'payment_status' => 'paid',
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Đã xác nhận MoMo']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('MoMo confirm error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi: '.$e->getMessage()]);
        }
    }

    public function rejectPayment(Payment $payment, Request $request)
    {
        $reason = $request->input('reason', 'Không có lý do');
        DB::beginTransaction();
        try {
            $payment->update([
                'status'        => 'failed',
                'response_data' => array_merge($payment->response_data ?? [], [
                    'rejected_by'     => auth()->id(),
                    'rejected_at'     => now()->toISOString(),
                    'rejection_reason'=> $reason
                ]),
            ]);

            $payment->order->update([
                'status'         => 'cancelled',
                'payment_status' => 'failed',
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Đã từ chối thanh toán']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Reject error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi: '.$e->getMessage()]);
        }
    }

    public function updateNotes(Payment $payment, Request $request)
    {
        $notes = $request->input('notes', '');
        try {
            $payment->update([
                'response_data' => array_merge($payment->response_data ?? [], [
                    'admin_notes' => $notes,
                    'updated_by'  => auth()->id(),
                    'updated_at'  => now()->toISOString()
                ]),
            ]);
            return response()->json(['success' => true, 'message' => 'Đã cập nhật ghi chú']);
        } catch (\Exception $e) {
            Log::error('Notes update error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi: '.$e->getMessage()]);
        }
    }
}

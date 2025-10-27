<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class CashOnDeliveryService
{
    public function processPayment($order, $amount, $deliveryAddress = null)
    {
        try {
            // Tạo thông tin thanh toán COD
            $paymentData = [
                'method' => 'cash_on_delivery',
                'amount' => $amount,
                'delivery_address' => $deliveryAddress,
                'processing_time' => now()->toISOString(),
                'estimated_delivery' => now()->addDays(3)->toISOString(),
                'notes' => 'Thanh toán khi nhận hàng'
            ];

            return [
                'success' => true,
                'payment_data' => $paymentData,
                'message' => 'Đơn hàng đã được xác nhận. Bạn sẽ thanh toán khi nhận hàng.',
                'delivery_info' => [
                    'estimated_delivery' => now()->addDays(3)->format('d/m/Y'),
                    'payment_method' => 'Tiền mặt khi nhận hàng',
                    'delivery_address' => $deliveryAddress
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Cash on delivery processing error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xử lý thanh toán COD: ' . $e->getMessage()
            ];
        }
    }

    public function confirmDelivery($order)
    {
        try {
            // Xác nhận giao hàng thành công
            $confirmationData = [
                'delivery_confirmed_at' => now()->toISOString(),
                'delivery_status' => 'delivered',
                'payment_collected' => true,
                'collected_amount' => $order->total_amount
            ];

            return [
                'success' => true,
                'confirmation_data' => $confirmationData,
                'message' => 'Giao hàng đã được xác nhận thành công.'
            ];
        } catch (\Exception $e) {
            Log::error('COD delivery confirmation error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xác nhận giao hàng: ' . $e->getMessage()
            ];
        }
    }
}

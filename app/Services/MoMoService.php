<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MoMoService
{
    private $partnerCode;
    private $accessKey;
    private $secretKey;
    private $endpoint;
    private $returnUrl;
    private $notifyUrl;

    public function __construct()
    {
        $this->partnerCode = config('services.momo.partner_code', 'MOMO');
        $this->accessKey = config('services.momo.access_key', 'accessKey');
        $this->secretKey = config('services.momo.secret_key', 'secretKey');
        $this->endpoint = config('services.momo.endpoint', 'https://test-payment.momo.vn/v2/gateway/api/create');
        $this->returnUrl = config('services.momo.return_url', route('payment.return'));
        $this->notifyUrl = config('services.momo.notify_url', route('payment.notify'));
    }

    public function createPayment($order, $amount)
    {
        try {
            $requestId = time() . '';
            $orderId = $order->order_number;
            $orderInfo = "Thanh toan don hang " . $order->order_number;
            $amount = (int) $amount;
            $ipnUrl = $this->notifyUrl;
            $redirectUrl = $this->returnUrl;
            $extraData = "";

            // Tạo chuỗi signature
            $rawSignature = "accessKey=" . $this->accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $this->partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=captureWallet";

            $signature = hash_hmac('sha256', $rawSignature, $this->secretKey);

            $data = [
                'partnerCode' => $this->partnerCode,
                'partnerName' => 'PHAM KIM BAO', // Thay đổi thành tên mong muốn
                'storeId' => 'PHAM KIM BAO',     // Thay đổi thành tên mong muốn
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $order->order_number,
                'orderInfo' => 'Thanh toan don hang ' . $order->order_number,
                'redirectUrl' => $this->returnUrl,
                'ipnUrl' => $this->notifyUrl,
                'lang' => 'vi',
                'extraData' => '',
                'requestType' => 'captureWallet',
                'signature' => $signature
            ];

            $response = Http::post($this->endpoint, $data);

            if ($response->successful()) {
                $result = $response->json();
                
                if ($result['resultCode'] == 0) {
                    return [
                        'success' => true,
                        'payment_url' => $result['payUrl'],
                        'qr_code' => $result['qrCodeUrl'] ?? null,
                        'transaction_id' => $result['transId'] ?? null,
                        'response_data' => $result
                    ];
                } else {
                    Log::error('MoMo payment error: ' . $result['message']);
                    return [
                        'success' => false,
                        'message' => $result['message'] ?? 'Có lỗi xảy ra khi tạo thanh toán'
                    ];
                }
            } else {
                Log::error('MoMo API error: ' . $response->body());
                return [
                    'success' => false,
                    'message' => 'Không thể kết nối đến MoMo'
                ];
            }
        } catch (\Exception $e) {
            Log::error('MoMo payment exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ];
        }
    }

    public function verifyPayment($requestId, $orderId, $amount, $transId, $message, $localMessage, $signature)
    {
        $rawSignature = "accessKey=" . $this->accessKey . "&amount=" . $amount . "&extraData=&message=" . $message . "&orderId=" . $orderId . "&partnerCode=" . $this->partnerCode . "&requestId=" . $requestId . "&responseTime=" . time() . "&resultCode=0&transId=" . $transId;
        
        $expectedSignature = hash_hmac('sha256', $rawSignature, $this->secretKey);
        
        return $signature === $expectedSignature;
    }
}

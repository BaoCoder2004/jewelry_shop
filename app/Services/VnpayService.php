<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class VnpayService
{
    public function buildPaymentUrl(array $payload = []): string
    {
        $cfg = config('vnpay') ?? [];
        foreach (['tmn_code','hash_secret','pay_url','return_url'] as $k) {
            if (empty($cfg[$k])) throw new \RuntimeException("Thiếu cấu hình VNPAY: {$k}");
        }

        // Tham số, loại rỗng
        $params = array_filter([
            'vnp_Version'    => $cfg['version'] ?? '2.1.0',
            'vnp_Command'    => 'pay',
            'vnp_TmnCode'    => (string)$cfg['tmn_code'],
            'vnp_Amount'     => (int)($payload['amount'] ?? 0) * 100,
            'vnp_CurrCode'   => $cfg['currency'] ?? 'VND',
            'vnp_TxnRef'     => (string)($payload['txn_ref'] ?? Str::uuid()),
            'vnp_OrderInfo'  => (string)($payload['order_info'] ?? 'Thanh toan don hang'),
            'vnp_OrderType'  => (string)($payload['order_type'] ?? ($cfg['default_type'] ?? 'other')),
            'vnp_Locale'     => (string)($payload['locale'] ?? 'vn'),
            'vnp_ReturnUrl'  => (string)$cfg['return_url'],
            'vnp_IpAddr'     => request()->ip(),
            'vnp_CreateDate' => Carbon::now('Asia/Ho_Chi_Minh')->format('YmdHis'),
            'vnp_ExpireDate' => Carbon::now('Asia/Ho_Chi_Minh')->addMinutes((int)($cfg['expire_min'] ?? 15))->format('YmdHis'),
            'vnp_BankCode'   => $payload['bank_code'] ?? null,
        ], fn($v) => $v !== null && $v !== '');

        // Ký: sort + urlencode từng cặp (không dùng urldecode, không RFC3986)
        ksort($params);
        $hashData = $this->buildQuery($params);
        $secure   = hash_hmac('sha512', $hashData, trim((string)$cfg['hash_secret']));

        // URL redirect: dùng đúng chuỗi đã ký để tránh lệch encode
        return rtrim((string)$cfg['pay_url'], '?') . '?' . $hashData . '&vnp_SecureHash=' . $secure;
    }

    public function verifySignature(array $query): bool
    {
        $cfg = config('vnpay') ?? [];
        if (empty($query) || empty($cfg['hash_secret'])) return false;

        $data = $query;
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);
        ksort($data);
        $hashData = $this->buildQuery($data);
        $calc     = hash_hmac('sha512', $hashData, trim((string)$cfg['hash_secret']));
        return hash_equals($calc, (string)($query['vnp_SecureHash'] ?? ''));
    }

    private function buildQuery(array $data): string
    {
        $pairs = [];
        foreach ($data as $k => $v) {
            $pairs[] = urlencode((string)$k) . '=' . urlencode((string)$v);
        }
        return implode('&', $pairs);
    }
}

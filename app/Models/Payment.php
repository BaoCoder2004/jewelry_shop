<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'transaction_id',
        'status',
        'payment_url',
        'qr_code',
        'response_data',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'response_data' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /* ================== STATUS ================== */
    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'pending'    => 'Chờ thanh toán',
            'processing' => 'Đang xử lý',
            'completed'  => 'Đã thanh toán',
            'failed'     => 'Thanh toán thất bại',
            'cancelled'  => 'Đã hủy',
            'refunded'   => 'Đã hoàn tiền',
            default      => 'Không xác định',
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending'    => 'bg-warning',
            'processing' => 'bg-info',
            'completed'  => 'bg-success',
            'failed'     => 'bg-danger',
            'cancelled'  => 'bg-secondary',
            'refunded'   => 'bg-warning',
            default      => 'bg-secondary',
        };
    }

    /* ================== METHOD ================== */
    public function getPaymentMethodTextAttribute()
    {
        return match ($this->payment_method) {
            'cash_on_delivery' => 'Tiền mặt khi nhận hàng',
            'momo'             => 'Ví điện tử MoMo',
            'momo_manual'      => 'MoMo (xác nhận thủ công)',
            'vnpay'            => 'VNPAY',                // << thêm
            default            => 'Không xác định',
        };
    }

    public function getPaymentMethodIconAttribute()
    {
        return match ($this->payment_method) {
            'cash_on_delivery' => 'fas fa-money-bill-wave',
            'momo'             => 'fas fa-mobile-alt',
            'momo_manual'      => 'fas fa-mobile-alt',
            'vnpay'            => 'fas fa-qrcode',        // << thêm
            default            => 'fas fa-credit-card',
        };
    }

    // (tuỳ view có dùng) badge cho phương thức
    public function getPaymentMethodBadgeAttribute()
    {
        return match ($this->payment_method) {
            'cash_on_delivery' => 'bg-secondary',
            'momo'             => 'bg-danger',
            'momo_manual'      => 'bg-info',
            'vnpay'            => 'bg-primary',           // << thêm
            default            => 'bg-secondary',
        };
    }
}

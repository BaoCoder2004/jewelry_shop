@extends('layouts.app')

@section('title', 'Thanh toán thành công')

@section('content')
@php
    $orderNo = $order->order_number ?? $order->id;
    $paidAmt = $order->paid_amount ?? $order->total_amount;
@endphp
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card shadow-lg border-0">
        <div class="card-body p-5 text-center">
          <div class="mb-4">
            <i class="fas fa-check-circle" style="font-size:64px;color:#16a34a"></i>
          </div>
          <h2 class="mb-2">Thanh toán thành công!</h2>
          <p class="text-muted mb-4">
            Đơn hàng <strong>#{{ $orderNo }}</strong> đã được ghi nhận thanh toán.
          </p>

          <div class="text-start mx-auto mb-4" style="max-width:520px">
            <dl class="row mb-0">
              <dt class="col-6">Số tiền</dt>
              <dd class="col-6 text-end">{{ number_format($paidAmt) }} VNĐ</dd>

              @if(!empty($order->vnp_transaction_no))
                <dt class="col-6">Mã GD VNPAY</dt>
                <dd class="col-6 text-end">{{ $order->vnp_transaction_no }}</dd>
              @endif

              @if(!empty($order->vnp_bank_code))
                <dt class="col-6">Ngân hàng</dt>
                <dd class="col-6 text-end">{{ $order->vnp_bank_code }}</dd>
              @endif

              @if(!empty($order->paid_at))
                <dt class="col-6">Thời gian</dt>
                <dd class="col-6 text-end">{{ \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') }}</dd>
              @endif
            </dl>
          </div>

          <div class="d-flex gap-2 justify-content-center">
            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">
              <i class="fas fa-receipt me-2"></i> Xem chi tiết đơn hàng
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
              <i class="fas fa-list me-2"></i> Quay lại danh sách đơn
            </a>
          </div>

          <div class="mt-4">
            <a href="{{ route('products.index') }}" class="text-decoration-none">
              ← Tiếp tục mua sắm
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

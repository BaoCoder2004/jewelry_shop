@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container py-4">
	<h3 class="mb-4">Giỏ hàng của bạn</h3>

	{{-- Flash messages --}}
	@foreach (['success', 'error', 'coupon_error', 'coupon_success'] as $msg)
		@if(session($msg))
			<div class="alert alert-{{ str_contains($msg, 'error') ? 'danger' : 'success' }}">
				{{ session($msg) }}
			</div>
		@endif
	@endforeach

	@if(empty($cart))
		<p class="text-muted">Giỏ hàng trống.</p>
	@else
		@php
			$subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
			$discount = 0;
			$coupon = session('applied_coupon');
			if ($coupon) {
				$discount = $coupon['type'] === 'percent' 
							? ($coupon['value'] / 100) * $subtotal 
							: $coupon['value'];
			}
			$total = max(0, $subtotal - $discount);
		@endphp

		{{-- Table of cart --}}
		<div class="table-responsive">
			<table class="table align-middle table-bordered text-center">
				<thead class="table-light">
					<tr>
						<th style="width: 120px;">Hình ảnh</th>
						<th style="min-width: 220px;">Sản phẩm</th>
						<th style="width: 120px;">Giá</th>
						<th style="width: 180px;">Số lượng</th>
						<th style="width: 130px;">Tổng</th>
						<th style="width: 80px;"></th>
					</tr>
				</thead>
				<tbody>
					@foreach($cart as $item)
						<tr>
							<td>
								<img src="{{ $item['image'] ? asset('storage/' . $item['image']) : asset('images/no-image.png') }}"
									 class="img-fluid rounded shadow-sm" style="max-height: 80px;">
							</td>
							<td class="text-start">
								<strong>{{ $item['name'] }}</strong>
							</td>
							<td>{{ number_format($item['price'], 0, ',', '.') }} VNĐ</td>
							<td>
								<form action="{{ route('cart.update', $item['id']) }}" method="post" class="d-flex align-items-center justify-content-center gap-2">
									@csrf
									@method('PATCH')
									<input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
										   class="form-control form-control-sm" style="max-width: 80px;">
									<button class="btn btn-sm btn-primary" type="submit">Cập nhật</button>
								</form>
							</td>
							<td><strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} VNĐ</strong></td>
							<td>
								<form action="{{ route('cart.remove', $item['id']) }}" method="post">
									@csrf
									@method('DELETE')
									<button class="btn btn-sm btn-outline-danger">Xóa</button>
								</form>
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>

		{{-- MÃ GIẢM GIÁ --}}
@if($coupons->isNotEmpty())
    <div class="mt-4">
        <h5 class="mb-3">Chọn mã giảm giá</h5>
        <div class="row g-3">
            @foreach($coupons as $cp)
                <div class="col-md-6">
                    <div class="card border shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $cp->title }}</h6>
                                <small class="text-muted">{{ $cp->description }}</small><br>
                                <small>
                                    Mã: <strong>{{ $cp->code }}</strong> |
                                    Giá trị: <strong>
                                        {{ $cp->type == 'percent' ? $cp->value . '%' : number_format($cp->value, 0, ',', '.') . 'đ' }}
                                    </strong>
                                </small>
                            </div>
                            @if(session('applied_coupon.code') === $cp->code)
                                <span class="badge bg-success">Đã áp dụng</span>
                            @else
                                <form action="{{ route('cart.applyCoupon') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="coupon_code" value="{{ $cp->code }}">
                                    <button class="btn btn-outline-primary btn-sm">Áp dụng</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="text-muted mt-3">Hiện không có mã giảm giá nào.</div>
@endif


		{{-- Tổng tiền --}}
		<div class="d-flex justify-content-end mt-4">
			<div class="text-end">
				<p>Tạm tính: <strong>{{ number_format($subtotal, 0, ',', '.') }} VNĐ</strong></p>
				@if($coupon)
					<p>Giảm giá (<code>{{ $coupon['code'] }}</code>): 
						<strong class="text-success">-{{ number_format($discount, 0, ',', '.') }} VNĐ</strong></p>
				@endif
				<h5 class="fw-bold">Tổng cộng: <span class="text-primary">{{ number_format($total, 0, ',', '.') }} VNĐ</span></h5>
			</div>
		</div>

		{{-- Buttons --}}
		<div class="d-flex justify-content-between mt-4">
			<a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
				<i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
			</a>
			<a href="{{ route('orders.create') }}" class="btn btn-success">
				<i class="fas fa-check-circle"></i> Đặt hàng
			</a>
		</div>
	@endif
</div>
@endsection

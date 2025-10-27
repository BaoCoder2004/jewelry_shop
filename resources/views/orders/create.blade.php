@extends('layouts.app')

@section('title', 'Đặt hàng')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h2><i class="fas fa-shopping-cart"></i> Đặt hàng</h2>
                <hr>
            </div>
        </div>

        {{-- Hiển thị lỗi nếu có --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="row">
                <!-- Thông tin sản phẩm -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-box"></i> Sản phẩm đặt hàng</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sản phẩm</th>
                                            <th>Giá</th>
                                            <th>Số lượng</th>
                                            <th>Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            alt="{{ $product->name }}" class="me-3"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                        <div>
                                                            <h6 class="mb-0">{{ $product->name }}</h6>
                                                            <small class="text-muted">{{ $product->category->name }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ number_format($product->price) }} VNĐ</td>
                                                <td>{{ $cart[$product->id]['quantity'] }}</td>
                                                <td class="text-primary fw-bold">
                                                    {{ number_format($product->price * $cart[$product->id]['quantity']) }} VNĐ
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thông tin giao hàng -->
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-shipping-fast"></i> Thông tin giao hàng</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="shipping_name" class="form-label">Họ tên người nhận *</label>
                                <input type="text" class="form-control @error('shipping_name') is-invalid @enderror"
                                    id="shipping_name" name="shipping_name"
                                    value="{{ old('shipping_name', auth()->user()->name) }}" required>
                                @error('shipping_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="shipping_phone" class="form-label">Số điện thoại *</label>
                                <input type="text" class="form-control @error('shipping_phone') is-invalid @enderror"
                                    id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone') }}" required>
                                @error('shipping_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="shipping_address" class="form-label">Địa chỉ giao hàng *</label>
                                <textarea class="form-control @error('shipping_address') is-invalid @enderror"
                                    id="shipping_address" name="shipping_address" rows="3"
                                    required>{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Ghi chú</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
                                    rows="2">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tổng tiền -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-calculator"></i> Tổng tiền</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tổng tiền hàng:</span>
                                <span>{{ number_format($subtotal) }} VNĐ</span>
                            </div>

                            @if(!empty($coupon))
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Giảm giá ({{ $coupon['code'] }}):</span>
                                    <span class="text-success">-{{ number_format($discount) }} VNĐ</span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between mb-2">
                                <span>Phí vận chuyển:</span>
                                <span>0 VNĐ</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Tổng cộng:</span>
                                <span class="text-primary fs-5">{{ number_format($total) }} VNĐ</span>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-check"></i> Xác nhận đặt hàng
                            </button>

                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-arrow-left"></i> Quay lại giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
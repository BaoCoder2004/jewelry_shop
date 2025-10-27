@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
@php
    // Hỗ trợ cả kiểu số (0/1) lẫn chuỗi ('pending'/'paid') và cả latestPayment
    $paidByStatus  = (int)($order->status ?? 0) === 1 || (string)($order->status ?? '') === 'paid';
    $paidByPayment = (int)($order->payment_status ?? 0) === 1 || (string)($order->payment_status ?? '') === 'paid';
    $paidByLatest  = (int)($order->latestPayment->status ?? 0) === 1 || (string)($order->latestPayment->status ?? '') === 'paid';
    $isPaid  = $paidByStatus || $paidByPayment || $paidByLatest;
    $isOwner = auth()->check() && auth()->id() === ($order->user_id ?? null);
@endphp
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-receipt"></i> Chi tiết đơn hàng #{{ $order->order_number }}</h2>
                    <div>
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Chỉnh sửa
                            </a>
                        @endif
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Thông tin đơn hàng -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-box"></i> Sản phẩm đã đặt</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3">Sản phẩm</th>
                                                <th class="text-center">Giá</th>
                                                <th class="text-center">Số lượng</th>
                                                <th class="text-end pe-3">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderItems as $item)
                                                <tr class="product-row">
                                                    <td class="ps-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="product-image me-3" style="width: 60px; height: 60px;">
                                                                @if ($item->product->image)
                                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                                         alt="{{ $item->product->name }}"
                                                                         class="img-fluid rounded"
                                                                         style="width: 100%; height: 100%; object-fit: cover;">
                                                                @else
                                                                    <div class="bg-secondary d-flex align-items-center justify-content-center h-100 rounded">
                                                                        <i class="fas fa-image text-white"></i>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-1">{{ $item->product->name }}</h6>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <span class="badge bg-info">{{ $item->product->category->name }}</span>
                                                                    <small class="text-muted">#{{ $item->product->id }}</small>
                                                                </div>
                                                                @if ($item->product->description)
                                                                    <small class="text-muted d-block mt-1">
                                                                        {{ Str::limit($item->product->description, 50) }}
                                                                    </small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="fw-bold text-primary">{{ number_format($item->price) }} VNĐ</div>
                                                        <small class="text-muted">Đơn giá</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="fw-bold">{{ $item->quantity }}</div>
                                                        <small class="text-muted">Sản phẩm</small>
                                                    </td>
                                                    <td class="text-end pe-3">
                                                        <div class="fw-bold text-success fs-5">{{ number_format($item->subtotal) }} VNĐ</div>
                                                        <small class="text-muted">Tổng</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-boxes text-info me-2"></i>
                                            <span>Tổng cộng: <strong>{{ $order->orderItems->count() }} sản phẩm</strong></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <h5 class="text-primary mb-0">Tổng tiền: {{ number_format($order->total_amount) }} VNĐ</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- Thông tin đơn hàng -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-hashtag text-info me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Mã đơn hàng:</small>
                                            <strong>{{ $order->order_number }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-calendar text-info me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Ngày đặt:</small>
                                            <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-clock text-info me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Trạng thái:</small>
                                            <span class="badge {{ $order->status_badge }} fs-6">{{ $order->status_text }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-money-bill text-success me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Tổng tiền:</small>
                                            <strong class="text-primary fs-5">{{ number_format($order->total_amount) }} VNĐ</strong>
                                        </div>
                                    </div>
                                </div>
                                @if ($order->latestPayment)
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-credit-card text-info me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Thanh toán:</small>
                                                <span class="badge {{ $order->latestPayment->status_badge }} fs-6">
                                                    {{ $order->latestPayment->status_text }}
                                                </span>
                                                @if ($order->latestPayment->payment_method === 'momo_manual')
                                                    <br><small class="text-muted">Chuyển khoản thủ công</small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Thông tin giao hàng -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-shipping-fast"></i> Thông tin giao hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-user text-success me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Người nhận:</small>
                                            <strong>{{ $order->shipping_name }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-phone text-success me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Số điện thoại:</small>
                                            <strong>{{ $order->shipping_phone }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-start mb-2">
                                        <i class="fas fa-map-marker-alt text-success me-2 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Địa chỉ:</small>
                                            <strong>{{ $order->shipping_address }}</strong>
                                        </div>
                                    </div>
                                </div>
                                @if ($order->notes)
                                    <div class="mb-3">
                                        <div class="d-flex align-items-start mb-2">
                                            <i class="fas fa-sticky-note text-warning me-2 mt-1"></i>
                                            <div>
                                                <small class="text-muted d-block">Ghi chú:</small>
                                                <em>{{ $order->notes }}</em>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Thông tin khách hàng -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fas fa-user"></i> Thông tin khách hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-user-circle text-warning me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Tên:</small>
                                            <strong>{{ $order->user->name }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-envelope text-warning me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Email:</small>
                                            <strong>{{ $order->user->email }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-calendar-alt text-warning me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Ngày tham gia:</small>
                                            <strong>{{ $order->user->created_at->format('d/m/Y') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nút hành động -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại danh sách
                            </a>
                            <div>
                                @if ($isOwner && !$isPaid)
                                    <a href="{{ route('payment.show', $order) }}" class="btn btn-success me-2">
                                        <i class="fas fa-credit-card"></i> Thanh toán ngay
                                    </a>
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                            <i class="fas fa-times"></i> Hủy đơn hàng
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .product-row { transition: background-color 0.2s; }
        .product-row:hover { background-color: #f8f9fa; }
        .product-image img { transition: transform 0.2s; }
        .product-row:hover .product-image img { transform: scale(1.05); }
        .card { border: none; border-radius: 10px; }
        .card-header { border-radius: 10px 10px 0 0 !important; }
        .badge { font-size: 0.75rem; }
        .btn { border-radius: 8px; }
        .alert { border-radius: 10px; }
    </style>
@endsection

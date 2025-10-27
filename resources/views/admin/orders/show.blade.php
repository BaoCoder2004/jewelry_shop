@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng #' . $order->order_number)

@section('page-title', 'Chi tiết đơn hàng')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-receipt"></i> Chi tiết đơn hàng #{{ $order->order_number }}</h2>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-8">
                    <!-- Thông tin đơn hàng -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong>Mã đơn hàng:</strong> {{ $order->order_number }}
                                    </div>
                                    <div class="mb-3">
                                        <strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="mb-3">
                                        <strong>Trạng thái:</strong> 
                                        <span class="badge {{ $order->status_badge }} fs-6">{{ $order->status_text }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <strong>Số sản phẩm:</strong> {{ $order->orderItems->count() }}
                                    </div>
                                    <div class="mb-3">
                                        <strong>Tổng tiền:</strong> 
                                        <span class="text-primary fw-bold fs-5">{{ number_format($order->total_amount) }} VNĐ</span>
                                    </div>
                                    @if($order->latestPayment)
                                        <div class="mb-3">
                                            <strong>Thanh toán:</strong> 
                                            <span class="badge {{ $order->latestPayment->status_badge }} fs-6">
                                                {{ $order->latestPayment->status_text }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Danh sách sản phẩm -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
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
                                        @foreach($order->orderItems as $item)
                                            <tr>
                                                <td class="ps-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-3" style="width: 50px; height: 50px;">
                                                            @if($item->product->image)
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
                                                            <small class="text-muted">{{ $item->product->category->name }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">{{ number_format($item->price) }} VNĐ</td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-end pe-3 fw-bold">{{ number_format($item->subtotal) }} VNĐ</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Thông tin khách hàng -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-user"></i> Thông tin khách hàng</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Tên:</strong> {{ $order->user->name }}
                            </div>
                            <div class="mb-3">
                                <strong>Email:</strong> {{ $order->user->email }}
                            </div>
                            <div class="mb-3">
                                <strong>Ngày tham gia:</strong> {{ $order->user->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Thông tin giao hàng -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-shipping-fast"></i> Thông tin giao hàng</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Người nhận:</strong> {{ $order->shipping_name }}
                            </div>
                            <div class="mb-3">
                                <strong>Số điện thoại:</strong> {{ $order->shipping_phone }}
                            </div>
                            <div class="mb-3">
                                <strong>Địa chỉ:</strong> {{ $order->shipping_address }}
                            </div>
                            @if($order->notes)
                                <div class="mb-3">
                                    <strong>Ghi chú:</strong> {{ $order->notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Xác nhận thanh toán -->
                    @if($order->latestPayment && $order->latestPayment->status === 'pending')
                        <div class="card shadow-sm">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Xác nhận thanh toán</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <i class="fas fa-clock"></i> 
                                    <strong>Chờ xác nhận thanh toán</strong><br>
                                    <small>Khách hàng đã yêu cầu xác nhận thanh toán thủ công.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Thời gian yêu cầu:</strong><br>
                                    <small>{{ \Carbon\Carbon::parse($order->latestPayment->response_data['requested_at'] ?? now())->format('d/m/Y H:i:s') }}</small>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Khách hàng:</strong> {{ $order->latestPayment->response_data['user_name'] ?? 'N/A' }}
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Số tiền:</strong> {{ number_format($order->latestPayment->amount) }} VNĐ
                                </div>

                                <div class="d-grid gap-2">
                                    <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100" 
                                                onclick="return confirm('Bạn đã kiểm tra và xác nhận khách hàng đã chuyển khoản?')">
                                            <i class="fas fa-check-circle"></i> Xác nhận thanh toán
                                        </button>
                                    </form>
                                    
                                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                        <i class="fas fa-times-circle"></i> Từ chối thanh toán
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Lịch sử thanh toán -->
                    @if($order->payments->count() > 0)
                        <div class="card shadow-sm mt-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0"><i class="fas fa-history"></i> Lịch sử thanh toán</h5>
                            </div>
                            <div class="card-body">
                                @foreach($order->payments as $payment)
                                    <div class="border-bottom pb-2 mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $payment->payment_method === 'momo_manual' ? 'Chuyển khoản thủ công' : 'MoMo' }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $payment->created_at->format('d/m/Y H:i:s') }}</small>
                                            </div>
                                            <span class="badge {{ $payment->status_badge }}">{{ $payment->status_text }}</span>
                                        </div>
                                        @if($payment->response_data)
                                            <small class="text-muted">
                                                @if(isset($payment->response_data['confirmed_by']))
                                                    Xác nhận bởi: {{ $payment->response_data['admin_name'] ?? 'Admin' }}
                                                @elseif(isset($payment->response_data['rejected_by']))
                                                    Từ chối bởi: {{ $payment->response_data['admin_name'] ?? 'Admin' }}
                                                @endif
                                            </small>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal từ chối thanh toán -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Từ chối thanh toán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.orders.reject-payment', $order) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Lý do từ chối:</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" 
                                  placeholder="Nhập lý do từ chối thanh toán...">Không tìm thấy chuyển khoản</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">Từ chối thanh toán</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.btn {
    border-radius: 8px;
}

.alert {
    border-radius: 10px;
}
</style>
@endsection

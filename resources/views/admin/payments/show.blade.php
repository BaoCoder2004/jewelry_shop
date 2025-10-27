@extends('layouts.admin')

@section('title', 'Chi tiết thanh toán #' . $payment->id)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-credit-card me-2"></i>
            Chi tiết thanh toán #{{ $payment->id }}
        </h1>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Quay lại
        </a>
    </div>

    <div class="row">
        <!-- Thông tin thanh toán -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin thanh toán</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">ID thanh toán:</td>
                                    <td>#{{ $payment->id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Phương thức:</td>
                                    <td>
                                        <span class="badge {{ $payment->payment_method === 'cash_on_delivery' ? 'bg-success' : ($payment->payment_method === 'momo' ? 'bg-danger' : 'bg-primary') }}">
                                            <i class="{{ $payment->payment_method_icon }} me-1"></i>
                                            {{ $payment->payment_method_text }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Số tiền:</td>
                                    <td class="fw-bold text-primary fs-5">{{ number_format($payment->amount) }} VNĐ</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Trạng thái:</td>
                                    <td>
                                        <span class="badge {{ $payment->status_badge }}">
                                            {{ $payment->status_text }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Ngày tạo:</td>
                                    <td>{{ $payment->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Ngày cập nhật:</td>
                                    <td>{{ $payment->updated_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Mã giao dịch:</td>
                                    <td class="text-muted">{{ $payment->transaction_id }}</td>
                                </tr>
                                @if($payment->payment_url)
                                <tr>
                                    <td class="fw-bold">URL thanh toán:</td>
                                    <td>
                                        <a href="{{ $payment->payment_url }}" target="_blank" class="text-decoration-none">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($payment->response_data)
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">Dữ liệu chi tiết:</h6>
                    <div class="bg-light p-3 rounded">
                        <pre class="mb-0"><code>{{ json_encode($payment->response_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin đơn hàng</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Mã đơn hàng:</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $payment->order) }}" class="text-decoration-none">
                                            #{{ $payment->order->order_number }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Khách hàng:</td>
                                    <td>{{ $payment->order->user->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Email:</td>
                                    <td>{{ $payment->order->user->email }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Trạng thái đơn hàng:</td>
                                    <td>
                                        <span class="badge {{ $payment->order->status_badge }}">
                                            {{ $payment->order->status_text }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Trạng thái thanh toán:</td>
                                    <td>
                                        <span class="badge {{ $payment->order->payment_status_badge }}">
                                            {{ $payment->order->payment_status_text }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Địa chỉ giao hàng:</td>
                                    <td>{{ $payment->order->shipping_address }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Số điện thoại:</td>
                                    <td>{{ $payment->order->shipping_phone }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Ngày đặt hàng:</td>
                                    <td>{{ $payment->order->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Danh sách sản phẩm -->
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">Sản phẩm đã đặt:</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payment->order->orderItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $item->product->name }}</div>
                                                <small class="text-muted">{{ $item->product->category->name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item->price) }} VNĐ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="fw-bold">{{ number_format($item->price * $item->quantity) }} VNĐ</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td colspan="3" class="fw-bold text-end">Tổng cộng:</td>
                                    <td class="fw-bold">{{ number_format($payment->order->total_amount) }} VNĐ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar thao tác -->
        <div class="col-lg-4">
            <!-- Thao tác thanh toán -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Thao tác</h6>
                </div>
                <div class="card-body">
                    @if($payment->status === 'pending')
                        @if($payment->payment_method === 'cash_on_delivery')
                            <button type="button" class="btn btn-success btn-lg w-100 mb-3" onclick="confirmCodPayment({{ $payment->id }})">
                                <i class="fas fa-check me-2"></i>
                                Xác nhận thanh toán COD
                            </button>
                        @elseif($payment->payment_method === 'momo')
                            <button type="button" class="btn btn-success btn-lg w-100 mb-3" onclick="confirmMoMoPayment({{ $payment->id }})">
                                <i class="fas fa-check me-2"></i>
                                Xác nhận thanh toán MoMo
                            </button>
                        @endif
                        
                        <button type="button" class="btn btn-danger btn-lg w-100 mb-3" onclick="rejectPayment({{ $payment->id }})">
                            <i class="fas fa-times me-2"></i>
                            Từ chối thanh toán
                        </button>
                    @endif
                    
                    @if($payment->status === 'completed' && $payment->payment_method === 'stripe')
                        <button type="button" class="btn btn-warning btn-lg w-100 mb-3" onclick="showRefundModal({{ $payment->id }}, {{ $payment->amount }})">
                            <i class="fas fa-undo me-2"></i>
                            Hoàn tiền
                        </button>
                    @endif

                    @if($payment->status === 'completed')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Thanh toán đã hoàn thành
                        </div>
                    @elseif($payment->status === 'failed')
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle me-2"></i>
                            Thanh toán thất bại
                        </div>
                    @elseif($payment->status === 'refunded')
                        <div class="alert alert-warning">
                            <i class="fas fa-undo me-2"></i>
                            Đã hoàn tiền
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ghi chú admin -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ghi chú admin</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <textarea class="form-control" id="admin_notes" rows="4" placeholder="Nhập ghi chú cho thanh toán này">{{ $payment->response_data['admin_notes'] ?? '' }}</textarea>
                    </div>
                    <button type="button" class="btn btn-primary w-100" onclick="updateNotes({{ $payment->id }})">
                        <i class="fas fa-save me-2"></i>
                        Cập nhật ghi chú
                    </button>
                </div>
            </div>

            <!-- Lịch sử thay đổi -->
            @if(isset($payment->response_data['confirmed_at']) || isset($payment->response_data['rejected_at']) || isset($payment->response_data['refunded_at']))
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Lịch sử thay đổi</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @if(isset($payment->response_data['confirmed_at']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Xác nhận thanh toán</h6>
                                <p class="timeline-text">{{ \Carbon\Carbon::parse($payment->response_data['confirmed_at'])->format('d/m/Y H:i:s') }}</p>
                                @if(isset($payment->response_data['confirmed_by']))
                                <small class="text-muted">Bởi: Admin #{{ $payment->response_data['confirmed_by'] }}</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(isset($payment->response_data['rejected_at']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Từ chối thanh toán</h6>
                                <p class="timeline-text">{{ \Carbon\Carbon::parse($payment->response_data['rejected_at'])->format('d/m/Y H:i:s') }}</p>
                                @if(isset($payment->response_data['rejection_reason']))
                                <p class="timeline-text"><strong>Lý do:</strong> {{ $payment->response_data['rejection_reason'] }}</p>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(isset($payment->response_data['refunded_at']))
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Hoàn tiền</h6>
                                <p class="timeline-text">{{ \Carbon\Carbon::parse($payment->response_data['refunded_at'])->format('d/m/Y H:i:s') }}</p>
                                @if(isset($payment->response_data['refund_reason']))
                                <p class="timeline-text"><strong>Lý do:</strong> {{ $payment->response_data['refund_reason'] }}</p>
                                @endif
                                @if(isset($payment->response_data['refund_amount']))
                                <p class="timeline-text"><strong>Số tiền:</strong> {{ number_format($payment->response_data['refund_amount']) }} VNĐ</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal từ chối thanh toán -->
<div class="modal fade" id="rejectPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Từ chối thanh toán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="rejection_reason" class="form-label">Lý do từ chối</label>
                    <textarea class="form-control" id="rejection_reason" rows="3" placeholder="Nhập lý do từ chối thanh toán"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" onclick="confirmRejectPayment()">Từ chối</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal hoàn tiền -->
<div class="modal fade" id="refundPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hoàn tiền</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="refund_amount" class="form-label">Số tiền hoàn</label>
                    <input type="number" class="form-control" id="refund_amount" step="1000" min="0">
                    <small class="text-muted">Để trống để hoàn toàn bộ số tiền</small>
                </div>
                <div class="mb-3">
                    <label for="refund_reason" class="form-label">Lý do hoàn tiền</label>
                    <textarea class="form-control" id="refund_reason" rows="3" placeholder="Nhập lý do hoàn tiền"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-warning" onclick="confirmRefundPayment()">Hoàn tiền</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentPaymentId = {{ $payment->id }};

// Xác nhận thanh toán COD
function confirmCodPayment(paymentId) {
    if (confirm('Bạn có chắc chắn muốn xác nhận thanh toán COD này?')) {
        fetch(`/admin/payments/${paymentId}/confirm-cod`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi xác nhận thanh toán');
        });
    }
}

// Xác nhận thanh toán MoMo
function confirmMoMoPayment(paymentId) {
    if (confirm('Bạn có chắc chắn muốn xác nhận thanh toán MoMo này?')) {
        fetch(`/admin/payments/${paymentId}/confirm-momo`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi xác nhận thanh toán');
        });
    }
}

// Hiển thị modal từ chối thanh toán
function rejectPayment(paymentId) {
    currentPaymentId = paymentId;
    document.getElementById('rejection_reason').value = '';
    new bootstrap.Modal(document.getElementById('rejectPaymentModal')).show();
}

// Xác nhận từ chối thanh toán
function confirmRejectPayment() {
    const reason = document.getElementById('rejection_reason').value.trim();
    
    if (!reason) {
        alert('Vui lòng nhập lý do từ chối');
        return;
    }

    fetch(`/admin/payments/${currentPaymentId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Lỗi: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi từ chối thanh toán');
    });
}

// Hiển thị modal hoàn tiền
function showRefundModal(paymentId, amount) {
    currentPaymentId = paymentId;
    document.getElementById('refund_amount').value = amount;
    document.getElementById('refund_reason').value = '';
    new bootstrap.Modal(document.getElementById('refundPaymentModal')).show();
}

// Xác nhận hoàn tiền
function confirmRefundPayment() {
    const amount = document.getElementById('refund_amount').value;
    const reason = document.getElementById('refund_reason').value.trim();
    
    if (!reason) {
        alert('Vui lòng nhập lý do hoàn tiền');
        return;
    }

    fetch(`/admin/payments/${currentPaymentId}/refund`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            amount: amount ? parseFloat(amount) : null,
            reason: reason 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Lỗi: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi hoàn tiền');
    });
}

// Cập nhật ghi chú
function updateNotes(paymentId) {
    const notes = document.getElementById('admin_notes').value.trim();

    fetch(`/admin/payments/${paymentId}/notes`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ notes: notes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
        } else {
            alert('Lỗi: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi cập nhật ghi chú');
    });
}
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-content {
    padding-left: 15px;
}

.timeline-title {
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 600;
}

.timeline-text {
    margin-bottom: 5px;
    font-size: 13px;
    color: #666;
}

.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 16px;
}
</style>
@endsection

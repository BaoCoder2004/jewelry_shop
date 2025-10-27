@extends('layouts.admin')

@section('title', 'Quản lý thanh toán')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-credit-card me-2"></i>
            Quản lý thanh toán
        </h1>
    </div>

    <!-- Thống kê thanh toán -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng thanh toán
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($paymentStats['total']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Chờ xử lý
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($paymentStats['pending']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Hoàn thành
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($paymentStats['completed']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Tổng tiền
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($paymentStats['total_amount']) }} VNĐ
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng thanh toán -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Danh sách thanh toán</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="paymentsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Đơn hàng</th>
                            <th>Phương thức</th>
                            <th>Số tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <span class="text-white fw-bold">{{ substr($payment->order->user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $payment->order->user->name }}</div>
                                        <small class="text-muted">{{ $payment->order->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $payment->order) }}" class="text-decoration-none">
                                    #{{ $payment->order->order_number }}
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $payment->payment_method === 'cash_on_delivery' ? 'bg-success' : ($payment->payment_method === 'momo' ? 'bg-danger' : 'bg-primary') }}">
                                    <i class="{{ $payment->payment_method_icon }} me-1"></i>
                                    {{ $payment->payment_method_text }}
                                </span>
                            </td>
                            <td class="fw-bold text-primary">
                                {{ number_format($payment->amount) }} VNĐ
                            </td>
                            <td>
                                <span class="badge {{ $payment->status_badge }}">
                                    {{ $payment->status_text }}
                                </span>
                            </td>
                            <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.payments.show', $payment) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($payment->status === 'pending')
                                        @if($payment->payment_method === 'cash_on_delivery')
                                            <button type="button" 
                                                    class="btn btn-sm btn-success" 
                                                    onclick="confirmCodPayment({{ $payment->id }})"
                                                    title="Xác nhận COD">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @elseif($payment->payment_method === 'momo')
                                            <button type="button" 
                                                    class="btn btn-sm btn-success" 
                                                    onclick="confirmMoMoPayment({{ $payment->id }})"
                                                    title="Xác nhận MoMo">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                        
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="rejectPayment({{ $payment->id }})"
                                                title="Từ chối">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                    
                                    @if($payment->status === 'completed' && $payment->payment_method === 'stripe')
                                        <button type="button" 
                                                class="btn btn-sm btn-warning" 
                                                onclick="showRefundModal({{ $payment->id }}, {{ $payment->amount }})"
                                                title="Hoàn tiền">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Phân trang -->
            <div class="d-flex justify-content-center">
                {{ $payments->links() }}
            </div>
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
let currentPaymentId = null;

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

// Khởi tạo DataTable
$(document).ready(function() {
    $('#paymentsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json'
        },
        pageLength: 25,
        order: [[0, 'desc']]
    });
});
</script>
@endsection

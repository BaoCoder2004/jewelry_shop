@extends('layouts.admin')

@section('title', 'Chỉnh sửa đơn hàng')

@section('page-title', 'Chỉnh sửa đơn hàng')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-edit"></i> Chỉnh sửa đơn hàng #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Trạng thái đơn hàng *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status"
                                        name="status" required>
                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử
                                            lý</option>
                                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>
                                            Đang xử lý</option>
                                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Đã gửi
                                            hàng</option>
                                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Đã
                                            giao hàng</option>
                                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Đã
                                            hủy</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="shipping_name" class="form-label">Tên người nhận *</label>
                                    <input type="text" class="form-control @error('shipping_name') is-invalid @enderror"
                                        id="shipping_name" name="shipping_name"
                                        value="{{ old('shipping_name', $order->shipping_name) }}" required>
                                    @error('shipping_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="shipping_phone" class="form-label">Số điện thoại *</label>
                                    <input type="text" class="form-control @error('shipping_phone') is-invalid @enderror"
                                        id="shipping_phone" name="shipping_phone"
                                        value="{{ old('shipping_phone', $order->shipping_phone) }}" required>
                                    @error('shipping_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="shipping_address" class="form-label">Địa chỉ giao hàng *</label>
                                    <textarea class="form-control @error('shipping_address') is-invalid @enderror" id="shipping_address"
                                        name="shipping_address" rows="3" required>{{ old('shipping_address', $order->shipping_address) }}</textarea>
                                    @error('shipping_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Ghi chú</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Thông tin đơn hàng -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Mã đơn hàng:</th>
                                            <td>{{ $order->order_number }}</td>
                                            <th>Ngày đặt:</th>
                                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Khách hàng:</th>
                                            <td>{{ $order->user->name }} ({{ $order->user->email }})</td>
                                            <th>Tổng tiền:</th>
                                            <td class="text-primary fw-bold">{{ number_format($order->total_amount) }} VNĐ
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Danh sách sản phẩm -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6><i class="fas fa-box"></i> Sản phẩm trong đơn hàng</h6>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Sản phẩm</th>
                                                <th>Giá</th>
                                                <th>Số lượng</th>
                                                <th>Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderItems as $item)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                                alt="{{ $item->product->name }}" class="me-2"
                                                                style="width: 40px; height: 40px; object-fit: cover;">
                                                            <div>
                                                                <strong>{{ $item->product->name }}</strong><br>
                                                                <small
                                                                    class="text-muted">{{ $item->product->category->name }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ number_format($item->price) }} VNĐ</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td class="text-primary fw-bold">{{ number_format($item->subtotal) }}
                                                        VNĐ</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Quay lại
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Cập nhật đơn hàng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

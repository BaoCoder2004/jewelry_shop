@extends('layouts.admin')

@section('title', 'Sửa đơn hàng - Admin')

@section('page-title', 'Sửa đơn hàng #' . $order->id)

@section('content')
    <div class="row">
        <div class="col-12 mb-4">
            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại chi tiết đơn hàng
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select" required>
                            @php($statuses = ['pending' => 'Chờ xử lý', 'processing' => 'Đang xử lý', 'shipped' => 'Đã giao cho ĐVVC', 'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy'])
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $order->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tên người nhận</label>
                        <input type="text" name="shipping_name" class="form-control" value="{{ old('shipping_name', $order->shipping_name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="shipping_phone" class="form-control" value="{{ old('shipping_phone', $order->shipping_phone) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Địa chỉ giao hàng</label>
                        <input type="text" name="shipping_address" class="form-control" value="{{ old('shipping_address', $order->shipping_address) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Ghi chú</label>
                        <textarea name="notes" rows="4" class="form-control">{{ old('notes', $order->notes) }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection



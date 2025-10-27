@extends('layouts.admin')
@section('title', 'Danh sách mã khuyến mãi')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Danh sách mã khuyến mại</h2>

    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle me-1"></i> Thêm mã mới
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tiêu đề</th>
                    <th>Mã</th>
                    <th>Loại</th>
                    <th>Giá trị</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
            @forelse($coupons as $coupon)
                <tr>
                    <td>{{ $coupon->id }}</td>
                    <td class="text-start">{{ $coupon->title }}</td>
                    <td><span class="badge bg-secondary">{{ $coupon->code }}</span></td>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $coupon->type == 'percent' ? 'Phần trăm' : 'Cố định' }}
                        </span>
                    </td>
                    <td>
                        <strong>
                            {{ number_format($coupon->value) }}{{ $coupon->type == 'percent' ? '%' : 'đ' }}
                        </strong>
                    </td>
                    <td>
                        @if($coupon->active)
                            <span class="badge bg-success">Hiển thị</span>
                        @else
                            <span class="badge bg-danger">Ẩn</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                              class="d-inline" onsubmit="return confirm('Xóa mã này?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-muted">Chưa có mã khuyến mại nào.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        {{ $coupons->links() }}
    </div>
</div>
@endsection

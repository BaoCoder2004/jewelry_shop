@extends('layouts.admin')

@section('title', 'Quản lý đánh giá')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Tất cả đánh giá</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Sản phẩm</th>
                <th>Người dùng</th>
                <th>Nội dung</th>
                <th>Sao</th>
                <th>Trạng thái</th>
                <th>Thời gian</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>{{ $review->product->name ?? '-' }}</td>
                    <td>{{ $review->user->name ?? '-' }}</td>
                    <td>{{ $review->content }}</td>
                    <td>{{ $review->rating }}★</td>
                    <td>
                        <span class="badge bg-{{ $review->status === 'approved' ? 'success' : 'secondary' }}">
                            {{ $review->status }}
                        </span>
                    </td>
                    <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                    <td class="d-flex gap-1">
                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-warning">
                                {{ $review->status === 'approved' ? 'Ẩn' : 'Duyệt' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Xoá?')">Xoá</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Không có đánh giá nào.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">{{ $reviews->links() }}</div>
</div>
@endsection

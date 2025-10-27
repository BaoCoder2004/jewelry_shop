@extends('layouts.admin')

@section('title', 'Quản lý danh mục - Admin')
@section('page-title', 'Quản lý danh mục')

@section('content')
    <style>
        /* Table chia đều không gian giữa các cột */
        .table-responsive table {
            table-layout: fixed;
            width: 100%;
        }

        /* Chỉ định tỷ lệ cho từng cột (tổng 100%) */
        .table-responsive th:nth-child(1),
        .table-responsive td:nth-child(1) {
            width: 10%;
        }

        /* ID */
        .table-responsive th:nth-child(2),
        .table-responsive td:nth-child(2) {
            width: 30%;
        }

        /* Tên danh mục */
        .table-responsive th:nth-child(3),
        .table-responsive td:nth-child(3) {
            width: 15%;
        }

        /* Số sản phẩm */
        .table-responsive th:nth-child(4),
        .table-responsive td:nth-child(4) {
            width: 25%;
        }

        /* Ngày tạo */
        .table-responsive th:nth-child(5),
        .table-responsive td:nth-child(5) {
            width: 20%;
        }

        /* Thao tác */

        /* Padding rộng để không gian thoáng hơn */
        .table-responsive th,
        .table-responsive td {
            padding: 1rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0">Danh sách tất cả danh mục sản phẩm</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm danh mục mới
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($categories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th class="text-start">Tên danh mục</th>
                                        <th class="text-center">Số sản phẩm</th>
                                        <th class="text-center">Ngày tạo</th>
                                        <th class="text-center">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $category)
                                        <tr>
                                            <td class="text-center">{{ $category->id }}</td>
                                            <td class="text-start"><strong>{{ $category->name }}</strong></td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ $category->products_count ?? 0 }}</span>
                                            </td>
                                            <td class="text-center">{{ $category->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.categories.show', $category) }}"
                                                        class="btn btn-sm btn-outline-info" title="Xem">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                                        class="btn btn-sm btn-outline-primary" title="Sửa">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Xóa"
                                                        onclick="confirmDelete({{ $category->id }}, '{{ $category->name }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $categories->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Chưa có danh mục nào</h5>
                            <p class="text-muted">Bắt đầu bằng cách thêm danh mục đầu tiên</p>
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Thêm danh mục
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Thống kê --}}
    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4>{{ $categories->total() }}</h4>
                        <p class="mb-0">Tổng danh mục</p>
                    </div>
                    <i class="fas fa-tags fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4>{{ $categories->where('products_count', '>', 0)->count() }}</h4>
                        <p class="mb-0">Danh mục có sản phẩm</p>
                    </div>
                    <i class="fas fa-box fa-2x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4>{{ $categories->where('products_count', 0)->count() }}</h4>
                        <p class="mb-0">Danh mục trống</p>
                    </div>
                    <i class="fas fa-folder-open fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function confirmDelete(categoryId, categoryName) {
            if (confirm(`Bạn có chắc chắn muốn xóa danh mục "${categoryName}"?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/categories/${categoryId}`;

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = '{{ csrf_token() }}';

                form.appendChild(methodInput);
                form.appendChild(tokenInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection
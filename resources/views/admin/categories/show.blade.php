@extends('layouts.admin')

@section('title', 'Chi tiết danh mục - Admin')
@section('page-title', 'Chi tiết danh mục')

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <strong>Thông tin danh mục</strong>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>ID:</strong> {{ $category->id }}
                </div>
                <div class="mb-2">
                    <strong>Tên:</strong> {{ $category->name }}
                </div>
                <div class="mb-2">
                    <strong>Số sản phẩm:</strong>
                    <span class="badge bg-success">{{ $category->products->count() }}</span>
                </div>
                <div class="mb-2">
                    <strong>Ngày tạo:</strong> {{ $category->created_at->format('d/m/Y H:i') }}
                </div>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit"></i> Sửa
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-chevron-left"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <strong>Sản phẩm thuộc danh mục</strong>
            </div>
            <div class="card-body">
                @if($category->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:80px">ID</th>
                                    <th>Tên sản phẩm</th>
                                    <th class="text-end" style="width:140px">Giá</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td class="text-end">{{ number_format($product->price ?? 0) }} đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-muted text-center">Không có sản phẩm nào thuộc danh mục này.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

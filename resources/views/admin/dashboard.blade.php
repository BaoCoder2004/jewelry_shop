@extends('layouts.admin')

@section('title', 'Admin Dashboard - GiayCaoGot')

@section('page-title', 'Dashboard')

@section('content')
        <div class="row">
            <div class="col-12">
                <p class="text-muted mb-4">Chào mừng {{ auth()->user()->name }} đến với trang quản trị</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $stats['total_users'] }}</h4>
                                <p class="mb-0">Tổng người dùng</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $stats['total_products'] }}</h4>
                                <p class="mb-0">Tổng sản phẩm</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-box fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $stats['total_categories'] }}</h4>
                                <p class="mb-0">Tổng danh mục</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tags fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $stats['total_orders'] }}</h4>
                                <p class="mb-0">Tổng đơn hàng</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-shopping-bag fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Status -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $stats['products_in_stock'] }}</h4>
                                <p class="mb-0">Còn hàng</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $stats['products_out_of_stock'] }}</h4>
                                <p class="mb-0">Hết hàng</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-box"></i> Sản phẩm gần đây</h5>
                    </div>
                    <div class="card-body">
                        @if($recentProducts->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentProducts as $product)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $product->name }}</h6>
                                            <small class="text-muted">{{ $product->category->name }}</small>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">{{ number_format($product->price) }} VNĐ</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Chưa có sản phẩm nào</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-users"></i> Người dùng gần đây</h5>
                    </div>
                    <div class="card-body">
                        @if($recentUsers->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentUsers as $user)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $user->name }}</h6>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'moderator' ? 'warning' : 'success') }} rounded-pill">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Chưa có người dùng nào</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-shopping-bag"></i> Đơn hàng gần đây</h5>
                    </div>
                    <div class="card-body">
                        @if($recentOrders->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentOrders as $order)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $order->order_number }}</h6>
                                            <small class="text-muted">{{ $order->user->name }}</small>
                                        </div>
                                        <span class="badge {{ $order->status_badge }} rounded-pill">{{ $order->status_text }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Chưa có đơn hàng nào</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-bolt"></i> Thao tác nhanh</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="{{ route('admin.products.create') }}" class="btn btn-primary w-100 mb-2">
                                    <i class="fas fa-plus"></i> Thêm sản phẩm
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.categories.create') }}" class="btn btn-success w-100 mb-2">
                                    <i class="fas fa-plus"></i> Thêm danh mục
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.orders.index') }}" class="btn btn-info w-100 mb-2">
                                    <i class="fas fa-shopping-bag"></i> Quản lý đơn hàng
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.statistics') }}" class="btn btn-warning w-100 mb-2">
                                    <i class="fas fa-chart-bar"></i> Xem thống kê
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

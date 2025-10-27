@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<style>
    /* Applied consistent professional styling from products page */
    :root {
        --primary-gold: #a16207;
        --accent-purple: #8b5cf6;
        --neutral-dark: #4b5563;
        --neutral-light: #fefce8;
        --white: #ffffff;
        --border-color: #d1d5db;
        --muted-bg: #f1f5f9;
    }

    body {
        font-family: 'Open Sans', sans-serif;
        line-height: 1.6;
        color: var(--neutral-dark);
        background: linear-gradient(135deg, var(--neutral-light) 0%, var(--white) 100%);
        min-height: 100vh;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
    }

    .page-header {
        background: linear-gradient(135deg, var(--neutral-light) 0%, var(--white) 100%);
        padding: 120px 0 60px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('/placeholder.svg?height=400&width=1200') center/cover;
        opacity: 0.1;
        z-index: 1;
    }

    .page-header .container {
        position: relative;
        z-index: 2;
    }

    .page-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        font-size: 3rem;
        color: var(--neutral-dark);
        margin-bottom: 1rem;
        letter-spacing: -1px;
    }

    .page-subtitle {
        font-size: 1.2rem;
        color: var(--neutral-dark);
        opacity: 0.8;
        margin-bottom: 0;
    }

    .order-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        margin-bottom: 2rem;
    }

    .order-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-gold), var(--accent-purple));
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .order-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        border-color: var(--primary-gold);
    }

    .order-card:hover::before {
        transform: scaleX(1);
    }

    .order-header {
        background: linear-gradient(135deg, var(--neutral-light) 0%, var(--white) 100%);
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .order-number {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1.3rem;
        color: var(--neutral-dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .order-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: rgba(251, 191, 36, 0.2);
        color: #92400e;
        border: 1px solid #fbbf24;
    }

    .status-processing {
        background: rgba(59, 130, 246, 0.2);
        color: #1e40af;
        border: 1px solid #3b82f6;
    }

    .status-shipped {
        background: rgba(139, 92, 246, 0.2);
        color: #6b21a8;
        border: 1px solid var(--accent-purple);
    }

    .status-delivered {
        background: rgba(16, 185, 129, 0.2);
        color: #065f46;
        border: 1px solid #10b981;
    }

    .status-cancelled {
        background: rgba(239, 68, 68, 0.2);
        color: #991b1b;
        border: 1px solid #ef4444;
    }

    .order-body {
        padding: 2rem;
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-gold), var(--accent-purple));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .info-content {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-family: 'Open Sans', sans-serif;
        font-size: 0.85rem;
        color: #718096;
        margin-bottom: 0.25rem;
    }

    .info-value {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        color: #2d3748;
    }

    .order-total {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1.4rem;
        color: var(--primary-gold);
    }

    .section-heading {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        color: var(--neutral-dark);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-heading i {
        color: var(--primary-gold);
    }

    .shipping-details {
        background: #f7fafc;
        padding: 1.5rem;
        border-radius: 12px;
        border-left: 4px solid var(--primary-gold);
        margin-bottom: 2rem;
    }

    .shipping-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .shipping-name {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        color: #2d3748;
    }

    .shipping-phone {
        font-family: 'Open Sans', sans-serif;
        color: #718096;
    }

    .shipping-address {
        font-family: 'Open Sans', sans-serif;
        color: #4a5568;
    }

    .products-list-professional {
        max-height: 350px;
        overflow-y: auto;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.3s ease;
    }

    .product-item:hover {
        background: var(--neutral-light);
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-image-container {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid var(--border-color);
    }

    .product-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-gold), var(--accent-purple));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .product-details {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .product-name {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        color: var(--neutral-dark);
        margin-bottom: 0.5rem;
    }

    .product-category {
        font-family: 'Open Sans', sans-serif;
        font-size: 0.85rem;
        color: #718096;
    }

    .product-pricing {
        text-align: right;
    }

    .price-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }

    .unit-price {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        color: #4a5568;
    }

    .quantity {
        font-family: 'Open Sans', sans-serif;
        color: #718096;
        font-size: 0.9rem;
    }

    .subtotal {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        color: var(--primary-gold);
    }

    .more-products {
        text-align: center;
        padding: 1rem;
        background: #edf2f7;
        border-radius: 12px;
        color: #718096;
        font-family: 'Open Sans', sans-serif;
    }

    .order-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .btn {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: var(--primary-gold);
        border: none;
        padding: 12px 24px;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary:hover {
        background: #92400e;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(161, 98, 7, 0.3);
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-gold);
        color: var(--primary-gold);
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: var(--primary-gold);
        border-color: var(--primary-gold);
        color: white;
        transform: translateY(-2px);
    }

    .btn-danger {
        background: #ef4444;
        border: none;
        padding: 10px 20px;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    .empty-state {
        background: var(--white);
        border-radius: 20px;
        padding: 4rem 2rem;
        text-align: center;
        border: 1px solid var(--border-color);
    }

    .empty-state i {
        color: var(--primary-gold);
    }

    .empty-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 2rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    .empty-subtitle {
        font-family: 'Open Sans', sans-serif;
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 2rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .empty-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .alert {
        border: none;
        border-radius: 15px;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .alert-danger {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 2.5rem;
        }
        
        .order-info-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .shipping-row {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .product-details {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .order-actions {
            flex-direction: column;
            gap: 1rem;
        }
        
        .empty-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .order-card {
            margin-bottom: 1.5rem;
        }
    }
</style>

<!-- Added Google Fonts for professional typography -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Created elegant page header section matching products page -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="page-title">
                    <i class="fas fa-shopping-bag me-3" style="color: var(--primary-gold);"></i>
                    Đơn Hàng Của Tôi
                </h1>
                <p class="page-subtitle">Theo dõi và quản lý tất cả đơn hàng trang sức của bạn</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <div class="col-12">
            <!-- Enhanced alert styling to match products page -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($orders->count() > 0)
                <div class="row">
                    @foreach($orders as $order)
                        <div class="col-lg-6 mb-4">
                            <!-- Professional order card design matching products page style -->
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-number">
                                        <i class="fas fa-receipt"></i>
                                        <span>{{ $order->order_number }}</span>
                                    </div>
                                    <span class="order-status status-{{ $order->status }}">
                                        {{ $order->status_text }}
                                    </span>
                                </div>
                                
                                <div class="order-body">
                                    <!-- Enhanced order info layout -->
                                    <div class="order-info-grid">
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-calendar"></i>
                                            </div>
                                            <div class="info-content">
                                                <span class="info-label">Ngày đặt</span>
                                                <span class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                                            </div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-icon">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <div class="info-content">
                                                <span class="info-label">Tổng tiền</span>
                                                <span class="info-value order-total">{{ number_format($order->total_amount) }} VNĐ</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Professional shipping info design -->
                                    <div class="shipping-section">
                                        <h6 class="section-heading">
                                            <i class="fas fa-shipping-fast"></i> 
                                            Thông tin giao hàng
                                        </h6>
                                        <div class="shipping-details">
                                            <div class="shipping-row">
                                                <div class="shipping-name">{{ $order->shipping_name }}</div>
                                                <div class="shipping-phone">{{ $order->shipping_phone }}</div>
                                            </div>
                                            <div class="shipping-address">{{ $order->shipping_address }}</div>
                                        </div>
                                    </div>

                                    <!-- Enhanced product list design -->
                                    <div class="products-section">
                                        <h6 class="section-heading">
                                            <i class="fas fa-gem"></i> 
                                            Sản phẩm đã đặt
                                        </h6>
                                        <div class="products-list-professional">
                                            @foreach($order->orderItems->take(3) as $item)
                                                <div class="product-item">
                                                    <div class="product-image-container">
                                                        @if($item->product->image)
                                                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                                 alt="{{ $item->product->name }}"
                                                                 class="product-image">
                                                        @else
                                                            <div class="product-placeholder">
                                                                <i class="fas fa-gem"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="product-details">
                                                        <div class="product-info">
                                                            <div class="product-name">{{ $item->product->name }}</div>
                                                            <div class="product-category">
                                                                <i class="fas fa-tag"></i> 
                                                                {{ $item->product->category->name }}
                                                            </div>
                                                        </div>
                                                        <div class="product-pricing">
                                                            <div class="price-row">
                                                                <span class="unit-price">{{ number_format($item->price) }} VNĐ</span>
                                                                <span class="quantity">x{{ $item->quantity }}</span>
                                                            </div>
                                                            <div class="subtotal">{{ number_format($item->subtotal) }} VNĐ</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            @if($order->orderItems->count() > 3)
                                                <div class="more-products">
                                                    <i class="fas fa-ellipsis-h"></i> 
                                                    Và {{ $order->orderItems->count() - 3 }} sản phẩm khác
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Professional action buttons -->
                                    <div class="order-actions">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i> Xem chi tiết
                                        </a>
                                        @if($order->status === 'pending')
                                            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                                    <i class="fas fa-times"></i> Hủy đơn
                                                </button>
                                            </form>
                                        @else
                                            <span class="order-status status-{{ $order->status }}">
                                                <i class="fas fa-{{ $order->status === 'delivered' ? 'check' : 'clock' }}"></i>
                                                {{ $order->status === 'delivered' ? 'Đã giao hàng' : 'Đang xử lý' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Professional pagination -->
                @if($orders->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $orders->links() }}
                    </div>
                @endif
            @else
                <!-- Enhanced empty state design matching products page -->
                <div class="empty-state">
                    <i class="fas fa-gem" style="font-size: 4rem;"></i>
                    <h3 class="empty-title">Chưa có đơn hàng nào</h3>
                    <p class="empty-subtitle">Khám phá bộ sưu tập trang sức đẳng cấp và tạo đơn hàng đầu tiên của bạn!</p>
                    <div class="empty-actions">
                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                            <i class="fas fa-gem"></i> Khám phá ngay
                        </a>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-shopping-cart"></i> Xem giỏ hàng
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

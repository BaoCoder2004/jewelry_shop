@extends('layouts.app')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<style>
    :root{
        --primary-gold:#a16207;
        --accent-purple:#8b5cf6;
        --neutral-dark:#334155;
        --neutral-light:#fefce8;
        --muted:#64748b;
        --border:#e5e7eb;
        --white:#fff;
    }

    body {
        background: linear-gradient(135deg, var(--neutral-light) 0%, var(--white) 100%);
    }

    .page-header {
        background: linear-gradient(135deg, var(--neutral-light) 0%, var(--white) 100%);
        padding: 96px 0 40px;
        margin-bottom: 20px;
    }
    .page-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        font-size: 2.4rem;
        color: var(--neutral-dark);
    }
    .page-subtitle {
        color: var(--muted);
    }

    .search-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 8px 22px rgba(2,6,23,.08);
    }
    .form-control, .form-select {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 10px 12px;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 .2rem rgba(161,98,7,.18);
    }
    .btn-primary {
        background: var(--primary-gold);
        border: none;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 700;
    }
    .btn-primary:hover {
        background: #92400e;
    }

    .p-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        background: linear-gradient(#fff,#fff) padding-box,
                    linear-gradient(135deg, var(--primary-gold), var(--accent-purple)) border-box;
        border: 1px solid transparent;
        border-radius: 16px;
        box-shadow: 0 8px 22px rgba(2,6,23,.07);
        transition: transform .25s, box-shadow .25s;
    }
    .p-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(2,6,23,.12);
    }

    .p-media {
        position: relative;
        height: 210px;
        overflow: hidden;
        border-radius: 14px 14px 0 0;
    }
    .p-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s;
    }
    .p-card:hover .p-media img {
        transform: scale(1.06);
    }

    .badge-chip {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        color: #fff;
        background: rgba(139,92,246,.92);
    }
    .badge-stock {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        color: #fff;
        background: rgba(16,185,129,.92);
    }
    .badge-stock.oos {
        background: rgba(239,68,68,.92);
    }

    .p-body {
        padding: 14px 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1 1 auto;
        min-height: 220px;
    }
    .p-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--neutral-dark);
        margin: 0;
        flex: 1 1 auto;
    }
    .p-desc {
        color: #6b7280;
        font-size: .92rem;
        margin: 0;
    }

    .clamp-2, .clamp-3 {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .clamp-2 {
        -webkit-line-clamp: 2;
        min-height: 2.6em;
        line-height: 1.3;
    }
    .clamp-3 {
        -webkit-line-clamp: 3;
        min-height: 3.9em;
        line-height: 1.3;
    }

    .p-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2px;
    }
    .p-price {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: 1.15rem;
        color: var(--primary-gold);
    }
    .p-qty {
        color: #64748b;
        font-size: .9rem;
    }

    .p-actions {
        margin-top: auto;
        display: flex;
        gap: 10px;
    }
    .p-actions .btn {
        border-radius: 10px;
        font-weight: 700;
        min-height: 42px;
    }
    .flex-fill {
        flex: 1 1 0;
    }
    .btn-outline-secondary {
        border: 2px solid var(--border);
        color: var(--neutral-dark);
    }
    .btn-outline-secondary:hover {
        background: #f8fafc;
    }
    .p-actions .btn-outline-secondary {
        transition: color 0.2s, border-color 0.2s, background-color 0.2s;
    }
    .p-actions .btn-outline-secondary:hover {
        color: var(--neutral-dark) !important;
        border-color: var(--neutral-dark) !important;
        background-color: transparent !important;
    }

    .empty-state {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 3rem 2rem;
        text-align: center;
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="page-title">
                    <i class="fas fa-gem me-2" style="color:var(--primary-gold)"></i>
                    Bộ Sưu Tập Trang Sức
                </h1>
                <p class="page-subtitle">Thiết kế tinh xảo. Giá hợp lý.</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="row g-4 align-items-stretch">
                @forelse($products as $product)
                    <div class="col-md-6 col-lg-4 col-xl-3 d-flex">
                        <div class="p-card w-100">
                            <div class="p-media">
                                <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/600x400?text=Jewelry' }}" alt="{{ $product->name }}">
                                <span class="badge-chip">
                                    <i class="fas fa-tag me-1"></i>
                                    {{ $product->category->name ?? 'Chưa phân loại' }}
                                </span>
                                <span class="badge-stock {{ ($product->quantity ?? 0) <= 0 ? 'oos' : '' }}">
                                    <i class="fas fa-box me-1"></i>
                                    {{ ($product->quantity ?? 0) > 0 ? 'Còn hàng' : 'Hết hàng' }}
                                </span>
                            </div>
                            <div class="p-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="p-title clamp-2 mb-0" title="{{ $product->name }}">
                                        {{ $product->name }}
                                    </h5>
                                    @auth
                                        <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                                            @csrf
                                            @php $isFav = auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                                            <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" style="font-size: 1.25rem; color: {{ $isFav ? 'red' : '#ccc' }};">
                                                <i class="{{ $isFav ? 'fas' : 'far' }} fa-heart"></i>
                                            </button>
                                        </form>
                                    @endauth
                                </div>
                                <p class="p-desc clamp-3">
                                    {{ Str::limit($product->description ?? '', 160) }}
                                </p>
                                <div class="p-meta">
                                    <div class="p-price">
                                        {{ number_format($product->price, 0, ',', '.') }} VNĐ
                                    </div>
                                    <div class="p-qty">
                                        <i class="fas fa-boxes me-1"></i>
                                        {{ $product->quantity ?? 0 }} sp
                                    </div>
                                </div>
                                <div class="p-actions">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary flex-fill">
                                        <i class="fas fa-eye me-2"></i>Xem chi tiết
                                    </a>
                                    @auth
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-fill">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary w-100" {{ ($product->quantity ?? 0) <= 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ
                                            </button>
                                        </form>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-gem" style="font-size:3rem;color:var(--primary-gold)"></i>
                            <h4 class="mt-3 mb-2">Không tìm thấy sản phẩm</h4>
                            <p class="text-muted mb-3">Thử từ khóa khác hoặc chọn danh mục khác.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fas fa-rotate-right me-2"></i>Xem tất cả
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
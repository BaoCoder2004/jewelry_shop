@extends('layouts.app')

@section('title', $product->name . ' - Jewelry Shop')

@section('content')
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Sản phẩm</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded shadow"
                                alt="{{ $product->name }}" style="max-height: 500px; object-fit: cover; width: 100%;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                style="height: 500px;">
                                <i class="fas fa-image" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <h1 class="card-title mb-3">{{ $product->name }}</h1>

                        <div class="mb-3">
                            <span class="badge bg-info fs-6">
                                <i class="fas fa-tag"></i> {{ $product->category->name }}
                            </span>
                            <span class="badge bg-{{ $product->quantity > 0 ? 'success' : 'danger' }} fs-6 ms-2">
                                <i class="fas fa-box"></i> {{ $product->quantity > 0 ? 'Còn hàng' : 'Hết hàng' }}
                            </span>
                        </div>

                        <div class="mb-4">
                            <h2 class="text-primary fw-bold">{{ number_format($product->price, 0, ',', '.') }} VNĐ</h2>
                            <small class="text-muted">Giá đã bao gồm thuế VAT</small>
                        </div>

                        @if($product->description)
                            <div class="mb-4">
                                <h5><i class="fas fa-info-circle text-info"></i> Mô tả sản phẩm:</h5>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0">{{ $product->description }}</p>
                                </div>
                            </div>
                        @endif

                        @if($product->features)
                            <div class="mb-4">
                                <h5><i class="fas fa-star text-warning"></i> Đặc điểm nổi bật:</h5>
                                <div class="bg-light p-3 rounded">
                                    <ul class="list-unstyled mb-0">
                                        @foreach(json_decode($product->features, true) ?? [] as $feature)
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>{{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <div class="mt-auto">
                            @if($product->quantity > 0)
                                @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="input-group mb-3">
                                            <input type="number" name="quantity" value="1" min="1"
                                                max="{{ $product->quantity }}" class="form-control" required>
                                            <button class="btn btn-primary" type="submit">
                                                <i class="fas fa-shopping-cart me-1"></i> Thêm vào giỏ hàng
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-3">
                                        <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập để mua hàng
                                    </a>
                                @endauth
                            @else
                                <button class="btn btn-secondary w-100 mb-3" disabled>
                                    <i class="fas fa-times me-1"></i> Hết hàng
                                </button>
                            @endif

                            @if(auth()->check() && method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin())
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning flex-grow-1">
                                        <i class="fas fa-edit me-1"></i> Chỉnh sửa
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                        class="flex-grow-1" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-trash me-1"></i> Xóa
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-3">
                    <i class="fas fa-comments text-warning"></i> Đánh giá sản phẩm
                </h3>
            </div>

            <!-- Gửi đánh giá mới -->
            <div class="col-lg-6 mb-4">
                @auth
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <form method="post" action="{{ route('reviews.store', $product) }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Đánh giá</label>
                                    <select name="rating" class="form-select" required>
                                        @for($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}">{{ $i }} ★</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nhận xét</label>
                                    <textarea name="comment" rows="3" class="form-control" placeholder="Cảm nhận của bạn..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-paper-plane me-1"></i> Gửi đánh giá
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        Vui lòng <a href="{{ route('login') }}">đăng nhập</a> để viết đánh giá.
                    </div>
                @endauth
            </div>

            <!-- Danh sách đánh giá -->
            <div class="col-lg-6 mb-4">
                @php
                    $approvedReviews = \App\Models\Review::with('user')
                        ->where('product_id', $product->id)
                        ->where('status', 'approved')
                        ->latest()->get();
                    $avg = $approvedReviews->avg('rating');
                @endphp

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Đánh giá từ người mua</h5>
                        <p class="mb-3">
                            <strong>Trung bình:</strong> {{ $approvedReviews->count() ? number_format($avg, 1) : 0 }}/5
                            @if($approvedReviews->count())
                                <small class="text-muted">({{ $approvedReviews->count() }} đánh giá)</small>
                            @endif
                        </p>

                        @forelse($approvedReviews as $rv)
                            <div class="border rounded p-2 mb-2">
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-user-circle"></i> {{ $rv->user->name ?? 'Người dùng' }}</span>
                                    <span class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $rv->rating ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                        <small class="text-muted ms-2">{{ $rv->created_at->format('d/m/Y') }}</small>
                                    </span>
                                </div>

                                @if($rv->comment)
                                    <div class="mt-2">{{ $rv->comment }}</div>
                                @endif

                                @if(auth()->check() && $rv->user_id === auth()->id())
                                    <div class="d-flex gap-2 mt-2">
                                        {{-- Sửa --}}
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                                            data-bs-target="#edit-review-{{ $rv->id }}">
                                            <i class="fas fa-edit"></i> Sửa
                                        </button>

                                        {{-- Xoá --}}
                                        <form action="{{ route('reviews.destroy', $rv) }}" method="POST" onsubmit="return confirm('Xoá đánh giá này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i> Xoá
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Form sửa (collapse) --}}
                                    <div class="collapse mt-3" id="edit-review-{{ $rv->id }}">
                                        <form action="{{ route('reviews.update', $rv) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-2">
                                                <select name="rating" class="form-select">
                                                    @for($i = 5; $i >= 1; $i--)
                                                        <option value="{{ $i }}" {{ $rv->rating == $i ? 'selected' : '' }}>
                                                            {{ $i }} ★
                                                        </option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <textarea name="comment" rows="2" class="form-control">{{ $rv->comment }}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-save"></i> Cập nhật
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted mb-0">Chưa có đánh giá.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">
                    <i class="fas fa-star text-warning"></i> Sản phẩm liên quan
                </h3>
            </div>
            @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
                @foreach($relatedProducts as $relatedProduct)
                    <div class="col-6 col-md-4 col-lg-2 mb-4">
                        <div class="card h-100 shadow-sm product-card">
                            <div class="card-img-top-container" style="height: 150px; overflow: hidden;">
                                @if($relatedProduct->image)
                                    <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top"
                                        alt="{{ $relatedProduct->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div class="bg-secondary d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title mb-2 text-truncate">{{ $relatedProduct->name }}</h6>
                                <p class="card-text text-primary fw-bold mb-3">
                                    {{ number_format($relatedProduct->price, 0, ',', '.') }} VNĐ
                                </p>
                                <a href="{{ route('products.show', $relatedProduct) }}"
                                   class="btn btn-outline-primary mt-auto w-100">
                                    <i class="fas fa-eye me-1"></i> Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted">Hiện chưa có sản phẩm liên quan.</p>
            @endif
        </div>
    </div>

    <style>
        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .card-img-top-container img {
            transition: transform 0.3s;
        }
        .product-card:hover .card-img-top-container img {
            transform: scale(1.05);
        }
        .badge {
            font-size: 0.875rem;
        }
        .card {
            border: none;
            border-radius: 10px;
        }
        .btn {
            border-radius: 8px;
        }
    </style>
@endsection

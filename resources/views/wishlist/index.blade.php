@extends('layouts.app')
@section('title', 'Yêu thích')
@section('content')
<div class="container py-4">
    <h3 class="mb-3">Danh sách yêu thích</h3>
    @if($items->isEmpty())
        <p>Chưa có sản phẩm nào.</p>
    @else
    <div class="row">
        @foreach($items as $it)
        @php $p = $it->product; @endphp
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                @if(!empty($p->image_url))
                    <img class="card-img-top" src="{{ $p->image_url }}" alt="{{ $p->name }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h6 class="mb-2">
                        <a href="{{ route('products.show', $p) }}">{{ $p->name }}</a>
                    </h6>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">{{ number_format($p->price,0,',','.') }}₫</span>
                        <form method="POST" action="{{ route('wishlist.toggle', $p) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-heart-broken"></i> Bỏ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

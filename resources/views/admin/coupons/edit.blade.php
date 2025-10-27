@extends('layouts.admin')
@section('title', 'Sửa mã khuyến mãi')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Sửa mã khuyến mại</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Lỗi!</strong> Vui lòng kiểm tra lại các trường.<br><br>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.coupons._form', ['coupon' => $coupon])
    </form>
</div>
@endsection

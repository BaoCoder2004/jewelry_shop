@extends('layouts.app')

@section('title', 'Hồ sơ của tôi')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0"><i class="fas fa-user-circle me-2"></i>Hồ sơ của tôi</h4>
        </div>
        <div class="card-body">
          {{-- Hiển thị thông báo thành công hoặc lỗi --}}
          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mb-3">
              <label for="name" class="form-label">Họ và tên</label>
              <input id="name" type="text" name="name" 
                     class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', auth()->user()->name) }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Email (không cho sửa) --}}
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" type="email" name="email" class="form-control" 
                value="{{ auth()->user()->email }}" readonly>
            </div>

            {{-- Địa chỉ --}}
            <div class="mb-3">
              <label for="address" class="form-label">Địa chỉ</label>
              <textarea id="address" name="address" rows="2"
                        class="form-control @error('address') is-invalid @enderror"
              >{{ old('address', auth()->user()->address) }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Số điện thoại --}}
            <div class="mb-3">
              <label for="phone" class="form-label">Số điện thoại</label>
              <input id="phone" type="text" name="phone"
                     class="form-control @error('phone') is-invalid @enderror"
                     value="{{ old('phone', auth()->user()->phone) }}">
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Mật khẩu mới --}}
            <hr>
            <h6>Đổi mật khẩu</h6>
            <div class="mb-3">
              <label for="password" class="form-label">Mật khẩu mới</label>
              <input id="password" type="password" name="password"
                     class="form-control @error('password') is-invalid @enderror">
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="password_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
              <input id="password_confirmation" type="password" name="password_confirmation"
                     class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">
              Lưu thay đổi
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

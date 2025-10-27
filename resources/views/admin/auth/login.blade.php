@extends('layouts.admin')

@section('title','Đăng nhập Admin')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white text-center">
          <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i> Đăng nhập Admin</h5>
        </div>
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
          @endif
          <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
              <label class="form-label">Mật khẩu</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember">
              <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
            </div>
            <button class="btn btn-dark w-100" type="submit">
              <i class="fas fa-sign-in-alt me-2"></i> Đăng nhập
            </button>
          </form>
        </div>
      </div>
      <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="text-decoration-none">← Về trang chủ</a>
      </div>
    </div>
  </div>
</div>
@endsection

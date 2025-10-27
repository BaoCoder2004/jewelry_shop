@extends('layouts.admin')
@section('title','Thêm danh mục')

@section('content')
<div class="container py-3">
  <div class="card">
    <div class="card-header"><strong>Thêm danh mục</strong></div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Tên danh mục</label>
          <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
          @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Hủy</a>
          <button class="btn btn-primary" type="submit">Tạo</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

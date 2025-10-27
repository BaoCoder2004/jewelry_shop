@extends('layouts.admin')

@section('title', 'Chỉnh sửa người dùng - Admin')
@section('page-title', 'Chỉnh sửa người dùng')

@section('content')
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<form method="POST" action="{{ route('admin.users.update', $user->id) }}">
					@csrf
					@method('PUT')
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Tên</label>
							<input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
							@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Email</label>
							<input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
							@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
							<input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
							@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Nhập lại mật khẩu</label>
							<input type="password" class="form-control" name="password_confirmation">
						</div>
					</div>

					<div class="mb-3">
						<label class="form-label">Vai trò</label>
						<select class="form-select @error('role') is-invalid @enderror" name="role" required>
							<option value="user" {{ old('role', $user->role)=='user'?'selected':'' }}>User</option>
							<option value="moderator" {{ old('role', $user->role)=='moderator'?'selected':'' }}>Moderator</option>
							<option value="admin" {{ old('role', $user->role)=='admin'?'selected':'' }}>Admin</option>
						</select>
						@error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
					</div>

					<div class="d-flex justify-content-end gap-2">
						<a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Hủy</a>
						<button type="submit" class="btn btn-primary">Cập nhật</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection

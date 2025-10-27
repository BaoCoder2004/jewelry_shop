@extends('layouts.app')

@section('title', 'Xác thực email')

@section('content')
	<div class="container py-5">
		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="card">
					<div class="card-header">Xác thực email</div>
					<div class="card-body">
						@if (session('status') == 'verification-link-sent')
							<div class="alert alert-success" role="alert">
								Một liên kết xác thực mới đã được gửi đến email của bạn.
							</div>
						@endif

						<p>Vui lòng kiểm tra email và nhấp vào liên kết xác thực để tiếp tục.</p>
						<p>Nếu bạn không nhận được email, nhấn nút bên dưới để gửi lại.</p>

						<form method="POST" action="{{ route('verification.send') }}">
							@csrf
							<button type="submit" class="btn btn-primary">Gửi lại email xác thực</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
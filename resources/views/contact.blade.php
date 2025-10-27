@extends('layouts.app')

@section('title', 'Liên hệ - Jewelry Shop')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-10 bg-white rounded-4 shadow-sm p-5 d-flex flex-wrap align-items-start justify-content-between" style="background: #fdf9f6;">

            <!-- Left side: Contact info -->
            <div class="col-lg-6 mb-4 pe-lg-5">
                <h2 class="fw-bold" style="color: #7c3a1d;">Liên hệ với chúng tôi</h2>
                <p class="text-muted">Chúng tôi rất mong nhận được phản hồi từ bạn!</p>
                <p class="text-muted">Nếu bạn có bất kỳ thắc mắc nào hoặc chỉ muốn nói lời chào, vui lòng sử dụng mẫu liên hệ!</p>

                <div class="mt-4">
                    <p class="mb-1"><i class="fas fa-envelope me-2"></i><a href="mailto:support@jewelryshop.vn">support@jewelryshop.vn</a></p>
                    <p><i class="fas fa-phone-alt me-2 text-success"></i>Điện thoại: (028) 1234 5678</p>
                    <p><i class="fas fa-map-marker-alt me-2 text-danger"></i>123 Đường ABC, Quận X, TP.HN</p>

                    <h5 class="mt-4 fw-semibold">Giờ mở cửa</h5>
                    <ul class="list-unstyled text-muted">
                        <li>Thứ Hai - Thứ Sáu: 9:00 - 18:00</li>
                        <li>Thứ Bảy: 9:00 - 17:00</li>
                        <li>Chủ Nhật: Đóng cửa</li>
                    </ul>

                    <div class="mt-3">
                        <a href="#" class="me-2 text-dark"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-2 text-dark"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-2 text-dark"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="me-2 text-dark"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>

            <!-- Right side: Contact form -->
            <div class="col-lg-6">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và tên</label>
                        <input type="text" class="form-control border-dark rounded-0" id="name" name="name" required placeholder="Nhập họ và tên">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control border-dark rounded-0" id="email" name="email" required placeholder="Nhập địa chỉ email">
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Chủ đề</label>
                        <input type="text" class="form-control border-dark rounded-0" id="subject" name="subject" required placeholder="Chủ đề liên hệ">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Nội dung</label>
                        <textarea class="form-control border-dark rounded-0" id="message" name="message" rows="4" required placeholder="Viết nội dung liên hệ..."></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn" style="background-color: #7c3a1d; color: white; padding: 6px 25px;">
                            Gửi liên hệ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

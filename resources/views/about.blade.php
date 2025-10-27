@extends('layouts.app')

@section('title', 'Giới thiệu về Jewelry Shop')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4 text-primary">Về Chúng Tôi</h1>
            <p class="lead">
                Jewelry Shop là thương hiệu trang sức uy tín với hơn 10 năm kinh nghiệm trong ngành.
                Chúng tôi cam kết mang đến cho khách hàng những sản phẩm chất lượng, thiết kế tinh xảo và dịch vụ hoàn hảo.
            </p>
            <p>
                Với sứ mệnh tôn vinh vẻ đẹp và cá tính của mỗi khách hàng, chúng tôi liên tục sáng tạo,
                cập nhật xu hướng mới và áp dụng công nghệ chế tác hiện đại.
            </p>

            <h3 class="mt-5 fw-bold">Giá trị cốt lõi</h3>
            <div class="row mt-4">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center shadow-sm border-0">
                        <div class="card-body">
                            <div class="text-warning mb-3">
                                <i class="fas fa-gem fa-2x"></i>
                            </div>
                            <h6 class="fw-bold">Chất lượng hoàn hảo</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center shadow-sm border-0">
                        <div class="card-body">
                            <div class="text-success mb-3">
                                <i class="fas fa-handshake fa-2x"></i>
                            </div>
                            <h6 class="fw-bold">Uy tín & tận tâm</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center shadow-sm border-0">
                        <div class="card-body">
                            <div class="text-info mb-3">
                                <i class="fas fa-shipping-fast fa-2x"></i>
                            </div>
                            <h6 class="fw-bold">Giao hàng nhanh chóng</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 text-center shadow-sm border-0">
                        <div class="card-body">
                            <div class="text-primary mb-3">
                                <i class="fas fa-award fa-2x"></i>
                            </div>
                            <h6 class="fw-bold">Thiết kế độc đáo</h6>
                        </div>
                    </div>
                </div>
            </div>

            <p class="mt-4">
                Hãy trải nghiệm sự khác biệt tại Jewelry Shop và khám phá bộ sưu tập mới nhất ngay hôm nay!
            </p>
        </div>
    </div>
</div>
@endsection

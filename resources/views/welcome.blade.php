<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Fixed spelling and improved title -->
    <title>Jewelry Shop - Trang Sức Cao Cấp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Added professional Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Complete redesign with professional styling */
        :root {
            --primary-gold: #a16207;
            --accent-purple: #8b5cf6;
            --neutral-dark: #4b5563;
            --neutral-light: #fefce8;
            --white: #ffffff;
            --border-color: #d1d5db;
            --muted-bg: #f1f5f9;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: var(--neutral-dark);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--primary-gold) !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--neutral-dark) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-gold) !important;
            transform: translateY(-1px);
        }

        /* Elegant Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--neutral-light) 0%, var(--white) 100%);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/placeholder.svg?height=800&width=1200') center/cover;
            opacity: 0.1;
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 3.5rem;
            color: var(--neutral-dark);
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--neutral-dark);
            margin-bottom: 2rem;
            opacity: 0.8;
        }

        .btn-primary-custom {
            background: var(--primary-gold);
            border: none;
            padding: 15px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary-custom:hover {
            background: #92400e;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(161, 98, 7, 0.3);
        }

        /* Premium Feature Cards */
        .features-section {
            padding: 100px 0;
            background: var(--white);
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 2.5rem;
            color: var(--neutral-dark);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--neutral-dark);
            opacity: 0.7;
            margin-bottom: 4rem;
        }

        .feature-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 3rem 2rem;
            height: 100%;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), var(--accent-purple));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-gold);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-gold), var(--accent-purple));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            color: white;
            font-size: 2rem;
        }

        .feature-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--neutral-dark);
        }

        .feature-text {
            color: var(--neutral-dark);
            opacity: 0.8;
            line-height: 1.7;
        }

        /* Sophisticated Footer */
        .footer {
            background: var(--neutral-dark);
            color: var(--white);
            padding: 80px 0 30px;
            position: relative;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
        }

        .footer h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
            transition: color 0.3s ease;
        }

        .footer .text-muted:hover {
            color: var(--primary-gold) !important;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: var(--white);
            transition: all 0.3s ease;
            margin-right: 1rem;
        }

        .social-links a:hover {
            background: var(--primary-gold);
            transform: translateY(-3px);
            color: var(--white);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .feature-card {
                padding: 2rem 1.5rem;
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Professional Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <!-- Fixed spelling and improved branding -->
                <i class="fas fa-gem me-2"></i>Jewelry Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Bộ sưu tập</a>
                    </li>
                    <!-- Added more professional navigation items -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">Về chúng tôi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Liên hệ</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Quản trị</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile') }}">Hồ sơ</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Đăng ký</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Elegant Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 hero-content">
                    <!-- Improved hero content with professional messaging -->
                    <h1 class="hero-title">Trang Sức Cao Cấp<br>Cho Phong Cách Đẳng Cấp</h1>
                    <p class="hero-subtitle">Khám phá bộ sưu tập trang sức tinh tế được chế tác thủ công với chất lượng vượt trội và thiết kế độc đáo</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary-custom text-light">
                        <i class="fas fa-gem me-2"></i>Khám phá bộ sưu tập
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="section-title">Tại sao chọn Jewelry Shop?</h2>
                    <p class="section-subtitle">Chúng tôi cam kết mang đến trải nghiệm mua sắm trang sức đẳng cấp nhất</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card text-center">
                        <!-- Enhanced feature cards with better icons and content -->
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h5 class="feature-title">Chất lượng được chứng nhận</h5>
                        <p class="feature-text">Mỗi sản phẩm đều được kiểm định chất lượng nghiêm ngặt và có giấy chứng nhận từ các tổ chức uy tín quốc tế.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h5 class="feature-title">Chế tác thủ công</h5>
                        <p class="feature-text">Được chế tác bởi những nghệ nhân lành nghề với kỹ thuật truyền thống kết hợp công nghệ hiện đại.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5 class="feature-title">Bảo hành trọn đời</h5>
                        <p class="feature-text">Chính sách bảo hành trọn đời và dịch vụ chăm sóc khách hàng 24/7 để đảm bảo sự hài lòng tuyệt đối.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sophisticated Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <!-- Enhanced footer with better branding -->
                    <h5><i class="fas fa-gem me-2"></i>Jewelry Shop</h5>
                    <p class="text-muted">Điểm đến tin cậy cho những ai yêu thích trang sức cao cấp và phong cách sống đẳng cấp.</p>
                    <div class="social-links mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Sản phẩm</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Nhẫn</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Dây chuyền</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Bông tai</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Vòng tay</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Dịch vụ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Thiết kế riêng</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Sửa chữa</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Định giá</a></li>
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Bảo hành</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Liên hệ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 text-muted"><i class="fas fa-map-marker-alt me-2"></i>123 Đường ABC, Quận X, TP.HN</li>
                        <li class="mb-2 text-muted"><i class="fas fa-phone me-2"></i>(028) 1234 5678</li>
                        <li class="mb-2 text-muted"><i class="fas fa-envelope me-2"></i>info@jewelryshop.vn</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-muted mb-0">&copy; 2025 Jewelry Shop. Tất cả quyền được bảo lưu.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

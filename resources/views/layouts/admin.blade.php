<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Jewelry Shop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            position: fixed; top:0; left:0; height:100vh; width:250px;
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            color:#fff; z-index:1000; transition:all .3s ease; box-shadow:2px 0 10px rgba(0,0,0,.1); overflow-y:auto;
        }
        .sidebar-header{ padding:20px; border-bottom:1px solid rgba(255,255,255,.1); text-align:center; }
        .sidebar-brand{ color:#fff; text-decoration:none; font-size:1.5rem; font-weight:bold; }
        .sidebar-nav{ padding:20px 0; }
        .nav-item{ margin-bottom:5px; }
        .nav-link{ color:rgba(255,255,255,.8); padding:12px 20px; display:flex; align-items:center; text-decoration:none; transition:all .3s ease; border-left:3px solid transparent; }
        .nav-link:hover{ color:#fff; background-color:rgba(255,255,255,.1); border-left-color:#fff; }
        .nav-link.active{ color:#fff; background-color:rgba(255,255,255,.2); border-left-color:#fff; }
        .nav-link i{ width:20px; margin-right:10px; }
        .main-content{ margin-left:250px; min-height:100vh; transition:all .3s ease; }
        .top-navbar{ background:#fff; box-shadow:0 2px 10px rgba(0,0,0,.1); padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
        .page-title{ margin:0; font-size:1.5rem; font-weight:600; color:#333; }
        .user-dropdown{ position:relative; }
        .user-dropdown-toggle{ background:none; border:none; color:#333; display:flex; align-items:center; padding:8px 15px; border-radius:5px; transition:all .3s ease; }
        .user-dropdown-toggle:hover{ background-color:#f8f9fa; }
        .user-dropdown-menu{ position:absolute; right:0; top:100%; background:#fff; border:1px solid #ddd; border-radius:5px; box-shadow:0 5px 15px rgba(0,0,0,.1); min-width:200px; z-index:1000; }
        .user-dropdown-item{ display:block; padding:10px 15px; color:#333; text-decoration:none; transition:background-color .3s ease; }
        .user-dropdown-item:hover{ background-color:#f8f9fa; text-decoration:none; }
        .content-wrapper{ padding:30px; }
        @media (max-width:768px){
            .sidebar{ transform:translateX(-100%); }
            .sidebar.show{ transform:translateX(0); }
            .main-content{ margin-left:0; }
            .sidebar-toggle{ display:block; }
        }
        .sidebar-toggle{ display:none; background:none; border:none; font-size:1.5rem; color:#333; }
    </style>
    @yield('styles')
</head>
<body>
@php($admin = auth('admin')->user())
@php($isAdminAuthed = auth('admin')->check())

    <!-- Sidebar -->
    <div class="sidebar" @unless($isAdminAuthed) style="display:none" @endunless>
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">Jewelry Shop</a>
        </div>

        @if($isAdminAuthed)
        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i><span>Quản lý sản phẩm</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i><span>Quản lý danh mục</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i><span>Quản lý người dùng</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag"></i><span>Quản lý đơn hàng</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="fas fa-credit-card"></i><span>Quản lý thanh toán</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.coupons.index') }}" class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                    <i class="fas fa-percent"></i><span>Quản lý khuyến mãi</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="fas fa-star-half-alt"></i><span>Quản lý đánh giá</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.statistics') }}" class="nav-link {{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i><span>Thống kê</span>
                </a>
            </div>
            @if (Route::has('admin.settings'))
            <div class="nav-item">
                <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i><span>Cài đặt</span>
                </a>
            </div>
            @endif
        </nav>
        @endif
    </div>

    <!-- Main Content -->
    <div class="main-content" style="{{ $isAdminAuthed ? '' : 'margin-left:0' }}">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle me-3" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            </div>

            @if($isAdminAuthed)
            <div class="user-dropdown">
                <button class="user-dropdown-toggle" onclick="toggleUserDropdown()">
                    <i class="fas fa-user-circle me-2"></i>
                    {{ $admin?->name ?? 'Admin' }}
                    <i class="fas fa-chevron-down ms-2"></i>
                </button>
                <div class="user-dropdown-menu" id="userDropdown" style="display:none;">
                    <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="user-dropdown-item w-100 text-start border-0 bg-transparent">
                            <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar(){ document.querySelector('.sidebar')?.classList.toggle('show'); }
        function toggleUserDropdown(){
            const d = document.getElementById('userDropdown');
            if(!d) return; d.style.display = d.style.display === 'none' ? 'block' : 'none';
        }
        document.addEventListener('click', function(e){
            const d = document.getElementById('userDropdown');
            const t = document.querySelector('.user-dropdown-toggle');
            if(d && t && !t.contains(e.target) && !d.contains(e.target)){ d.style.display = 'none'; }
        });
        document.addEventListener('click', function(e){
            const s = document.querySelector('.sidebar');
            const t = document.querySelector('.sidebar-toggle');
            if(window.innerWidth <= 768 && s && !s.contains(e.target) && t && !t.contains(e.target)){
                s.classList.remove('show');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>

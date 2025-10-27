@extends('layouts.admin')

@section('title', 'Cài đặt - Admin')

@section('page-title', 'Cài đặt hệ thống')

@section('content')
    <div class="row">
        <div class="col-12">
            <p class="text-muted mb-4">Quản lý cài đặt hệ thống và cấu hình</p>
        </div>
    </div>

    <!-- General Settings -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-cog"></i> Cài đặt chung</h5>
                </div>
                <div class="card-body">
                    <form action="#" method="POST" onsubmit="alert('Chức năng này sẽ được phát triển sau'); return false;">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="site_name" class="form-label">Tên website</label>
                                    <input type="text" class="form-control" id="site_name" name="site_name" 
                                           value="{{ $settings['site_name'] ?? 'GiayCaoGot' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="site_description" class="form-label">Mô tả website</label>
                                    <input type="text" class="form-control" id="site_description" name="site_description" 
                                           value="{{ $settings['site_description'] ?? 'Cửa hàng giày cao gót chất lượng' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contact_email" class="form-label">Email liên hệ</label>
                                    <input type="email" class="form-control" id="contact_email" name="contact_email" 
                                           value="{{ $settings['contact_email'] ?? 'contact@giaycaogot.com' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contact_phone" class="form-label">Số điện thoại</label>
                                    <input type="text" class="form-control" id="contact_phone" name="contact_phone" 
                                           value="{{ $settings['contact_phone'] ?? '0123456789' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="address" class="form-label">Địa chỉ</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" readonly>{{ $settings['address'] ?? '123 Đường ABC, Quận XYZ, TP.HCM' }}</textarea>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" disabled>
                            <i class="fas fa-save"></i> Lưu cài đặt (Đang phát triển)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Email Settings -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-envelope"></i> Cài đặt email</h5>
                </div>
                <div class="card-body">
                    <form action="#" method="POST" onsubmit="alert('Chức năng này sẽ được phát triển sau'); return false;">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mail_host" class="form-label">SMTP Host</label>
                                    <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                           value="{{ $settings['mail_host'] ?? 'smtp.gmail.com' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mail_port" class="form-label">SMTP Port</label>
                                    <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                           value="{{ $settings['mail_port'] ?? '587' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mail_username" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="mail_username" name="mail_username" 
                                           value="{{ $settings['mail_username'] ?? '' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mail_password" class="form-label">Mật khẩu</label>
                                    <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                           value="{{ $settings['mail_password'] ?? '' }}" readonly>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="mail_encryption" name="mail_encryption" 
                                       value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="mail_encryption">
                                    Sử dụng mã hóa TLS
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" disabled>
                            <i class="fas fa-save"></i> Lưu cài đặt email (Đang phát triển)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- System Settings -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-server"></i> Cài đặt hệ thống</h5>
                </div>
                <div class="card-body">
                    <form action="#" method="POST" onsubmit="alert('Chức năng này sẽ được phát triển sau'); return false;">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="items_per_page" class="form-label">Số sản phẩm mỗi trang</label>
                                    <select class="form-select" id="items_per_page" name="items_per_page" disabled>
                                        <option value="10" {{ ($settings['items_per_page'] ?? 12) == 10 ? 'selected' : '' }}>10</option>
                                        <option value="12" {{ ($settings['items_per_page'] ?? 12) == 12 ? 'selected' : '' }}>12</option>
                                        <option value="20" {{ ($settings['items_per_page'] ?? 12) == 20 ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ ($settings['items_per_page'] ?? 12) == 50 ? 'selected' : '' }}>50</option>
                                    </select>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="maintenance_mode" class="form-label">Chế độ bảo trì</label>
                                    <select class="form-select" id="maintenance_mode" name="maintenance_mode" disabled>
                                        <option value="0" {{ ($settings['maintenance_mode'] ?? 0) == 0 ? 'selected' : '' }}>Tắt</option>
                                        <option value="1" {{ ($settings['maintenance_mode'] ?? 0) == 1 ? 'selected' : '' }}>Bật</option>
                                    </select>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="auto_backup" class="form-label">Tự động sao lưu</label>
                                    <select class="form-select" id="auto_backup" name="auto_backup" disabled>
                                        <option value="daily" {{ ($settings['auto_backup'] ?? 'daily') == 'daily' ? 'selected' : '' }}>Hàng ngày</option>
                                        <option value="weekly" {{ ($settings['auto_backup'] ?? 'daily') == 'weekly' ? 'selected' : '' }}>Hàng tuần</option>
                                        <option value="monthly" {{ ($settings['auto_backup'] ?? 'daily') == 'monthly' ? 'selected' : '' }}>Hàng tháng</option>
                                        <option value="never" {{ ($settings['auto_backup'] ?? 'daily') == 'never' ? 'selected' : '' }}>Không bao giờ</option>
                                    </select>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="debug_mode" class="form-label">Chế độ debug</label>
                                    <select class="form-select" id="debug_mode" name="debug_mode" disabled>
                                        <option value="0" {{ ($settings['debug_mode'] ?? 0) == 0 ? 'selected' : '' }}>Tắt</option>
                                        <option value="1" {{ ($settings['debug_mode'] ?? 0) == 1 ? 'selected' : '' }}>Bật</option>
                                    </select>
                                    <small class="text-muted">Chức năng cập nhật sẽ được phát triển sau</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" disabled>
                            <i class="fas fa-save"></i> Lưu cài đặt hệ thống (Đang phát triển)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Backup & Maintenance -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-database"></i> Sao lưu dữ liệu</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Tạo bản sao lưu dữ liệu hệ thống</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-success" onclick="alert('Chức năng sao lưu sẽ được phát triển sau')" disabled>
                            <i class="fas fa-download"></i> Tạo bản sao lưu (Đang phát triển)
                        </button>
                        <button class="btn btn-info" onclick="alert('Chức năng xem sao lưu sẽ được phát triển sau')" disabled>
                            <i class="fas fa-list"></i> Xem danh sách sao lưu (Đang phát triển)
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-tools"></i> Bảo trì hệ thống</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Các công cụ bảo trì hệ thống</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" onclick="alert('Chức năng xóa cache sẽ được phát triển sau')" disabled>
                            <i class="fas fa-broom"></i> Xóa cache (Đang phát triển)
                        </button>
                        <button class="btn btn-secondary" onclick="alert('Chức năng xem log sẽ được phát triển sau')" disabled>
                            <i class="fas fa-file-alt"></i> Xem log hệ thống (Đang phát triển)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

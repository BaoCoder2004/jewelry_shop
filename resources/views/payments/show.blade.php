{{-- resources/views/payments/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Thanh toán đơn hàng')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h3 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>
                            Thanh toán đơn hàng
                        </h3>
                        <p class="mb-0 mt-2">Đơn hàng #{{ $order->order_number }}</p>
                    </div>

                    <div class="card-body p-4">
                        <!-- Thông tin đơn hàng -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Thông tin đơn hàng
                                </h5>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">Tổng tiền:</span>
                                    <span class="text-danger fw-bold fs-5">{{ number_format($order->total_amount) }}
                                        VNĐ</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Trạng thái:</span>
                                    <span class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Ngày đặt:</span>
                                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    Địa chỉ giao hàng
                                </h5>
                                <p class="mb-1">{{ $order->shipping_address ?? 'Chưa có địa chỉ' }}</p>
                                <p class="mb-1">{{ $order->shipping_phone ?? 'Chưa có số điện thoại' }}</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="text-primary mb-4">
                            <i class="fas fa-credit-card me-2"></i>
                            Chọn phương thức thanh toán
                        </h5>

                        <div class="row g-3 mb-4">
                            <!-- COD -->
                            <div class="col-md-6">
                                <div class="payment-method-card" data-method="cod">
                                    <div class="card h-100 border-2 payment-method-option" style="cursor:pointer">
                                        <div class="card-body text-center p-4">
                                            <i class="fas fa-money-bill-wave fa-3x text-success mb-3"></i>
                                            <h6 class="fw-bold">Tiền mặt khi nhận hàng</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- MoMo -->
                            <div class="col-md-6">
                                <div class="payment-method-card" data-method="momo">
                                    <div class="card h-100 border-2 payment-method-option" style="cursor:pointer">
                                        <div class="card-body text-center p-4">
                                            <i class="fas fa-mobile-alt fa-3x text-danger mb-3"></i>
                                            <h6 class="fw-bold">Ví điện tử MoMo</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- VNPAY -->
                            <div class="col-md-6">
                                <div class="payment-method-card" data-method="vnpay">
                                    <div class="card h-100 border-2 payment-method-option" style="cursor:pointer">
                                        <div class="card-body text-center p-4">
                                            <i class="fas fa-qrcode fa-3x text-info mb-3"></i>
                                            <h6 class="fw-bold">VNPAY</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="payment-forms" class="mt-4">
                            <!-- COD Form -->
                            <div id="cod-form" class="payment-form" style="display:none">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-money-bill-wave me-2"></i>
                                            Thanh toán COD
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-success mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Bạn sẽ thanh toán {{ number_format($order->total_amount) }} VNĐ khi nhận hàng.
                                        </p>
                                        <div class="mb-3">
                                            <label for="delivery_address" class="form-label">Địa chỉ giao hàng</label>
                                            <textarea id="delivery_address" class="form-control" rows="3"
                                                placeholder="Nhập địa chỉ chi tiết">{{ $order->shipping_address }}</textarea>
                                        </div>
                                        <button type="button" class="btn btn-success btn-lg w-100"
                                            onclick="processCodPayment()">
                                            <i class="fas fa-check me-2"></i>
                                            Xác nhận đơn hàng
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- MoMo Form -->
                            <div id="momo-form" class="payment-form" style="display:none">
                                <div class="card border-danger">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-mobile-alt me-2"></i>
                                            Thanh toán MoMo
                                        </h6>
                                    </div>
                                    <div class="card-body text-center">
                                        <p class="mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Bạn sẽ được chuyển đến trang thanh toán MoMo.
                                        </p>
                                        <button type="button" class="btn btn-danger btn-lg w-100"
                                            onclick="processMoMoPayment()">
                                            <i class="fas fa-mobile-alt me-2"></i>
                                            Thanh toán MoMo
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- VNPAY Form -->
                            <div id="vnpay-form" class="payment-form" style="display:none">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-qrcode me-2"></i>
                                            Thanh toán VNPAY
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-info mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Bạn sẽ được chuyển đến cổng VNPAY để thanh toán.
                                        </p>
                                        <form method="POST" action="{{ route('vnpay.create', $order) }}"
                                            onsubmit="showLoading()">
                                            @csrf
                                            <input type="hidden" name="language" value="vn">
                                            <button type="submit" class="btn btn-info text-white w-100">
                                                <i class="fas fa-arrow-right me-2"></i>
                                                Thanh toán qua VNPAY
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="payment-loading" class="text-center mt-4" style="display:none">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 text-muted">Đang xử lý...</p>
                        </div>
                        <div id="payment-result" class="mt-4" style="display:none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedPaymentMethod;

        document.querySelectorAll('.payment-method-option').forEach(el => {
            el.addEventListener('click', function () {
                document.querySelectorAll('.payment-method-option').forEach(c =>
                    c.classList.remove('border-primary', 'border-success', 'border-danger', 'border-info')
                );
                this.classList.add('border-primary');
                document.querySelectorAll('.payment-form').forEach(f => f.style.display = 'none');
                selectedPaymentMethod = this.closest('.payment-method-card').dataset.method;

                if (selectedPaymentMethod === 'cod') {
                    this.classList.replace('border-primary', 'border-success');
                    document.getElementById('cod-form').style.display = 'block';
                }
                if (selectedPaymentMethod === 'momo') {
                    this.classList.replace('border-primary', 'border-danger');
                    document.getElementById('momo-form').style.display = 'block';
                }
                if (selectedPaymentMethod === 'vnpay') {
                    this.classList.replace('border-primary', 'border-info');
                    document.getElementById('vnpay-form').style.display = 'block';
                }
            });
        });

        function processCodPayment() {
            if (selectedPaymentMethod !== 'cod') return alert('Chọn COD');
            const addr = document.getElementById('delivery_address').value.trim();
            if (!addr) return alert('Nhập địa chỉ');
            showLoading();
            fetch(`/orders/{{ $order->id }}/payment/cod`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ delivery_address: addr })
            })
                .then(r => r.json())
                .then(d => {
                    hideLoading();
                    d.success ? showSuccess(d.message) : showError(d.message);
                });
        }

        function processMoMoPayment() {
            if (selectedPaymentMethod !== 'momo') return alert('Chọn MoMo');
            showLoading();
            fetch(`/orders/{{ $order->id }}/payment/momo`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
                .then(r => r.json())
                .then(d => {
                    hideLoading();
                    if (d.success && d.payment_url) window.location.href = d.payment_url;
                    else showError(d.message);
                });
        }

        function showLoading() {
            document.getElementById('payment-loading').style.display = 'block';
            document.querySelectorAll('.payment-form button').forEach(b => b.disabled = true);
        }
        function hideLoading() {
            document.getElementById('payment-loading').style.display = 'none';
            document.querySelectorAll('.payment-form button').forEach(b => b.disabled = false);
        }
        function showSuccess(msg) {
            let r = document.getElementById('payment-result');
            r.innerHTML = `<div class="alert alert-success">${msg}</div>`;
            r.style.display = 'block';
        }
        function showError(msg) {
            let r = document.getElementById('payment-result');
            r.innerHTML = `<div class="alert alert-danger">${msg}</div>`;
            r.style.display = 'block';
        }
    </script>

    <style>
        .payment-method-option:hover {
            transform: translateY(-2px);
            transition: transform .2s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, .1);
        }

        .payment-form {
            animation: fadeIn .3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }
    </style>
@endsection
@extends('layouts.admin')

@section('title', 'Thống kê')
@section('page-title', 'Thống kê')

@section('styles')
    <style>
        /* ===== Aesthetics ===== */
        .kpi-card {
            position: relative;
            overflow: hidden;
            border: 0;
            box-shadow: 0 10px 24px rgba(0, 0, 0, .06)
        }

        .kpi-card .kpi-accent {
            position: absolute;
            inset: 0 0 auto 0;
            height: 6px;
            background: linear-gradient(90deg, #6366f1, #06b6d4, #10b981)
        }

        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9
        }

        .kpi-value {
            font-weight: 800;
            letter-spacing: .2px
        }

        .card-header {
            background: #fff;
            font-weight: 600;
            border-bottom: 1px solid #eef2f7
        }

        .table-modern thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb
        }

        .table-modern tbody tr:hover {
            background: #fafafa
        }

        .badge-soft {
            background: #eef2ff;
            color: #4f46e5;
            border: 1px solid #e0e7ff
        }

        .badge-soft-warning {
            background: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa
        }

        .badge-soft-success {
            background: #ecfdf5;
            color: #047857;
            border-color: #bbf7d0
        }

        .chart-card .card-body {
            min-height: 360px
        }

        .progress.soft {
            height: 10px;
            background: #f1f5f9
        }

        .progress.soft .progress-bar {
            background: linear-gradient(90deg, #22c55e, #10b981)
        }

        @media (max-width:576px) {
            .kpi-icon {
                width: 40px;
                height: 40px
            }

            .kpi-value {
                font-size: 1.25rem
            }
        }
    </style>
@endsection

@section('content')
    @php
        $fmt = fn($n) => number_format((float) $n, 0, ',', '.');
        $ordersTotal = (int) ($kpi['orders_total'] ?? 0);
        $ordersPaid = (int) ($kpi['orders_paid'] ?? 0);
        $ordersUnpaid = max(0, (int) ($kpi['orders_unpaid'] ?? 0));
        $paidPercent = $ordersTotal ? round($ordersPaid * 100 / $ordersTotal) : 0;
        $prodTotal = (int) ($kpi['products_total'] ?? 0);
        $prodStock = (int) ($kpi['products_stock'] ?? 0);
        $stockPercent = $prodTotal ? round($prodStock * 100 / $prodTotal) : 0;
    @endphp

    {{-- ===== KPIs (3 cards) ===== --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card kpi-card h-100">
                <div class="kpi-accent"></div>
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="kpi-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <div>
                        <div class="text-muted text-uppercase small">Doanh thu hôm nay</div>
                        <div class="kpi-value fs-3 text-dark">{{ $fmt($kpi['revenue_today'] ?? 0) }} đ</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card kpi-card h-100">
                <div class="kpi-accent"></div>
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="kpi-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <div>
                        <div class="text-muted text-uppercase small">Doanh thu tháng này</div>
                        <div class="kpi-value fs-3 text-dark">{{ $fmt($kpi['revenue_month'] ?? 0) }} đ</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card kpi-card h-100">
                <div class="kpi-accent"></div>
                <div class="card-body d-flex gap-3 align-items-center">
                    <div class="kpi-icon"><i class="fa-solid fa-coins"></i></div>
                    <div>
                        <div class="text-muted text-uppercase small">Doanh thu năm nay</div>
                        <div class="kpi-value fs-3 text-dark">{{ $fmt($kpi['revenue_year'] ?? 0) }} đ</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Inventory + Orders (same row) ===== --}}
    <div class="row g-4 mb-4">
        {{-- Sản phẩm trong kho --}}
        <div class="col-12 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="text-muted text-uppercase small">Sản phẩm trong kho</div>
                        <span class="badge bg-light text-dark">Tổng: {{ $prodTotal }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-primary"><i class="fa-solid fa-boxes-stacked me-1"></i>Còn hàng</span>
                        <span class="fw-semibold">{{ $prodStock }}</span>
                    </div>
                    <div class="progress soft my-2">
                        <div class="progress-bar" style="width: {{ $stockPercent }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i>Hết hàng</span>
                        <span class="fw-semibold">{{ max(0, $prodTotal - $prodStock) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Đơn hàng --}}
        <div class="col-12 col-md-6">
            <div class="card kpi-card h-100">
                <div class="kpi-accent"></div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="text-muted text-uppercase small">Đơn hàng</div>
                        <span class="badge bg-light text-dark">Tổng: {{ $ordersTotal }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-success"><i class="fa-regular fa-circle-check me-1"></i>Đã thanh toán</span>
                        <span class="fw-semibold">{{ $ordersPaid }}</span>
                    </div>
                    <div class="progress soft my-2">
                        <div class="progress-bar" style="width: {{ $paidPercent }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-danger"><i class="fa-regular fa-circle-xmark me-1"></i>Chưa thanh toán</span>
                        <span class="fw-semibold">{{ $ordersUnpaid }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== TABLE: Doanh thu theo phương thức ===== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><i class="fa-solid fa-credit-card me-2"></i>Doanh thu theo phương thức thanh toán</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover table-striped table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="text-nowrap">Phương thức</th>
                            <th class="text-end text-nowrap">Doanh thu</th>
                            <th class="text-end text-nowrap">Số đơn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payRows as $r)
                            @php
                                $m = strtoupper($r->method ?? '');
                                $badgeClass = $m === 'VNPAY' ? 'badge-soft' : ($m === 'MOMO' ? 'badge-soft-warning' : 'badge-soft-success');
                            @endphp
                            <tr>
                                <td class="text-nowrap"><span class="badge {{ $badgeClass }}">{{ $m }}</span></td>
                                <td class="text-end">{{ $fmt($r->revenue ?? 0) }} đ</td>
                                <td class="text-end">{{ (int) ($r->num ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4"><i
                                        class="fa-regular fa-face-meh-blank me-1"></i>Không có dữ liệu</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== TABLE: Doanh thu theo danh mục ===== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><i class="fa-solid fa-tags me-2"></i>Doanh thu theo danh mục</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover table-striped table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Danh mục</th>
                            <th class="text-end text-nowrap">Số lượng bán</th>
                            <th class="text-end text-nowrap">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($byCat as $r)
                            <tr>
                                <td class="text-nowrap">{{ $r->category }}</td>
                                <td class="text-end">{{ (int) ($r->qty ?? 0) }}</td>
                                <td class="text-end">{{ $fmt($r->revenue ?? 0) }} đ</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Không có dữ liệu</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== TABLE: Doanh thu theo ngày (30 ngày) ===== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><i class="fa-solid fa-calendar-day me-2"></i>Doanh thu theo ngày (30 ngày)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover table-striped table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th class="text-end text-nowrap">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(($revDateLabels ?? []) as $i => $d)
                            <tr>
                                <td class="text-nowrap">{{ $d }}</td>
                                <td class="text-end">{{ $fmt($revDateData[$i] ?? 0) }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== TABLE: Doanh thu theo tháng (12 tháng) ===== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><i class="fa-solid fa-calendar-alt me-2"></i>Doanh thu theo tháng (12 tháng)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover table-striped table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th class="text-end text-nowrap">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(($revMonthLabels ?? []) as $i => $m)
                            <tr>
                                <td class="text-nowrap">{{ $m }}</td>
                                <td class="text-end">{{ $fmt($revMonthData[$i] ?? 0) }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== TABLE: Doanh thu theo năm ===== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><i class="fa-solid fa-calendar me-2"></i>Doanh thu theo năm</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover table-striped table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Năm</th>
                            <th class="text-end text-nowrap">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(($revYearLabels ?? []) as $i => $y)
                            <tr>
                                <td class="text-nowrap">{{ $y }}</td>
                                <td class="text-end">{{ $fmt($revYearData[$i] ?? 0) }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== CHARTS ===== --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card chart-card shadow-sm h-100">
                <div class="card-header">Doanh thu theo danh mục</div>
                <div class="card-body"><canvas id="catRevenueChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card chart-card shadow-sm h-100">
                <div class="card-header">Doanh thu theo phương thức thanh toán</div>
                <div class="card-body"><canvas id="paymentMethodChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card chart-card shadow-sm h-100">
                <div class="card-header">Doanh thu 30 ngày gần nhất</div>
                <div class="card-body"><canvas id="revenueByDateChart"></canvas></div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const palette = ['#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#22c55e', '#3b82f6', '#e11d48', '#0891b2'];
            const vnd = n => (n ?? 0).toLocaleString('vi-VN');

            const catLabels = @json($revCatLabels ?? []);
            const catRevenue = (@json($revCatData ?? []) || []).map(Number);
            const payLabels = @json($payLabels ?? []);
            const payRevenue = (@json($payRevenue ?? []) || []).map(Number);
            const dateLabels = @json($revDateLabels ?? []);
            const dateRevenue = (@json($revDateData ?? []) || []).map(Number);

            const baseOpts = {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 14, usePointStyle: true } },
                    tooltip: {
                        callbacks: {
                            label: ctx => {
                                const ds = ctx.dataset?.label ? (ctx.dataset.label + ': ') : '';
                                return ds + vnd(ctx.parsed.y ?? ctx.parsed) + ' đ';
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { color: '#eef2f7' }, ticks: { color: '#64748b' } },
                    y: { beginAtZero: true, grid: { color: '#eef2f7' }, ticks: { color: '#64748b', callback: (v) => vnd(v) } }
                }
            };

            // Category revenue (bar)
            const elCat = document.getElementById('catRevenueChart');
            if (elCat) new Chart(elCat, {
                type: 'bar',
                data: { labels: catLabels, datasets: [{ label: 'Doanh thu (đ)', data: catRevenue, backgroundColor: palette, borderWidth: 0 }] },
                options: baseOpts
            });

            // Payment method (pie)
            const elPay = document.getElementById('paymentMethodChart');
            if (elPay) new Chart(elPay, {
                type: 'pie',
                data: { labels: payLabels, datasets: [{ data: payRevenue, backgroundColor: palette }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' },
                        tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${vnd(ctx.parsed)} đ` } }
                    }
                }
            });

            // Revenue by date (line)
            const elDate = document.getElementById('revenueByDateChart');
            if (elDate) new Chart(elDate, {
                type: 'line',
                data: {
                    labels: dateLabels, datasets: [{
                        label: 'Doanh thu (đ)', data: dateRevenue, fill: true, tension: .35,
                        borderColor: '#06b6d4', backgroundColor: 'rgba(6,182,212,.15)', pointRadius: 2
                    }]
                },
                options: baseOpts
            });
        });
    </script>
@endsection
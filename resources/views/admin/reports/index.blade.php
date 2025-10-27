@extends('layouts.admin')
@section('title', 'Báo cáo')
@section('content')
    <div class="row">
        <div class="col-md-12"><canvas id="revDay"></canvas></div>
        <div class="col-md-12 mt-4"><canvas id="revMonth"></canvas></div>
        <div class="col-md-6 mt-4"><canvas id="revMethod"></canvas></div>
        <div class="col-md-6 mt-4"><canvas id="best"></canvas></div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        async function drawLine(canvas, url, label, keyX, keyY) {
            const res = await fetch(url); const data = await res.json();
            new Chart(document.getElementById(canvas), {
                type: 'line',
                data: { labels: data.map(x => x[keyX]), datasets: [{ label, data: data.map(x => x[keyY]) }] },
            });
        }
        async function drawPie(canvas, url, label) {
            const res = await fetch(url); const data = await res.json();
            new Chart(document.getElementById(canvas), {
                type: 'pie',
                data: { labels: data.map(x => x.method), datasets: [{ label, data: data.map(x => x.s) }] },
            });
        }
        async function drawBar(canvas, url, label) {
            const res = await fetch(url); const data = await res.json();
            new Chart(document.getElementById(canvas), {
                type: 'bar',
                data: { labels: data.map(x => x.product?.name ?? ('#' + x.product_id)), datasets: [{ label, data: data.map(x => x.qty) }] },
            });
        }
        drawLine('revDay', '/admin/reports/revenue/daily', 'Doanh thu theo ngày', 'd', 's');
        drawLine('revMonth', '/admin/reports/revenue/monthly', 'Doanh thu theo tháng', 'm', 's');
        drawPie('revMethod', '/admin/reports/revenue/method', 'Theo phương thức');
        drawBar('best', '/admin/reports/bestsellers', 'Bán chạy');
    </script>
@endpush
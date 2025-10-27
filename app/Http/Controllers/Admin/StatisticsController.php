<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index()
    {
        // KPI tổng quan
        $ordersTotal  = Order::count();
        $ordersPaid   = Order::where('payment_status', 1)->count();
        $ordersUnpaid = $ordersTotal - $ordersPaid;

        $kpi = [
            'orders_total'   => $ordersTotal,
            'orders_paid'    => $ordersPaid,
            'orders_unpaid'  => $ordersUnpaid,
            'products_total' => Product::count(),
            'products_stock' => Product::where('quantity', '>', 0)->count(),
            'revenue_today'  => Order::whereDate('created_at', today())->sum('total_amount'),
            'revenue_month'  => Order::whereYear('created_at', now()->year)
                                     ->whereMonth('created_at', now()->month)
                                     ->sum('total_amount'),
            'revenue_year'   => Order::whereYear('created_at', now()->year)->sum('total_amount'),
        ];

        // Doanh thu theo phương thức thanh toán
        $payRows = Order::selectRaw('payment_method as method, COUNT(*) as num, SUM(total_amount) as revenue')
            ->groupBy('payment_method')
            ->get();

        $payLabels = $payRows->pluck('method')->map(fn($m) => strtoupper($m))->toArray();
        $payRevenue = $payRows->pluck('revenue')->toArray();

        // Doanh thu theo danh mục
        $byCat = DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, SUM(order_items.quantity) as qty, SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('categories.name')
            ->get();

        $revCatLabels = $byCat->pluck('category')->toArray();
        $revCatData   = $byCat->pluck('revenue')->toArray();

        // Doanh thu theo ngày (30 ngày)
        $revDate = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue')
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();

        $revDateLabels = $revDate->pluck('date')->map(fn($d) => Carbon::parse($d)->format('d/m'))->toArray();
        $revDateData   = $revDate->pluck('revenue')->toArray();

        // Doanh thu theo tháng (12 tháng)
        $revMonth = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as revenue')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->orderBy('month')
            ->get();

        $revMonthLabels = $revMonth->pluck('month')->map(fn($m) => 'Tháng ' . $m)->toArray();
        $revMonthData   = $revMonth->pluck('revenue')->toArray();

        // Doanh thu theo năm
        $revYear = Order::selectRaw('YEAR(created_at) as year, SUM(total_amount) as revenue')
            ->groupByRaw('YEAR(created_at)')
            ->orderBy('year')
            ->get();

        $revYearLabels = $revYear->pluck('year')->toArray();
        $revYearData   = $revYear->pluck('revenue')->toArray();

        return view('admin.statistics.index', compact(
            'kpi',
            'payRows', 'payLabels', 'payRevenue',
            'byCat', 'revCatLabels', 'revCatData',
            'revDateLabels', 'revDateData',
            'revMonthLabels', 'revMonthData',
            'revYearLabels', 'revYearData'
        ));
    }
}

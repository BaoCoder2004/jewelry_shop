<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    /**
     * Áp dụng middleware admin cho toàn bộ controller
     */
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Dashboard chính cho admin
     */
    public function dashboard()
    {
        // Tự dò cột tồn kho: ưu tiên 'stock', fallback 'quantity'
        $stockCol = Schema::hasColumn('products', 'stock')
            ? 'stock'
            : (Schema::hasColumn('products', 'quantity') ? 'quantity' : null);

        $stats = [
            'total_users'        => User::count(),
            'total_products'     => Product::count(),
            'total_categories'   => Category::count(),
            'total_orders'       => Order::count(),
            'products_in_stock'  => $stockCol ? Product::where($stockCol, '>', 0)->count() : 0,
            'products_out_of_stock' => $stockCol ? Product::where($stockCol, 0)->count() : 0,
        ];

        $recentProducts = Product::with('category')->latest()->limit(5)->get();
        $recentUsers    = User::latest()->limit(5)->get();
        $recentOrders   = Order::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentUsers', 'recentOrders'));
    }

    /**
     * Quản lý người dùng
     */
    public function users()
    {
        $query = User::query();

        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (request('role')) {
            $query->where('role', request('role'));
        }

        $users = $query->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Chuyển hướng nhanh (giữ nguyên như bạn đang dùng)
     */
    public function products()   { return app(\App\Http\Controllers\ProductController::class)->index(); }
    public function categories() { return app(\App\Http\Controllers\CategoryController::class)->index(); }

    /**
     * Trang Thống kê (gộp cả biểu đồ)
     */
    public function statistics()
    {
        // Trạng thái thanh toán thành công (trên bảng payments)
        $paidPayStatuses = ['completed', 'success', 'paid', '00', 1, '1'];

        // ===== KPIs từ bảng payments =====
        $today  = Carbon::today();
        $monthS = now()->startOfMonth();
        $yearS  = now()->startOfYear();

        $revenueToday = (float) DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->whereDate('created_at', $today)
            ->sum('amount');

        $revenueMonth = (float) DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->whereBetween('created_at', [$monthS, now()])
            ->sum('amount');

        $revenueYear = (float) DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->whereBetween('created_at', [$yearS, now()])
            ->sum('amount');

        $totalOrders  = (int) Order::count();
        $paidOrders   = (int) DB::table('payments')
                            ->whereIn('status', $paidPayStatuses)
                            ->distinct('order_id')->count('order_id');
        $unpaidOrders = max(0, $totalOrders - $paidOrders);

        // Cột tồn kho an toàn
        $stockCol = Schema::hasColumn('products', 'stock')
            ? 'stock'
            : (Schema::hasColumn('products', 'quantity') ? 'quantity' : null);

        $totalProducts = (int) Product::count();
        $inStock       = $stockCol ? (int) Product::where($stockCol, '>', 0)->count() : 0;

        // ===== Doanh thu theo phương thức thanh toán =====
        // Lưu ý: cột phương thức có tên 'payment_method'
        $methodCol = Schema::hasColumn('payments', 'payment_method') ? 'payment_method' : 'method';

        $payRows = DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->selectRaw('UPPER('.$methodCol.') AS method, SUM(amount) AS revenue, COUNT(*) AS num')
            ->groupBy('method')
            ->orderByDesc('revenue')
            ->get();

        $payLabels  = $payRows->pluck('method')->toArray();
        $payRevenue = $payRows->pluck('revenue')->map(fn ($v) => (float) $v)->toArray();

        // ===== Chỉ lấy các đơn đã thanh toán (dựa trên payments) =====
        $paidOrderIds = DB::table('payments')->whereIn('status', $paidPayStatuses)->pluck('order_id');

        // ===== Doanh thu theo danh mục =====
        // order_items.price * order_items.quantity
        $byCat = DB::table('order_items')
            ->join('orders',   'order_items.order_id',   '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->whereIn('orders.id', $paidOrderIds)
            ->selectRaw("COALESCE(categories.name, CONCAT('Category #', products.category_id)) AS category")
            ->selectRaw("SUM(order_items.quantity) AS qty")
            ->selectRaw("SUM(order_items.price * order_items.quantity) AS revenue")
            ->groupBy('category')
            ->orderByDesc('revenue')
            ->get();

        $revCatLabels = $byCat->pluck('category')->toArray();
        $revCatData   = $byCat->pluck('revenue')->map(fn ($v) => (float) $v)->toArray();

        // ===== Doanh thu theo ngày (30 ngày) =====
        $startDay = now()->subDays(29)->startOfDay();
        $rawDate = DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->whereBetween('created_at', [$startDay, now()])
            ->selectRaw('DATE(created_at) d, SUM(amount) revenue')
            ->groupBy('d')
            ->get()->keyBy('d');

        $revDateLabels = [];
        $revDateData   = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $revDateLabels[] = $d;
            $revDateData[]   = (float) ($rawDate[$d]->revenue ?? 0);
        }

        // ===== Doanh thu theo tháng (12 tháng) =====
        $startMonth = now()->subMonths(11)->startOfMonth();
        $rawMonth = DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->where('created_at', '>=', $startMonth)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') ym, SUM(amount) revenue")
            ->groupBy('ym')
            ->get()->keyBy('ym');

        $revMonthLabels = [];
        $revMonthData   = [];
        for ($i = 0; $i < 12; $i++) {
            $key = $startMonth->copy()->addMonths($i)->format('Y-m');
            $revMonthLabels[] = $key;
            $revMonthData[]   = (float) ($rawMonth[$key]->revenue ?? 0);
        }

        // ===== Doanh thu theo năm =====
        $byYear = DB::table('payments')
            ->whereIn('status', $paidPayStatuses)
            ->selectRaw('YEAR(created_at) y, SUM(amount) revenue')
            ->groupBy('y')
            ->orderBy('y')
            ->get();

        $revYearLabels = $byYear->pluck('y')->toArray();
        $revYearData   = $byYear->pluck('revenue')->map(fn ($v) => (float) $v)->toArray();

        return view('admin.statistics', [
            'kpi' => [
                'revenue_today'  => $revenueToday,
                'revenue_month'  => $revenueMonth,
                'revenue_year'   => $revenueYear,
                'orders_total'   => $totalOrders,
                'orders_paid'    => $paidOrders,
                'orders_unpaid'  => $unpaidOrders,
                'products_total' => $totalProducts,
                'products_stock' => $inStock,
            ],

            // Bảng
            'payRows' => $payRows,
            'byCat'   => $byCat,
            'byYear'  => $byYear,

            // Dữ liệu cho biểu đồ (đã tích hợp trong trang thống kê)
            'revCatLabels'  => $revCatLabels,
            'revCatData'    => $revCatData,
            'revDateLabels' => $revDateLabels,
            'revDateData'   => $revDateData,
            'revMonthLabels'=> $revMonthLabels,
            'revMonthData'  => $revMonthData,
            'revYearLabels' => $revYearLabels,
            'revYearData'   => $revYearData,
            'payLabels'     => $payLabels,
            'payRevenue'    => $payRevenue,
        ]);
    }

    /**
     * Cài đặt hệ thống (demo)
     */
    public function settings()
    {
        $settings = [
            'site_name'        => 'Jewelry Store',
            'site_description' => 'Cửa hàng trang sức chất lượng',
            'contact_email'    => 'contact@jewelrystore.com',
            'contact_phone'    => '0123456789',
            'address'          => '123 Đường ABC, Quận XYZ, TP.HN',
            'mail_host'        => 'smtp.gmail.com',
            'mail_port'        => '587',
            'mail_username'    => '',
            'mail_password'    => '',
            'mail_encryption'  => 'tls',
            'items_per_page'   => 12,
            'maintenance_mode' => 0,
            'auto_backup'      => 'daily',
            'debug_mode'       => 0,
        ];

        return view('admin.settings', compact('settings'));
    }

    private function checkAdminPermission()
    {
        if (!Auth::check() || !method_exists(Auth::user(), 'isAdmin') || !Auth::user()->isAdmin()) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }
    }
}

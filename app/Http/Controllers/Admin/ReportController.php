<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller {
    private function moneyCol(): string {
        foreach (['grand_total','total','total_amount','amount','total_price'] as $c){
            if (DB::getSchemaBuilder()->hasColumn('orders',$c)) return $c;
        }
        return 'total';
    }

    public function view(){ return view('admin.reports.index'); }

    public function revenueDaily(){
        $col = $this->moneyCol();
        $rows = Order::selectRaw("DATE(created_at) d, SUM($col) s")
            ->whereIn('status',['paid','completed','delivered',1,'1','success'])
            ->groupBy('d')->orderBy('d')->get();
        return response()->json($rows);
    }
    public function revenueMonthly(){
        $col = $this->moneyCol();
        $rows = Order::selectRaw("DATE_FORMAT(created_at,'%Y-%m') m, SUM($col) s")
            ->whereIn('status',['paid','completed','delivered',1,'1','success'])
            ->groupBy('m')->orderBy('m')->get();
        return response()->json($rows);
    }
    public function revenueByMethod(){
        $col = $this->moneyCol();
        $rows = Order::selectRaw("COALESCE(payment_method,'COD') method, SUM($col) s, COUNT(*) c")
            ->whereIn('status',['paid','completed','delivered',1,'1','success'])
            ->groupBy('method')->get();
        return response()->json($rows);
    }
    public function bestSellers(){
        $rows = OrderItem::selectRaw('product_id, SUM(quantity) qty')
            ->whereHas('order', fn($q)=>$q->whereIn('status',['paid','completed','delivered',1,'1','success']))
            ->groupBy('product_id')->orderByDesc('qty')->with('product:id,name')->limit(10)->get();
        return response()->json($rows);
    }
}

<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ProductView;
use Illuminate\Support\Facades\Auth;

class LogProductView {
    public function handle(Request $request, Closure $next){
        $response = $next($request);
        $product = $request->route('product');
        if ($product) {
            ProductView::create([
                'product_id' => is_object($product)? $product->id : (int)$product,
                'user_id'    => Auth::id(),
                'session_id' => $request->session()->getId(),
            ]);
        }
        return $response;
    }
}

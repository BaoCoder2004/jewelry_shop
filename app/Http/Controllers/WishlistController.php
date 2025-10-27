<?php
namespace App\Http\Controllers;
use App\Models\{Wishlist, Product};
use Illuminate\Support\Facades\Auth;
class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::where('user_id', Auth::id())->with('product')->get();
        return view('wishlist.index', compact('items'));
    }
    public function toggle(Product $product)
    {
        $w = Wishlist::firstWhere(['user_id' => Auth::id(), 'product_id' => $product->id]);
        $w ? $w->delete() : Wishlist::create(['user_id' => Auth::id(), 'product_id' => $product->id]);
        return back();
    }
}
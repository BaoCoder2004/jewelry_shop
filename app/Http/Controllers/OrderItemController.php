<?php
namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index()
    {
        $items = OrderItem::with('order','product')->paginate(20);
        return view('order_items.index', compact('items'));
    }

    public function show(OrderItem $orderItem)
    {
        return view('order_items.show', compact('orderItem'));
    }

    public function destroy(OrderItem $orderItem)
    {
        $orderItem->delete();
        return back()->with('ok', 'Order item removed');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except(['index', 'show', 'search']);
    }

    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category_id')) {
            $query->byCategory($request->category_id);
        }

        if ($request->filled('stock')) {
            if ($request->stock === 'in_stock') {
                $query->inStock();
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('quantity', 0);
            }
        }

        $products   = $query->latest()->paginate(12);
        $categories = Category::all();

        if (auth()->check() && auth()->user()->isAdmin()) {
            return view('admin.products.index', compact('products', 'categories'));
        }

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inStock()
            ->limit(4)
            ->get();

        if (auth()->check()) {
            Log::info('User viewed product', [
                'user_id'      => auth()->id(),
                'product_id'   => $product->id,
                'product_name' => $product->name,
            ]);
        }

        if (auth()->check() && auth()->user()->isAdmin()) {
            return view('admin.products.show', compact('product', 'relatedProducts'));
        }

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'features'    => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'category_id', 'name', 'description',
            'quantity', 'price', 'shipping_address', 'shipping_phone',
            'shipping_name', 'notes'
        ]);

        // --- Xử lý features: explode theo xuống dòng hoặc dấu phẩy, sạch & encode JSON
        $raw = $request->input('features', '');
        $list = collect(preg_split('/[\r\n,]+/', $raw))
            ->map(fn($f) => trim($f))
            ->filter()
            ->values()
            ->all();
        $data['features'] = json_encode($list);

        // --- Xử lý ảnh nếu có
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                                   ->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Sản phẩm đã được tạo thành công.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'features'    => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'category_id', 'name', 'description',
            'quantity', 'price', 'shipping_address', 'shipping_phone',
            'shipping_name', 'notes'
        ]);

        // --- Xử lý features tương tự store()
        $raw = $request->input('features', '');
        $list = collect(preg_split('/[\r\n,]+/', $raw))
            ->map(fn($f) => trim($f))
            ->filter()
            ->values()
            ->all();
        $data['features'] = json_encode($list);

        // --- Xử lý ảnh: xóa cũ, lưu mới nếu có
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')
                                   ->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Sản phẩm đã được cập nhật thành công.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Sản phẩm đã được xóa thành công.');
    }

    public function search(Request $request)
    {
        $search   = $request->get('q');
        $products = Product::search($search)
            ->with('category')
            ->inStock()
            ->paginate(12);

        return view('products.search', compact('products', 'search'));
    }
}

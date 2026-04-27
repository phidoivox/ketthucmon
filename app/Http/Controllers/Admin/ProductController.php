<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filters
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('slug', 'like', "%$search%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        // Stats
        $stats = [
            'total' => Product::count(),
            'categories' => Category::count(),
            'on_sale' => Product::whereColumn('old_price', '>', 'price')->count(),
            'avg_price' => Product::avg('price') ?? 0,
        ];

        return view('admin.products.index', compact('products', 'categories', 'stats'));
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $request->validate([
                'name' => 'required',
                'price' => 'required|numeric|min:0',
                'old_price' => 'nullable|numeric|min:0',
                'quantity' => 'nullable|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'description' => 'nullable',
                'content' => 'nullable',
            ]);

            $data = $request->only(['name', 'price', 'old_price', 'quantity', 'category_id', 'description', 'content']);
            
            // Xử lý upload nhiều ảnh
            if ($request->hasFile('images')) {
                $paths = [];
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    $paths[] = $path;
                }
                $data['image'] = implode("\n", $paths);
            }

            $data['slug'] = Str::slug($data['name']);
            $originalSlug = $data['slug'];
            $count = 1;
            while (Product::where('slug', $data['slug'])->exists()) {
                $data['slug'] = "$originalSlug-$count";
                $count++;
            }

            Product::create($data);
            return response()->json(['success' => true, 'message' => 'Thêm sản phẩm thành công!']);
        }
        return abort(404);
    }

    public function show(Product $product)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'product' => $product
            ]);
        }
        return abort(404);
    }

    public function update(Request $request, Product $product)
    {
        if ($request->ajax()) {
            $request->validate([
                'name' => 'required',
                'price' => 'required|numeric|min:0',
                'old_price' => 'nullable|numeric|min:0',
                'quantity' => 'nullable|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'description' => 'nullable',
                'content' => 'nullable',
            ]);

            $data = $request->only(['name', 'price', 'old_price', 'quantity', 'category_id', 'description', 'content']);

            // Xử lý upload ảnh mới
            if ($request->hasFile('images')) {
                // Xóa ảnh cũ trong Storage
                if (!empty($product->image)) {
                    foreach (explode("\n", $product->image) as $oldImg) {
                        Storage::disk('public')->delete($oldImg);
                    }
                }

                $paths = [];
                foreach ($request->file('images') as $image) {
                    $paths[] = $image->store('products', 'public');
                }
                $data['image'] = implode("\n", $paths);
            }

            if ($product->name !== $data['name']) {
                 $data['slug'] = Str::slug($data['name']);
                 $originalSlug = $data['slug'];
                 $count = 1;
                 while (Product::where('slug', $data['slug'])->where('id', '!=', $product->id)->exists()) {
                     $data['slug'] = "$originalSlug-$count";
                     $count++;
                 }
            }

            $product->update($data);
            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        }
        return abort(404);
    }

    public function destroy(Product $product)
    {
        // Xóa tất cả file ảnh khỏi Storage
        if (!empty($product->image)) {
            foreach (explode("\n", $product->image) as $img) {
                Storage::disk('public')->delete($img);
            }
        }
        
        $product->delete();
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa sản phẩm.']);
        }
        return back()->with('success', 'Đã xóa sản phẩm.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $category_list = Category::withCount('products')->latest()->get();
        
        $stats = [
            'total' => Category::count(),
            'active' => Category::whereHas('products')->count(),
        ];

        return view('admin.categories.index', compact('category_list', 'stats'));
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->validate([
                'name' => 'required',
                'description' => 'nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'slug' => 'nullable'
            ]);
            
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('categories', $filename, 'public');
                $data['image'] = $path;
            }

            $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
            $originalSlug = $data['slug'];
            $count = 1;
            while (Category::where('slug', $data['slug'])->exists()) {
                $data['slug'] = "$originalSlug-$count";
                $count++;
            }

            Category::create($data);
            return response()->json(['success' => true, 'message' => 'Thêm danh mục thành công!']);
        }
        return abort(404);
    }

    public function show(Category $category)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'category' => $category
            ]);
        }
        return abort(404);
    }

    public function update(Request $request, Category $category)
    {
        if ($request->ajax()) {
            $data = $request->validate([
                'name' => 'required',
                'description' => 'nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'slug' => 'nullable'
            ]);

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image && Storage::disk('public')->exists($category->image)) {
                    Storage::disk('public')->delete($category->image);
                }
                
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('categories', $filename, 'public');
                $data['image'] = $path;
            }

            if (!($data['slug'] ?? null) || $category->name !== $data['name']) {
                 $data['slug'] = Str::slug($data['name']);
            }
            
            $originalSlug = $data['slug'];
            $count = 1;
            while (Category::where('slug', $data['slug'])->where('id', '!=', $category->id)->exists()) {
                $data['slug'] = "$originalSlug-$count";
                $count++;
            }

            $category->update($data);
            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        }
        return abort(404);
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Không thể xóa danh mục đang có sản phẩm!']);
        }
        
        // Delete image if exists
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa danh mục.']);
        }
        return back()->with('success', 'Đã xóa danh mục.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('summary', 'like', "%$search%");
            });
        }

        $blogs = $query->latest()->paginate(9)->withQueryString();

        $stats = [
            'total' => Blog::count(),
            'views' => Blog::sum('views'),
            'latest' => Blog::latest()->first() ? Blog::latest()->first()->created_at : null,
        ];

        return view('admin.blogs.index', compact('blogs', 'stats'));
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->validate([
                'title' => 'required',
                'summary' => 'nullable',
                'content' => 'nullable',
                'image' => 'nullable|url',
                'slug' => 'nullable'
            ]);

            $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);
            $originalSlug = $data['slug'];
            $count = 1;
            while (Blog::where('slug', $data['slug'])->exists()) {
                $data['slug'] = "$originalSlug-$count";
                $count++;
            }

            Blog::create($data);
            return response()->json(['success' => true, 'message' => 'Đã đăng bài viết mới!']);
        }
        return abort(404);
    }

    public function show(Blog $blog)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'blog' => $blog
            ]);
        }
        return abort(404);
    }

    public function update(Request $request, Blog $blog)
    {
        if ($request->ajax()) {
            $data = $request->validate([
                'title' => 'required',
                'summary' => 'nullable',
                'content' => 'nullable',
                'image' => 'nullable|url',
                'slug' => 'nullable'
            ]);

            if ($blog->title !== $data['title']) {
                $data['slug'] = Str::slug($data['title']);
                $originalSlug = $data['slug'];
                $count = 1;
                while (Blog::where('slug', $data['slug'])->where('id', '!=', $blog->id)->exists()) {
                    $data['slug'] = "$originalSlug-$count";
                    $count++;
                }
            }

            $blog->update($data);
            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        }
        return abort(404);
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa bài viết.']);
        }
        return back()->with('success', 'Đã xóa bài viết.');
    }
}

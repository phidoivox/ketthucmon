<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->active()
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('pages.category.index', compact('category', 'products'));
    }

    public function detail($slug)
    {
        $product = Product::with(['category', 'reviews.user'])
            ->withAvg('reviews', 'rating')
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();
        
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->active()
            ->limit(4)
            ->get();

        // Calculate sold count from orders efficiently
        $soldCount = \App\Models\Order::where('status', 'completed')
            ->whereJsonContains('items', [['id' => $product->id]])
            ->get()
            ->sum(function ($order) use ($product) {
                return collect($order->items)->where('id', $product->id)->sum('quantity');
            });

        $product->sold_count = $soldCount;

        $recommendedProducts = Product::where('status', 'active')
            ->where('quantity', '>', 0)
            ->where('id', '!=', $product->id)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderBy('reviews_avg_rating', 'desc')
            ->take(4)
            ->get();

        $canReview = false;
        $orderId = request('order_id');
        if (auth()->check() && $orderId) {
            $order = \App\Models\Order::where('id', $orderId)
                ->where('user_id', auth()->id())
                ->where('status', 'completed')
                ->first();
            
            if ($order) {
                // Check if product is in order and not already reviewed
                $items = is_array($order->items) ? $order->items : json_decode($order->items, true);
                $inOrder = collect($items)->contains('id', $product->id);
                $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->where('order_id', $orderId)
                    ->exists();
                
                if ($inOrder && !$alreadyReviewed) {
                    $canReview = true;
                }
            }
        }

        return view('pages.product.detail', compact('product', 'relatedProducts', 'recommendedProducts', 'canReview', 'orderId'));
    }

    public function search(Request $request)
    {
        $query = Product::active()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('slug', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->category > 0) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'oldest':
                $query->orderBy('id', 'asc');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $products = $query->with('category')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name', 'asc')->get();

        return view('pages.search.index', compact('products', 'categories'));
    }
}

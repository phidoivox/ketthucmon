<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Trang danh sách yêu thích
     */
    public function index()
    {
        $products = Auth::user()->wishlistProducts()->latest()->paginate(12);
        return view('pages.user.wishlist', compact('products'));
    }

    /**
     * Thêm hoặc xóa sản phẩm khỏi danh sách yêu thích (Toggle)
     */
    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthenticated', 'message' => 'Vui lòng đăng nhập để thực hiện chức năng này!']);
        }

        $productId = $request->product_id;
        $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $productId)->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed', 'message' => 'Đã xóa khỏi danh sách yêu thích!']);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $productId
            ]);
            return response()->json(['status' => 'added', 'message' => 'Đã thêm vào danh sách yêu thích!']);
        }
    }
}

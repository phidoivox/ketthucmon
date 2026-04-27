<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\Product;
use App\Models\UserAddress;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Trang giỏ hàng
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // Reset coupon khi xem giỏ hàng theo yêu cầu cũ
        session()->forget('coupon');
        $discount = 0;
        $coupon = null;

        $settings = Setting::first();
        return view('pages.cart.index', compact('cart', 'total', 'discount', 'coupon', 'settings'));
    }

    /**
     * Thêm sản phẩm vào giỏ (Logic từ add.php cũ)
     */
    public function addToCart(Request $request)
    {
        $id = $request->product_id;
        $product = Product::findOrFail($id);
        $qtyToAdd = (int) ($request->quantity ?? 1);
        
        $cart = session()->get('cart', []);
        $currentInCart = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        
        // Logic điều chỉnh số lượng nếu vượt quá tồn kho (từ add.php)
        $stock = $product->quantity;
        if (($currentInCart + $qtyToAdd) > $stock) {
            if ($currentInCart >= $stock) {
                return response()->json([
                    'status' => 'error', 
                    'message' => "Sản phẩm '{$product->name}' trong giỏ đã đạt giới hạn tồn kho ({$stock})."
                ]);
            }
            $qtyToAdd = $stock - $currentInCart; // Chỉ lấy thêm phần còn lại
            $message = "Đã tự động điều chỉnh thêm {$qtyToAdd} sản phẩm để đủ giới hạn tồn kho.";
        } else {
            $message = "Đã thêm '{$product->name}' vào giỏ!";
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qtyToAdd;
        } else {
            $cart[$id] = [
                "id" => $product->id,
                "name" => $product->name,
                "quantity" => $qtyToAdd,
                "price" => $product->price,
                "image" => $product->first_image,
                "slug" => $product->slug
            ];
        }

        session()->put('cart', $cart);
        session()->forget('coupon'); // Reset coupon khi giỏ thay đổi

        return response()->json([
            'status' => 'success', 
            'message' => $message,
            'cart_count' => count($cart)
        ]);
    }

    /**
     * Cập nhật giỏ hàng (Logic từ update.php cũ)
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $qty = (int) $request->quantity;
        
        $cart = session()->get('cart', []);
        if (!isset($cart[$id])) {
            return response()->json(['status' => 'error', 'message' => 'Sản phẩm không có trong giỏ']);
        }

        $product = Product::find($id);
        $stock = $product ? $product->quantity : 0;

        // Kiểm tra tồn kho (từ update.php)
        if ($qty > $stock) {
            return response()->json([
                'status' => 'error',
                'message' => "Số lượng vượt quá tồn kho (Hiện còn $stock sản phẩm)",
                'current_quantity' => $stock // Trả về số tối đa để frontend cập nhật
            ]);
        }

        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['quantity'] = $qty;
        }

        session()->put('cart', $cart);
        session()->forget('coupon');

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $settings = Setting::first();
        $min_free = $settings->min_free_shipping ?? 500000;
        $ship_fee = ($total < $min_free) ? ($settings->shipping_fee ?? 30000) : 0;

        return response()->json([
            'status' => 'success',
            'current_quantity' => $qty,
            'subtotal_formatted' => number_format($cart[$id]['price'] * ($cart[$id]['quantity'] ?? 0)) . 'đ',
            'total_formatted' => number_format($total) . 'đ',
            'ship_fee' => $ship_fee,
            'ship_fee_formatted' => $ship_fee > 0 ? '+' . number_format($ship_fee) . 'đ' : 'Miễn phí',
            'grand_total_formatted' => number_format($total + $ship_fee) . 'đ'
        ]);
    }

    /**
     * Trang thanh toán
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        $settings = Setting::first();
        $saved_addresses = UserAddress::where('user_id', Auth::id())->latest()->get();
        $coupon = session()->get('coupon');
        $discount = $coupon['discount'] ?? 0;

        return view('pages.cart.checkout', compact('cart', 'total', 'settings', 'saved_addresses', 'discount', 'coupon'));
    }

    /**
     * Áp dụng mã giảm giá
     */
    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required']);
        $coupon = \App\Models\Coupon::where('code', $request->code)->where('status', 'active')->first();
        
        if (!$coupon) {
            return response()->json(['status' => 'error', 'message' => 'Mã giảm giá không hợp lệ!']);
        }

        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) $total += $item['price'] * $item['quantity'];

        if (!$coupon->isValid($total)) {
            return response()->json(['status' => 'error', 'message' => 'Mã không đủ điều kiện áp dụng!']);
        }

        $discount = $coupon->calculateDiscount($total);
        session()->put('coupon', ['code' => $coupon->code, 'discount' => $discount, 'id' => $coupon->id]);

        $settings = Setting::first();
        $ship_fee = ($total < ($settings->min_free_shipping ?? 500000)) ? ($settings->shipping_fee ?? 30000) : 0;

        return response()->json([
            'status' => 'success', 
            'message' => 'Đã áp dụng mã giảm giá thành công!',
            'discount_formatted' => number_format($discount) . 'đ',
            'new_total' => number_format($total - $discount + $ship_fee) . 'đ'
        ]);
    }

    /**
     * Hủy áp dụng mã giảm giá
     */
    public function removeCoupon()
    {
        session()->forget('coupon');
        
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) $total += $item['price'] * $item['quantity'];

        $settings = Setting::first();
        $ship_fee = ($total < ($settings->min_free_shipping ?? 500000)) ? ($settings->shipping_fee ?? 30000) : 0;

        return response()->json([
            'status' => 'success',
            'new_total' => number_format($total + $ship_fee) . 'đ',
            'message' => 'Đã hủy áp dụng mã giảm giá'
        ]);
    }

    /**
     * Đặt hàng thực tế
     */
    public function processOrder(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart) return response()->json(['status' => 'error', 'message' => 'Giỏ hàng trống']);

        try {
            $order = $this->cartService->checkout(Auth::user(), $cart, $request->all());
            session()->forget(['cart', 'coupon']);

            return response()->json([
                'status' => 'success', 
                'message' => "Đặt hàng thành công! Mã đơn: {$order->order_code}",
                'redirect' => route('user.history')
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart');
        if(isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
            session()->forget('coupon');
        }
        return response()->json(['status' => 'success', 'message' => 'Đã xóa sản phẩm']);
    }
}

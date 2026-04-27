<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Setting;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;

class CartService
{
    /**
     * Xử lý logic đặt hàng (Checkout)
     */
    public function checkout(User $user, array $cartItems, array $shippingInfo)
    {
        return DB::transaction(function () use ($user, $cartItems, $shippingInfo) {
            $user->refresh(); // Đảm bảo lấy số dư mới nhất
            $total = 0;
            $items = [];
            
            // Định dạng mã đơn hàng giống bản cũ: DH + Ymd + random
            $orderCode = 'DH' . date('Ymd') . strtoupper(Str::random(5));

            // 1. Kiểm tra tồn kho và tính tổng tiền
            foreach ($cartItems as $id => $details) {
                $product = Product::where('id', $id)->lockForUpdate()->first();

                if (!$product || $product->quantity < $details['quantity']) {
                    throw new \Exception("Sản phẩm '{$details['name']}' không đủ tồn kho (Còn {$product->quantity}).");
                }

                $subtotal = $product->price * $details['quantity'];
                $total += $subtotal;

                $items[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $details['quantity'],
                    'image' => $product->first_image,
                    'slug' => $product->slug
                ];

                // 2. Trừ tồn kho (Giống bản cũ)
                $product->decrement('quantity', $details['quantity']);
            }

            // 3. Tính phí vận chuyển (Nếu có cấu hình trong Laravel)
            $settings = Setting::first();
            $minFree = $settings->min_free_shipping ?? 500000;
            $shippingFee = ($total < $minFree) ? ($settings->shipping_fee ?? 30000) : 0;
            
            // 4. Xử lý mã giảm giá (Nếu đang áp dụng)
            $discount = 0;
            $couponCode = null;
            if (session()->has('coupon')) {
                $sessionCoupon = session()->get('coupon');
                $coupon = Coupon::find($sessionCoupon['id']);
                if ($coupon && $coupon->isValid($total)) {
                    $discount = $coupon->calculateDiscount($total);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
                session()->forget('coupon');
            }

            $grandTotal = ($total - $discount) + $shippingFee;
            $paymentMethod = $shippingInfo['payment_method'] ?? 'cod';
            $status = 'pending';

            // 5. Trừ tiền nếu thanh toán bằng số dư (Giống bản cũ)
            if ($paymentMethod === 'balance') {
                if ($user->money < $grandTotal) {
                    throw new \Exception("Số dư tài khoản không đủ. Bạn có " . number_format($user->money) . "đ.");
                }
                
                // Sử dụng trait BalanceManager hoặc trừ trực tiếp
                $user->decrement('money', $grandTotal);
                $status = 'paid';
                
                // Ghi log giao dịch nếu cần (Laravel thường dùng activity log hoặc bảng riêng)
            }

            // 6. Tạo đơn hàng
            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => $user->id,
                'fullname' => $shippingInfo['fullname'],
                'phone' => $shippingInfo['phone'],
                'email' => $shippingInfo['email'] ?? $user->email,
                'address' => $shippingInfo['address'],
                'note' => $shippingInfo['note'] ?? null,
                'items' => $items, // Laravel tự động cast array sang JSON
                'total' => $grandTotal,
                'shipping_fee' => $shippingFee,
                'coupon_code' => $couponCode,
                'discount_amount' => $discount,
                'payment_method' => $paymentMethod,
                'status' => $status,
            ]);

            // 7. Gửi Email xác nhận (Giống bản cũ nhưng dùng Mailable của Laravel)
            try {
                Mail::to($order->email)->send(new OrderPlacedMail($order));
            } catch (\Exception $e) {
                // Không throw lỗi nếu mail hỏng để tránh rollback đơn hàng
                \Log::error("Mail Error: " . $e->getMessage());
            }

            return $order;
        });
    }
}

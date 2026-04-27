<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Exception;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(20);
        return view('admin.coupons.index', compact('coupons'));
    }

    // Lấy thông tin 1 mã (Dùng cho Edit Modal)
    public function show(Coupon $coupon)
    {
        return response()->json([
            'success' => true,
            'data' => $coupon
        ]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'code' => 'required|unique:coupons,code',
                'type' => 'required|in:fixed,percentage',
                'value' => 'required|numeric|min:0',
                'min_order_value' => 'nullable|numeric|min:0',
                'quantity' => 'nullable|integer|min:0',
                'status' => 'required|in:active,inactive',
            ]);

            $data = $request->all();
            $data['min_order_value'] = $data['min_order_value'] ?? 0;
            $data['quantity'] = $data['quantity'] ?? 0;

            Coupon::create($data);

            return response()->json(['success' => true, 'message' => 'Tạo mã giảm giá thành công!']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request, Coupon $coupon)
    {
        try {
            $request->validate([
                'code' => 'required|unique:coupons,code,' . $coupon->id,
                'type' => 'required|in:fixed,percentage',
                'value' => 'required|numeric|min:0',
                'min_order_value' => 'nullable|numeric|min:0',
                'quantity' => 'nullable|integer|min:0',
                'status' => 'required|in:active,inactive',
            ]);

            $data = $request->all();
            $data['min_order_value'] = $data['min_order_value'] ?? 0;
            $data['quantity'] = $data['quantity'] ?? 0;

            $coupon->update($data);

            return response()->json(['success' => true, 'message' => 'Cập nhật mã giảm giá thành công!']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return response()->json(['success' => true, 'message' => 'Đã xóa mã giảm giá.']);
    }
}

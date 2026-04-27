<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusUpdatedMail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

        // Filters
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%$search%")
                  ->orWhere('fullname', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total' => Order::count(),
            'revenue' => Order::where('status', 'completed')->sum('total'),
            'pending' => Order::where('status', 'pending')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        if ($request->ajax()) {
            return response()->json([
                'table' => view('admin.orders.table', compact('orders'))->render(),
                'cards' => view('admin.orders.mobile_cards', compact('orders'))->render(),
                'pagination' => $orders->links()->render(),
            ]);
        }

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'order' => $order
            ]);
        }
        return abort(404);
    }

    public function update(Request $request, Order $order)
    {
        if ($request->ajax()) {
            $request->validate(['status' => 'required']);
            
            $oldStatus = $order->status;
            $order->update(['status' => $request->status]);

            // Gửi email nếu trạng thái thay đổi
            if ($oldStatus != $request->status && !empty($order->email)) {
                try {
                    Mail::to($order->email)->send(new OrderStatusUpdatedMail($order));
                } catch (\Exception $e) {
                    // Log lỗi nếu cần, nhưng không chặn phản hồi của Admin
                    \Illuminate\Support\Facades\Log::error("Lỗi gửi mail đơn hàng #" . $order->order_code . ": " . $e->getMessage());
                }
            }

            return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công!']);
        }
        return abort(404);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa đơn hàng.']);
        }
        return back()->with('success', 'Đã xóa đơn hàng.');
    }
}

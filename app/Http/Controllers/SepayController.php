<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\PaymentReceived;
use Illuminate\Support\Facades\Log;

class SepayController extends Controller
{
    /**
     * Endpoint nhận thông báo giao dịch từ SePay (Webhook)
     */
    public function webhook(Request $request)
    {
        // 1. Log dữ liệu thô để kiểm tra (tùy chọn)
        // Log::info('SePay Webhook Data:', $request->all());

        // 2. Kích hoạt Event để xử lý ngầm (Decoupling)
        event(new PaymentReceived($request->all()));

        // 3. Phản hồi thành công cho SePay ngay lập tức
        return response()->json([
            'status' => 'success',
            'message' => 'Webhook received and processing'
        ]);
    }
}

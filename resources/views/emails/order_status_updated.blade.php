@extends('emails.layout')

@section('subject', 'Cập nhật trạng thái đơn hàng #' . $order->order_code)

@section('content')
    <div style="text-align: center; margin-bottom: 30px;">
        <div style="display: inline-block; padding: 10px 20px; background-color: #f8f9fa; border-radius: 50px; border: 1px solid #e9ecef;">
            <span style="color: #4a0e12; font-weight: bold; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;">
                Thông báo đơn hàng
            </span>
        </div>
    </div>

    <h2>Xin chào {{ $order->fullname }},</h2>
    <p>Chúng tôi xin thông báo rằng đơn hàng <b>#{{ $order->order_code }}</b> của bạn tại <b>{{ $site_name }}</b> vừa có cập nhật mới.</p>

    <div style="background-color: #fdfbf7; border: 1px solid #d4af3733; padding: 25px; border-radius: 15px; margin: 30px 0; text-align: center;">
        <p style="margin: 0; color: #666; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Trạng thái hiện tại:</p>
        <h3 style="margin: 10px 0 0 0; color: #4a0e12; font-size: 24px; font-family: 'serif';">{{ $status_label }}</h3>
    </div>

    <p>Bạn có thể theo dõi chi tiết đơn hàng và lịch sử mua hàng bằng cách nhấn vào nút bên dưới:</p>

    <div style="text-align: center; margin: 35px 0;">
        <a href="{{ route('user.history') }}" style="background-color: #4a0e12; color: #d4af37; padding: 15px 35px; text-decoration: none; font-weight: bold; border-radius: 8px; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; box-shadow: 0 4px 15px rgba(74, 14, 18, 0.2);">
            Xem chi tiết đơn hàng
        </a>
    </div>

    <div style="border-top: 1px solid #eee; pt-20; margin-top: 30px; padding-top: 20px; font-size: 13px; color: #888;">
        <p>Nếu bạn có bất kỳ câu hỏi nào, vui lòng liên hệ với bộ phận chăm sóc khách hàng của chúng tôi.</p>
        <p>Trân trọng,<br> Đội ngũ <b>{{ $site_name }}</b></p>
    </div>
@endsection

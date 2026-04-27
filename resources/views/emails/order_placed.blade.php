@extends('emails.layout')

@section('subject', 'Xác nhận đơn hàng #' . $order->order_code)

@section('content')
    <h3>Cảm ơn bạn đã đặt hàng tại {{ $site_name ?? config('app.name') }}!</h3>
    <p>Mã đơn hàng: <strong>#{{ $order->order_code }}</strong></p>
    <p>Tổng tiền: <strong>{{ number_format($order->total) }}đ</strong></p>
    <p>Trạng thái thanh toán: {{ $order->payment_method == 'balance' ? 'Đã thanh toán' : 'Thanh toán khi nhận hàng' }}</p>
    
    <h4>Chi tiết đơn hàng:</h4>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f8f9fa;">
                <th style="padding: 10px; border: 1px solid #eeeeee; text-align: left;">Sản phẩm</th>
                <th style="padding: 10px; border: 1px solid #eeeeee; text-align: center;">SL</th>
                <th style="padding: 10px; border: 1px solid #eeeeee; text-align: right;">Giá</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #eeeeee;">{{ $item['name'] }}</td>
                    <td style="padding: 10px; border: 1px solid #eeeeee; text-align: center;">{{ $item['quantity'] }}</td>
                    <td style="padding: 10px; border: 1px solid #eeeeee; text-align: right;">{{ number_format($item['price']) }}đ</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ url('/orders/' . $order->id) }}" class="btn" style="color: #ffffff;">Xem chi tiết đơn hàng</a>
    </div>
@endsection

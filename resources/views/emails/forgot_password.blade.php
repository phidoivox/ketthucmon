@extends('emails.layout')

@section('subject', 'Yêu Cầu Đặt Lại Mật Khẩu - ' . ($site_name ?? config('app.name')))

@section('content')
    <h2>Xin chào {{ $user->username }},</h2>
    <p>Bạn vừa gửi yêu cầu đặt lại mật khẩu cho tài khoản tại <b>{{ $site_name ?? config('app.name') }}</b>.</p>
    <p>Để thiết lập mật khẩu mới, vui lòng nhấn vào nút bên dưới:</p>
    <div style="text-align: center; margin: 30px 0;">
        <a href="{{ $reset_url }}" class="btn">Đặt Lại Mật Khẩu Ngay</a>
    </div>
    <p>Hoặc truy cập đường dẫn sau:</p>
    <p><a href="{{ $reset_url }}">{{ $reset_url }}</a></p>
    <p><i>Lưu ý: Liên kết này chỉ có hiệu lực trong vòng 60 phút.</i></p>
    <p>Nếu không phải bạn thực hiện, hãy bỏ qua email này.</p>
@endsection

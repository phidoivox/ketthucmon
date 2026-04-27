@extends('emails.layout')

@section('content')
<div style="background-color: #ffffff; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0; font-family: sans-serif;">
    <h1 style="color: #4a0e12; font-size: 24px; margin-bottom: 20px; text-align: center;">Bạn có liên hệ mới!</h1>
    
    <div style="margin-bottom: 20px; padding: 20px; background-color: #fdfbf7; border-radius: 6px; border-left: 4px solid #d4af37;">
        <p style="margin: 0 0 10px 0;"><strong>Họ tên:</strong> {{ $contact->name }}</p>
        <p style="margin: 0 0 10px 0;"><strong>Số điện thoại:</strong> {{ $contact->phone }}</p>
        <p style="margin: 0 0 10px 0;"><strong>Email:</strong> {{ $contact->email ?: 'Không có' }}</p>
        <p style="margin: 0 0 10px 0;"><strong>Ngày gửi:</strong> {{ $contact->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div style="margin-bottom: 30px;">
        <h3 style="color: #3e2723; font-size: 16px; margin-bottom: 10px;">Nội dung yêu cầu:</h3>
        <p style="background-color: #f7fafc; padding: 15px; border-radius: 6px; border: 1px solid #edf2f7; font-style: italic; color: #4a5568; line-height: 1.6;">
            {{ $contact->message ?: 'Không có nội dung tin nhắn.' }}
        </p>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <p style="color: #718096; font-size: 14px;">Đây là tin nhắn tự động từ website {{ config('app.name') }}.</p>
    </div>
</div>
@endsection

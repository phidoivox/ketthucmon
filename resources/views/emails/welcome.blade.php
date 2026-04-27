<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Chào mừng bạn</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #fdfbf7;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #4a0e12;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #d4af37;
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .content {
            padding: 40px 30px;
        }
        .welcome-text {
            font-size: 18px;
            margin-bottom: 20px;
            color: #4a0e12;
            font-weight: bold;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #4a0e12;
            color: #d4af37 !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
            text-transform: uppercase;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') ?? 'TOTA' }}</h1>
        </div>
        <div class="content">
            <p class="welcome-text">Xin chào, {{ $user->username }}!</p>
            <p>Chào mừng bạn đã gia nhập cộng đồng của chúng tôi. Chúng tôi rất vui mừng khi có bạn đồng hành.</p>
            <p>Tài khoản của bạn đã được khởi tạo thành công với email: <strong>{{ $user->email }}</strong></p>
            <p>Giờ đây bạn có thể khám phá các bộ sưu tập quà tặng cao cấp và tận hưởng các ưu đãi đặc biệt dành riêng cho thành viên.</p>
            
            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="button">Bắt đầu ngay</a>
            </div>
            
            <p style="margin-top: 30px; font-size: 14px; color: #666;">
                Nếu bạn có bất kỳ câu hỏi nào, đừng ngần ngại phản hồi email này để được hỗ trợ.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') ?? 'TOTA' }}. All rights reserved.<br>
            Đây là email tự động, vui lòng không phản hồi trực tiếp vào email này.
        </div>
    </div>
</body>
</html>

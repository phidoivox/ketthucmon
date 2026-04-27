<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('subject')</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f4f6f8; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        .email-container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .header { background: #d32f2f; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; color: #ffffff; font-size: 24px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .body { padding: 40px 30px; color: #333333; line-height: 1.6; font-size: 16px; }
        .body h2 { color: #d32f2f; margin-top: 0; font-size: 20px; }
        .body p { margin-bottom: 15px; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 14px; color: #888888; border-top: 1px solid #eeeeee; }
        .footer a { color: #d32f2f; text-decoration: none; font-weight: 600; }
        .btn { display: inline-block; padding: 12px 25px; background-color: #d32f2f; color: #ffffff; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 20px; }
        @media only screen and (max-width: 600px) {
            .email-container { width: 100%; margin: 0; border-radius: 0; }
            .body { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>{{ $site_name ?? config('app.name') }}</h1>
        </div>
        <div class="body">
            @yield('content')
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} <strong>{{ $site_name ?? config('app.name') }}</strong>. All rights reserved.</p>
            <p>Website: <a href="{{ url('/') }}" target="_blank">{{ url('/') }}</a></p>
            <p>Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của chúng tôi!</p>
        </div>
    </div>
</body>
</html>

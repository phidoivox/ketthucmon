<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - {{ $settings->site_name ?? 'TOTA' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    @if($settings->turnstile_enabled)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        premium: {
                            red: '#4a0e12',
                            redLight: '#7a1d25',
                            gold: '#d4af37',
                            goldLight: '#f3e5ab',
                            cream: '#fdfbf7',
                            text: '#3e2723'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
    </style>
</head>
<body class="bg-premium-cream min-h-screen flex items-center justify-center relative overflow-hidden p-4">
    <div class="absolute inset-0 bg-premium-red pointer-events-none"></div>
    <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/stardust.png');"></div>
    
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden p-8 md:p-10 relative z-10 animate-fade-in-up text-center">
        <div class="mb-8">
            <a href="{{ route('home') }}" class="text-3xl font-serif font-bold text-premium-red tracking-widest inline-block mb-2">TOTA</a>
            <h2 class="text-xl font-bold text-premium-text">Quên mật khẩu?</h2>
            <p class="text-gray-500 text-sm mt-2">Nhập email của bạn để nhận liên kết khôi phục mật khẩu.</p>
        </div>

        <form id="forgot-password-form" class="space-y-6 text-left">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ Email</label>
                <div class="relative">
                    <input type="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="name@example.com" required>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>
            </div>

            @if($settings->turnstile_enabled)
                <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
            @endif

            <button type="submit" class="w-full py-3 bg-premium-red text-premium-gold font-bold uppercase tracking-wider rounded-lg hover:bg-premium-redLight shadow-lg shadow-premium-red/30 transition-all hover:-translate-y-1">
                Gửi liên kết khôi phục
            </button>
        </form>

        <div class="mt-8 text-sm text-gray-600">
            Quay lại trang 
            <a href="{{ route('login') }}" class="text-premium-red font-bold hover:underline">Đăng nhập</a>
        </div>
    </div>

    <script>
        document.getElementById('forgot-password-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Đang gửi...';

            fetch("{{ route('password.email') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công',
                        text: data.message,
                        showConfirmButton: true,
                        confirmButtonColor: '#4a0e12',
                    });
                    this.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: data.message
                    });
                }
                btn.disabled = false;
                btn.innerHTML = 'Gửi liên kết khôi phục';
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = 'Gửi liên kết khôi phục';
            });
        });
    </script>
</body>
</html>

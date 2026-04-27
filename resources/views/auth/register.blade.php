<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - {{ $settings->site_name ?? 'TOTA' }}</title>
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
<body class="bg-premium-cream min-h-screen flex flex-col justify-center items-center relative py-12 px-4">
    <!-- Background Decor -->
    <div class="absolute inset-0 bg-premium-red pointer-events-none"></div>
    <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/stardust.png');"></div>
    
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-premium-redLight rounded-full blur-[150px] opacity-40"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-black rounded-full blur-[150px] opacity-40"></div>

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 relative z-10 animate-fade-in-up">
        <!-- Left Side: Image -->
        <div class="hidden md:block relative bg-premium-red order-2">
            <img src="https://i0.wp.com/giftmarket.com.sg/wp-content/uploads/2022/01/Best-Luxury-Gifts-for-Entrepreneurs-Above-100.jpg?fit=1269%2C846&ssl=1?q=80&w=800&auto=format&fit=crop" alt="Luxury Gift" class="absolute inset-0 w-full h-full object-cover opacity-80 mix-blend-overlay">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-premium-red/90"></div>
            <div class="absolute bottom-12 left-12 right-12 text-premium-goldLight text-right space-y-4">
                <div class="h-1 bg-premium-gold w-16 ml-auto mb-4"></div>
                <h3 class="text-3xl font-serif font-bold leading-tight">Gia Nhập <br>Cộng Đồng TOTA</h3>
                <p class="text-sm opacity-80 font-light">Đăng ký thành viên để nhận những ưu đãi đặc quyền và bộ sưu tập mới nhất.</p>
            </div>
        </div>

        <!-- Right Side: Register Form -->
        <div class="p-8 md:p-12 flex flex-col justify-center order-1">
            <div class="text-center mb-6">
                <a href="{{ route('home') }}" class="text-3xl font-serif font-bold text-premium-red tracking-widest inline-block mb-2">TOTA</a>
                <p class="text-gray-500 text-sm">Tạo tài khoản mới</p>
            </div>

            <form id="register-form" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tên đăng nhập</label>
                    <input type="text" name="username" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="Trên 6 ký tự" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Tùy chọn)</span></label>
                    <input type="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="username@example.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                        <input type="password" name="password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nhập lại</label>
                        <input type="password" name="repassword" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="••••••••" required>
                    </div>
                </div>

                @if($settings->turnstile_enabled)
                    <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                @endif

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-premium-red text-premium-gold font-bold uppercase tracking-wider rounded-lg hover:bg-premium-redLight shadow-lg shadow-premium-red/30 transition-all hover:-translate-y-1">
                        Đăng Ký
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="text-premium-red font-bold hover:underline">Đăng nhập</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('register-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Đang xử lý...';

            fetch("{{ route('register') }}", {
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
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: data.message
                    });
                    btn.disabled = false;
                    btn.innerHTML = 'Đăng Ký';
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = 'Đăng Ký';
            });
        });
    </script>
</body>
</html>

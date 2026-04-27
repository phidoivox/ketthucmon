<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - {{ $settings->site_name ?? 'TOTA' }}</title>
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
    
    <!-- Glow effects -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-premium-redLight rounded-full blur-[150px] opacity-50"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-black rounded-full blur-[150px] opacity-40"></div>

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 relative z-10 animate-fade-in-up">
        <!-- Left Side: Login Form -->
        <div class="p-8 md:p-12 flex flex-col justify-center">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="text-3xl font-serif font-bold text-premium-red tracking-widest inline-block mb-2">TOTA</a>
                <p class="text-gray-500 text-sm">Chào mừng quay trở lại!</p>
            </div>

            <form id="login-form" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tên đăng nhập</label>
                    <div class="relative">
                        <input type="text" name="username" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="Nhập tên đăng nhập..." required>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu</label>
                    <div class="relative">
                        <input type="password" name="password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white focus:ring-1 focus:ring-premium-gold transition-all" placeholder="••••••••" required>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-premium-red focus:ring-premium-gold">
                        <span class="text-gray-600">Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-premium-red hover:underline">Quên mật khẩu?</a>
                </div>

                @if($settings->turnstile_enabled)
                    <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                @endif

                <button type="submit" class="w-full py-3 bg-premium-red text-premium-gold font-bold uppercase tracking-wider rounded-lg hover:bg-premium-redLight shadow-lg shadow-premium-red/30 transition-all hover:-translate-y-1">
                    Đăng Nhập
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-gray-600">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="text-premium-red font-bold hover:underline">Đăng ký ngay</a>
            </div>
        </div>

        <!-- Right Side: Decorative Image -->
        <div class="hidden md:block relative bg-premium-red">
            <img src="https://aeonmall-review-rikkei.cdn.vccloud.vn/public/wp/16/editors/HbD7uAIK9GYyrdPbXChGtX0BWXylwG2RQiszavcK.jpg?q=80&w=800&auto=format&fit=crop" alt="Tết Decoration" class="absolute inset-0 w-full h-full object-cover opacity-80 mix-blend-overlay">
            <div class="absolute inset-0 bg-gradient-to-t from-premium-red via-transparent to-transparent"></div>
            <div class="absolute bottom-12 left-12 right-12 text-premium-goldLight space-y-4">
                <div class="w-12 h-1 bg-premium-gold mb-4"></div>
                <h3 class="text-3xl font-serif font-bold leading-tight">Tinh Hoa Quà Tết <br> Trao Gửi Yêu Thương</h3>
                <p class="text-sm opacity-80 font-light">Mỗi hộp quà là một câu chuyện, là tấm lòng trân quý gửi đến người thân, đối tác trong dịp Xuân về.</p>
            </div>
        </div>
    </div>

    <script>
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Thông báo',
                text: "{{ session('error') }}"
            });
        @endif

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: "{{ session('success') }}",
                timer: 1500,
                showConfirmButton: false
            });
        @endif

        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Đang xử lý...';

            fetch("{{ route('login') }}", {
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
                    btn.innerHTML = 'Đăng Nhập';
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = 'Đăng Nhập';
            });
        });
    </script>
</body>
</html>

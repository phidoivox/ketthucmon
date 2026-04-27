<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Không tìm thấy trang | TOTA Premium Gourmet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        premium: {
                            red: '#4a0e12',
                            gold: '#d4af37',
                            cream: '#fdfbf7',
                            text: '#3e2723'
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Inter"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { 
            background-color: #fdfbf7;
            color: #3e2723;
            -webkit-font-smoothing: antialiased;
        }
        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-6 sm:p-12">
    
    <div class="max-w-xl w-full text-center space-y-10 fade-in">
        <!-- Brand Logo/Name -->
        <div class="mb-8">
            <a href="{{ url('/') }}" class="inline-block">
                <span class="text-2xl font-serif font-bold tracking-[0.3em] text-premium-red uppercase">TOTA</span>
                <span class="block text-[10px] tracking-[0.4em] text-premium-gold uppercase mt-1">Premium Gourmet</span>
            </a>
        </div>

        <!-- 404 Header Section -->
        <div class="space-y-2">
            <h1 class="text-[80px] sm:text-[120px] font-serif font-bold text-premium-gold leading-none tracking-tight">
                404
            </h1>
            <div class="flex items-center justify-center gap-4">
                <div class="h-[1px] w-8 bg-premium-gold/30"></div>
                <h2 class="text-xl sm:text-2xl font-serif font-bold text-premium-red uppercase tracking-[0.2em]">
                    Trang không tồn tại
                </h2>
                <div class="h-[1px] w-8 bg-premium-gold/30"></div>
            </div>
        </div>

        <!-- Message -->
        <div class="space-y-4 px-4">
            <p class="text-gray-600 text-base sm:text-lg leading-relaxed font-light">
                Rất tiếc, chúng tôi không thể tìm thấy trang mà bạn yêu cầu. Có thể địa chỉ đã bị thay đổi hoặc không còn tồn tại.
            </p>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
            <a href="{{ url('/') }}" class="w-full sm:w-auto px-10 py-4 bg-premium-red text-premium-gold font-bold rounded-sm hover:bg-black transition-all shadow-lg text-sm uppercase tracking-widest">
                Về trang chủ
            </a>
            <a href="javascript:history.back()" class="w-full sm:w-auto px-10 py-4 bg-transparent text-premium-red border border-premium-red/20 font-bold rounded-sm hover:bg-premium-red/5 transition-all text-sm uppercase tracking-widest">
                Quay lại
            </a>
        </div>

        <!-- Decorative Divider -->
        <div class="pt-12 flex items-center justify-center gap-4 opacity-30">
            <div class="h-[1px] w-12 bg-premium-red"></div>
            <i class="fas fa-leaf text-premium-gold text-xs"></i>
            <div class="h-[1px] w-12 bg-premium-red"></div>
        </div>
    </div>

    <!-- Footer Copyright -->
    <footer class="mt-auto pt-12 pb-6 text-[10px] uppercase tracking-widest text-gray-400">
        &copy; {{ date('Y') }} TOTA Premium Gourmet. All rights reserved.
    </footer>

</body>
</html>



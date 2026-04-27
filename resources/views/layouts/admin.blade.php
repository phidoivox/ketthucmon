<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - {{ $settings->site_name ?? 'TOTA' }}</title>
    
    <!-- External Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Tailwind Configuration -->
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
                            goldDark: '#b4945a',
                            cream: '#fdfbf7',
                            text: '#3e2723',
                            border: '#e6ccb2'
                        }
                    },
                    fontFamily: {
                        serif: ['"AdminNumbers"', '"Playfair Display"', 'serif'],
                        sans: ['"Inter"', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- Base Styles -->
    <style>
        /* Force numbers to use a clean sans-serif font even in serif contexts */
        @font-face {
            font-family: 'AdminNumbers';
            src: local('Inter'), local('Segoe UI'), local('Arial'), sans-serif;
            unicode-range: U+0030-0039, U+002C, U+002E, U+0025, U+20AB; /* 0-9, comma, dot, %, ₫ */
        }

        body { font-family: 'Inter', sans-serif; background-color: #FDFBF7; }
        h1, h2, h3, h4, h5, h6 { font-family: 'AdminNumbers', 'Playfair Display', serif; }
        
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.05); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(212, 175, 55, 0.3); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(212, 175, 55, 0.5); }

        /* Datatable Styling Override */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e6ccb2 !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            outline: none !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4a0e12 !important;
            color: #d4af37 !important;
            border: 1px solid #4a0e12 !important;
            border-radius: 8px !important;
        }

        /* Sticky Table Columns */
        .sticky-left {
            position: sticky !important;
            left: 0;
            z-index: 10;
            background: white !important;
        }
        .sticky-right {
            position: sticky !important;
            right: 0;
            z-index: 10;
            background: white !important;
        }
        thead th.sticky-left, thead th.sticky-right {
            z-index: 20;
            background-color: #FDFBF7 !important; /* bg-premium-cream */
        }
        tr:hover td.sticky-left, tr:hover td.sticky-right {
            background-color: #f9fafb !important; /* bg-gray-50 */
        }
        
        /* Shadow indicators for sticky columns */
        .sticky-left { box-shadow: 4px 0 10px -4px rgba(0,0,0,0.1); }
        .sticky-right { box-shadow: -4px 0 10px -4px rgba(0,0,0,0.1); }

        /* Hide scrollbar but keep functionality */
        .custom-scrollbar-hide::-webkit-scrollbar { display: none !important; }
        .custom-scrollbar-hide { -ms-overflow-style: none !important; scrollbar-width: none !important; }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }
    </style>
    @yield('styles')
</head>

<body class="bg-premium-cream min-h-screen">
    <div class="flex flex-col lg:flex-row min-h-screen">
        
        <!-- Sidebar Overlay for Mobile -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-[60] hidden lg:hidden" onclick="toggleSidebar()"></div>

        <!-- Mobile Header -->
        <div class="lg:hidden bg-premium-red p-4 flex items-center justify-between sticky top-0 z-[50] shadow-md">
            <a href="{{ route('admin.index') }}">
                <h1 class="text-xl font-serif font-bold text-premium-gold tracking-widest">{{ $settings->site_brand ?? 'TOTA' }}</h1>
            </a>
            <button onclick="toggleSidebar()" class="text-premium-gold text-2xl focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 h-screen bg-premium-red fixed left-0 top-0 z-[70] shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
            <!-- Sidebar Header -->
            <div class="p-6 border-b border-premium-gold/20 flex-shrink-0">
                <a href="{{ route('home') }}" class="block">
                    <h1 class="text-2xl font-serif font-bold text-premium-gold tracking-widest">{{ $settings->site_brand ?? 'TOTA' }}</h1>
                    <p class="text-[10px] text-premium-goldLight/70 uppercase tracking-[0.2em] mt-1">Admin Panel</p>
                </a>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto p-4 space-y-1 custom-scrollbar">
                <p class="px-4 text-[10px] font-bold text-premium-goldLight/40 uppercase tracking-[0.2em] mb-4">Quản lý hệ thống</p>
                
                @php
                    function getNavClass($routeName) {
                        return Request::routeIs($routeName . '*') 
                            ? 'flex items-center gap-3 px-4 py-3 rounded-lg bg-premium-gold/20 text-premium-gold font-medium' 
                            : 'flex items-center gap-3 px-4 py-3 rounded-lg text-premium-goldLight/70 hover:bg-premium-gold/10 hover:text-premium-gold transition-colors';
                    }
                @endphp

                <a href="{{ route('admin.index') }}" class="{{ getNavClass('admin.index') }}">
                    <i class="fas fa-chart-pie w-5"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ getNavClass('admin.users') }}">
                    <i class="fas fa-users w-5"></i><span>Người dùng</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ getNavClass('admin.products') }}">
                    <i class="fas fa-box w-5"></i><span>Sản phẩm</span>
                </a>
                <a href="{{ route('admin.coupons.index') }}" class="{{ getNavClass('admin.coupons') }}">
                    <i class="fas fa-ticket-alt w-5"></i><span>Mã giảm giá</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="{{ getNavClass('admin.orders') }}">
                    <i class="fas fa-shopping-cart w-5"></i><span>Đơn hàng</span>
                </a>
                <a href="{{ route('admin.deposits.index') }}" class="{{ getNavClass('admin.deposits') }}">
                    <i class="fas fa-money-bill-wave w-5"></i><span>Nạp tiền</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ getNavClass('admin.categories') }}">
                    <i class="fas fa-folder w-5"></i><span>Danh mục</span>
                </a>
                <a href="{{ route('admin.blogs.index') }}" class="{{ getNavClass('admin.blogs') }}">
                    <i class="fas fa-newspaper w-5"></i><span>Bài viết</span>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="{{ getNavClass('admin.contacts') }}">
                    <i class="fas fa-envelope w-5"></i><span>Liên hệ</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="{{ getNavClass('admin.settings') }}">
                    <i class="fas fa-cog w-5"></i><span>Cài đặt</span>
                </a>
            </nav>
            
            <!-- Sidebar Footer - User Info -->
            <div class="p-4 border-t border-premium-gold/20 flex-shrink-0">
                <div class="flex items-center gap-3 p-3 bg-premium-gold/5 rounded-xl border border-premium-gold/10">
                    <div class="w-10 h-10 rounded-full bg-premium-gold flex items-center justify-center text-premium-red font-bold shadow-inner">
                        {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-premium-gold truncate">{{ auth()->user()->username }}</p>
                        <p class="text-[10px] text-premium-goldLight/50 uppercase tracking-widest">Administrator</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                        @csrf
                        <button type="submit" class="text-premium-goldLight/50 hover:text-premium-gold flex-shrink-0 transition-colors" title="Đăng xuất">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-64 flex flex-col min-h-screen relative min-w-0">
            <!-- Page Content -->
            <div class="flex-1 p-4 lg:p-8 pb-24 lg:pb-32">
                @yield('content')
            </div>

            <!-- Fixed Footer -->
            <footer class="fixed bottom-0 right-0 left-0 lg:left-64 bg-white/90 backdrop-blur-md border-t border-premium-border/30 px-8 py-4 text-center lg:text-left z-40 shadow-[0_-10px_25px_rgba(0,0,0,0.05)]">
                <p class="text-gray-400 text-[10px] lg:text-xs uppercase tracking-widest font-medium">&copy; {{ date('Y') }} {{ $settings->site_brand ?? 'TOTA' }} Admin Control Panel.</p>
            </footer>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: "{{ session('success') }}",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: "{{ session('error') }}",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        function createSlug(str) {
            if (!str) return '';
            str = str.toLowerCase();
            str = str.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            str = str.replace(/[đĐ]/g, 'd');
            str = str.replace(/([^0-9a-z-\s])/g, '');
            str = str.replace(/(\s+)/g, '-');
            str = str.replace(/-+/g, '-');
            str = str.replace(/^-+/g, '');
            str = str.replace(/-+$/g, '');
            return str;
        }
    </script>
    @yield('scripts')
</body>
</html>

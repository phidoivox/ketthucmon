<header class="bg-premium-red border-b border-premium-gold/20 sticky top-0 z-50">
    <div class="container mx-auto px-4 md:px-6 py-4 flex justify-between items-center">
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="lg:hidden text-premium-goldLight hover:text-premium-gold">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Logo -->
        <div class="flex items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if(!empty($settings->site_logo))
                    <img src="{{ str_starts_with($settings->site_logo, 'http') ? $settings->site_logo : asset($settings->site_logo) }}" alt="{{ $settings->site_brand ?? 'TOTA' }}" class="h-10 md:h-12 w-auto object-contain transition-transform group-hover:scale-105">
                @else
                    <div class="flex flex-col">
                        <span class="text-2xl md:text-3xl font-serif font-bold text-premium-gold tracking-widest leading-none">{{ $settings->site_brand ?? 'TOTA' }}</span>
                        <span class="text-[8px] md:text-[10px] font-sans font-normal tracking-[0.3em] text-premium-goldLight opacity-80 uppercase mt-1">Gifts Collection</span>
                    </div>
                @endif
            </a>
        </div>

        <!-- Navigation (Desktop) -->
        <nav class="hidden lg:flex space-x-8 text-sm font-sans font-medium uppercase tracking-wider text-premium-goldLight">
            <!-- Dropdown Sản phẩm -->
            <div class="relative group">
                <button class="hover:text-premium-gold transition-colors py-2 border-b-2 border-transparent group-hover:border-premium-gold flex items-center gap-1 uppercase font-bold">
                    Bộ Sưu Tập <i class="fas fa-chevron-down text-[10px] ml-1 opacity-50 group-hover:rotate-180 transition-transform"></i>
                </button>
                <div class="absolute left-0 top-full pt-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                    <div class="bg-premium-red border border-premium-gold/20 rounded-lg shadow-2xl py-3 overflow-hidden">
                        @foreach($categories as $cat)
                            <a href="{{ route('category', $cat->slug) }}" class="block px-6 py-3 text-xs text-premium-goldLight hover:bg-premium-gold/10 hover:text-premium-gold transition-colors border-b border-premium-gold/5 last:border-0 uppercase tracking-widest font-bold">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('business') }}" class="hover:text-premium-gold transition-colors py-2 border-b-2 border-transparent hover:border-premium-gold">Doanh Nghiệp</a>
            <a href="{{ route('blog.index') }}" class="hover:text-premium-gold transition-colors py-2 border-b-2 border-transparent hover:border-premium-gold">Blog</a>
            <a href="{{ route('about') }}" class="hover:text-premium-gold transition-colors py-2 border-b-2 border-transparent hover:border-premium-gold">Về TOTA</a>
            <a href="{{ route('contact.index') }}" class="hover:text-premium-gold transition-colors py-2 border-b-2 border-transparent hover:border-premium-gold">Liên Hệ</a>
        </nav>

        <!-- Icons -->
        <div class="flex items-center space-x-4 md:space-x-6 text-premium-goldLight">
            
            <!-- Search Bar (Desktop) -->
            <div class="hidden lg:block relative group">
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm..." 
                        class="bg-premium-gold/10 border border-premium-gold/20 rounded-full py-1.5 pl-4 pr-10 text-xs text-premium-gold placeholder-premium-gold/50 focus:outline-none focus:bg-premium-gold/20 focus:border-premium-gold/40 transition-all w-48 focus:w-64">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-premium-gold/60 hover:text-premium-gold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>
            <!-- Search Icon (Mobile) -->
            <a href="{{ route('search') }}" class="lg:hidden hover:text-premium-gold transition-transform hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </a>

            @auth
                <div class="relative group z-50">
                    <button class="flex items-center gap-2 hover:text-premium-gold transition-transform hover:scale-105">
                        <span class="text-xs font-bold uppercase hidden xl:block max-w-[100px] truncate">{{ auth()->user()->username }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </button>
                    <!-- Dropdown -->
                    <div class="absolute right-0 top-full pt-4 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                        <div class="bg-white rounded-lg shadow-xl border border-premium-gold/20 overflow-hidden text-premium-text">
                            <div class="bg-premium-cream px-4 py-3 border-b border-premium-gold/10">
                                <p class="text-[10px] uppercase tracking-wider text-gray-500 mb-1">Số dư khả dụng</p>
                                <p class="font-serif font-bold text-premium-red text-lg">{{ number_format(auth()->user()->money) }}đ</p>
                            </div>
                            <div class="py-1">
                                @if(auth()->user()->level == 9)
                                    <a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-premium-red font-bold bg-premium-red/5 hover:bg-premium-red/10 transition-colors">
                                        <i class="fas fa-user-shield w-4"></i> Trang quản trị
                                    </a>
                                @endif
                                <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-premium-cream hover:text-premium-red transition-colors">
                                    <i class="fas fa-user-circle w-4"></i> Thông tin cá nhân
                                </a>
                                <a href="{{ route('user.deposit') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-premium-cream hover:text-premium-red transition-colors">
                                    <i class="fas fa-wallet w-4"></i> Nạp tiền tài khoản
                                </a>
                                <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-premium-cream hover:text-premium-red transition-colors">
                                    <i class="fas fa-history w-4"></i> Lịch sử đơn hàng
                                </a>
                            </div>
                            <div class="border-t border-gray-100">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium w-full text-left">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-[10px] md:text-sm font-bold uppercase hover:text-premium-gold transition-colors tracking-wide border border-premium-gold/30 hover:border-premium-gold px-3 md:px-4 py-1.5 rounded-full">
                    Đăng nhập
                </a>
            @endauth
            
            <!-- Wishlist Icon -->
            <div class="relative group/wishlist z-50">
                <a href="{{ route('wishlist.index') }}" class="relative hover:text-premium-gold transition-transform hover:scale-110 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    @auth
                        @php $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count(); @endphp
                        @if($wishlistCount > 0)
                            <span class="absolute -top-2 -right-2 bg-white text-premium-red text-[9px] font-bold rounded-full h-4 w-4 flex items-center justify-center shadow-sm border border-premium-red/10">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    @endauth
                </a>

                <!-- Wishlist Dropdown -->
                <div class="absolute right-0 top-full pt-4 w-72 opacity-0 invisible group-hover/wishlist:opacity-100 group-hover/wishlist:visible transition-all duration-300">
                    <div class="bg-white rounded-lg shadow-2xl border border-premium-gold/20 overflow-hidden text-premium-text">
                        <div class="bg-premium-cream px-4 py-3 border-b border-premium-gold/10 flex justify-between items-center">
                            <h3 class="text-[10px] font-bold uppercase tracking-widest text-premium-red">Yêu thích</h3>
                            @auth
                                <span class="text-[9px] bg-premium-red/10 text-premium-red px-2 py-0.5 rounded-full font-bold">{{ $wishlistCount }} sản phẩm</span>
                            @endauth
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            @auth
                                @php 
                                    $wishlistItems = \App\Models\Wishlist::where('user_id', auth()->id())
                                        ->with('product')
                                        ->latest()
                                        ->take(5)
                                        ->get();
                                @endphp
                                @if($wishlistItems->count() > 0)
                                    <div class="divide-y divide-gray-50">
                                        @foreach($wishlistItems as $item)
                                            <a href="{{ route('product.detail', $item->product->slug) }}" class="flex items-center gap-3 p-3 hover:bg-premium-cream/30 transition-colors">
                                                <img src="{{ $item->product->first_image }}" class="w-12 h-12 object-cover rounded shadow-sm border border-gray-100">
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-[11px] font-bold text-gray-800 truncate uppercase tracking-tight">{{ $item->product->name }}</h4>
                                                    <p class="text-[10px] text-premium-red font-bold mt-0.5">{{ number_format($item->product->price) }}đ</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                    <div class="p-3 bg-gray-50/50">
                                        <a href="{{ route('wishlist.index') }}" class="block w-full text-center py-2 bg-premium-red text-white text-[10px] font-bold uppercase tracking-widest rounded hover:bg-red-700 transition-colors shadow-sm">
                                            Xem tất cả yêu thích
                                        </a>
                                    </div>
                                @else
                                    <div class="p-8 text-center">
                                        <div class="text-premium-gold/20 mb-2">
                                            <i class="fas fa-heart text-3xl"></i>
                                        </div>
                                        <p class="text-[11px] text-gray-400 italic">Danh sách đang trống</p>
                                    </div>
                                @endif
                            @else
                                <div class="p-8 text-center">
                                    <p class="text-[11px] text-gray-500 mb-4">Vui lòng đăng nhập để xem danh sách yêu thích</p>
                                    <a href="{{ route('login') }}" class="inline-block px-5 py-2 border border-premium-gold text-premium-gold text-[10px] font-bold uppercase rounded-full hover:bg-premium-gold hover:text-white transition-all">Đăng nhập ngay</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Icon -->
            <div class="relative group/cart z-50">
                <a href="{{ route('cart.index') }}" class="relative hover:text-premium-gold transition-transform hover:scale-110 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="absolute -top-2 -right-2 bg-premium-gold text-premium-red text-[9px] font-bold rounded-full h-4 w-4 flex items-center justify-center shadow-sm border border-premium-red/10">
                        {{ session('cart') ? count(session('cart')) : 0 }}
                    </span>
                </a>

                <!-- Cart Dropdown -->
                <div class="absolute right-0 top-full pt-4 w-80 opacity-0 invisible group-hover/cart:opacity-100 group-hover/cart:visible transition-all duration-300">
                    <div class="bg-white rounded-lg shadow-2xl border border-premium-gold/20 overflow-hidden text-premium-text">
                        <div class="bg-premium-cream px-4 py-3 border-b border-premium-gold/10 flex justify-between items-center">
                            <h3 class="text-[10px] font-bold uppercase tracking-widest text-premium-red">Giỏ hàng</h3>
                            <span class="text-[9px] bg-premium-gold/20 text-premium-red px-2 py-0.5 rounded-full font-bold">{{ session('cart') ? count(session('cart')) : 0 }} sản phẩm</span>
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            @if(session('cart') && count(session('cart')) > 0)
                                <div class="divide-y divide-gray-50">
                                    @php $total = 0; @endphp
                                    @foreach(session('cart') as $id => $details)
                                        @php $total += $details['price'] * $details['quantity']; @endphp
                                        <div class="flex items-center gap-3 p-3 hover:bg-premium-cream/30 transition-colors">
                                            <img src="{{ $details['image'] }}" class="w-12 h-12 object-cover rounded shadow-sm border border-gray-100">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-[11px] font-bold text-gray-800 truncate uppercase tracking-tight">{{ $details['name'] }}</h4>
                                                <div class="flex justify-between items-center mt-1">
                                                    <span class="text-[10px] text-gray-500 font-medium">SL: {{ $details['quantity'] }}</span>
                                                    <span class="text-[10px] text-premium-red font-bold">{{ number_format($details['price']) }}đ</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="p-4 bg-premium-cream/20 border-t border-premium-gold/10">
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Tổng cộng:</span>
                                        <span class="text-sm font-bold text-premium-red">{{ number_format($total) }}đ</span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="{{ route('cart.index') }}" class="text-center py-2.5 border border-premium-red text-premium-red text-[10px] font-bold uppercase tracking-widest rounded hover:bg-premium-red hover:text-white transition-all shadow-sm">
                                            Xem giỏ hàng
                                        </a>
                                        <a href="{{ route('cart.checkout') }}" class="text-center py-2.5 bg-premium-red text-white text-[10px] font-bold uppercase tracking-widest rounded hover:bg-red-700 transition-all shadow-sm">
                                            Thanh toán
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="p-10 text-center">
                                    <div class="text-premium-gold/20 mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <p class="text-[11px] text-gray-400 italic">Giỏ hàng đang trống</p>
                                    <a href="{{ route('home') }}" class="mt-4 inline-block text-[10px] font-bold text-premium-red uppercase border-b border-premium-red/30 hover:border-premium-red transition-all">Mua sắm ngay</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu" class="fixed inset-0 z-[60] lg:hidden hidden">
        <div id="mobile-menu-overlay" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
        <div class="absolute left-0 top-0 bottom-0 w-3/4 max-w-sm bg-premium-red border-r border-premium-gold/20 flex flex-col p-6">
            <div class="flex justify-between items-center mb-10">
                <span class="text-xl font-serif font-bold text-premium-gold tracking-widest">MENU</span>
                <button id="close-menu" class="text-premium-goldLight hover:text-premium-gold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="flex flex-col space-y-6 text-lg font-sans font-medium uppercase tracking-wider text-premium-goldLight">
                <!-- Accordion Sản phẩm Mobile -->
                <div class="space-y-4">
                    <button onclick="document.getElementById('mobile-categories').classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-180')" 
                            class="w-full flex items-center justify-between hover:text-premium-gold transition-colors py-2 border-b border-premium-gold/10 uppercase">
                        Sản phẩm <i class="fas fa-chevron-down text-sm transition-transform duration-300"></i>
                    </button>
                    <div id="mobile-categories" class="hidden pl-4 flex flex-col space-y-4 border-l border-premium-gold/20">
                        @foreach($categories as $cat)
                            <a href="{{ route('category', $cat->slug) }}" class="text-sm text-premium-goldLight/80 hover:text-premium-gold lowercase first-letter:uppercase">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('business') }}" class="hover:text-premium-gold transition-colors py-2 border-b border-premium-gold/10">Doanh Nghiệp</a>
                <a href="{{ route('blog.index') }}" class="hover:text-premium-gold transition-colors py-2 border-b border-premium-gold/10">Blog</a>
                <a href="{{ route('about') }}" class="hover:text-premium-gold transition-colors py-2 border-b border-premium-gold/10">Về TOTA</a>
                <a href="{{ route('contact.index') }}" class="hover:text-premium-gold transition-colors py-2 border-b border-premium-gold/10">Liên Hệ</a>
            </nav>
        </div>
    </div>
</header>

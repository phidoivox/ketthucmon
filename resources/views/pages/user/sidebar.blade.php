@php $GetUser = auth()->user(); @endphp
<div class="lg:col-span-1">
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-premium-gold/10 sticky top-24">
        <div class="text-center mb-6 pb-6 border-b border-gray-100">
            <div class="w-20 h-20 bg-premium-red rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-premium-gold text-3xl font-bold uppercase">
                    {{ substr($GetUser->username, 0, 1) }}
                </span>
            </div>
            <h3 class="font-bold text-lg text-premium-text">{{ $GetUser->username }}</h3>
            <p class="text-sm text-gray-500">Thành viên từ {{ $GetUser->created_at->format('d/m/Y') }}</p>
        </div>

        <div class="bg-gradient-to-r from-premium-red to-premium-redLight rounded-xl p-4 mb-6">
            <p class="text-premium-goldLight text-xs uppercase tracking-wider mb-1">Số dư tài khoản</p>
            <p class="text-premium-gold text-2xl font-bold">{{ number_format($GetUser->money) }}đ</p>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ $active_sidebar == 'profile' ? 'bg-premium-cream text-premium-red font-medium' : 'hover:bg-gray-50 text-gray-600 transition-colors' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                Thông tin cá nhân
            </a>
            <a href="{{ route('user.change_password') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ $active_sidebar == 'change_password' ? 'bg-premium-cream text-premium-red font-medium' : 'hover:bg-gray-50 text-gray-600 transition-colors' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                Đổi mật khẩu
            </a>
            <a href="{{ route('user.deposit') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ $active_sidebar == 'deposit' ? 'bg-premium-cream text-premium-red font-medium' : 'hover:bg-green-50 text-green-600 transition-colors' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Nạp tiền
            </a>
            <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ $active_sidebar == 'history' ? 'bg-premium-cream text-premium-red font-medium' : 'hover:bg-gray-50 text-gray-600 transition-colors' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                Lịch sử đơn hàng
            </a>
            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ $active_sidebar == 'wishlist' ? 'bg-premium-cream text-premium-red font-medium' : 'hover:bg-gray-50 text-gray-600 transition-colors' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                Sản phẩm yêu thích
            </a>
            <form action="{{ route('logout') }}" method="POST" class="block">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-50 text-red-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Đăng xuất
                </button>
            </form>
        </nav>
    </div>
</div>


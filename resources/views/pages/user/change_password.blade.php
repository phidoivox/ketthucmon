@extends('layouts.app')

@section('content')
<main class="bg-premium-cream min-h-screen pb-20 pt-10">
    <div class="container mx-auto px-6">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8 font-sans">
            <a href="{{ route('home') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="{{ route('user.profile') }}" class="hover:text-premium-red transition-colors">Tài khoản</a>
            <span class="mx-2">/</span>
            <span class="text-premium-red font-bold">Đổi mật khẩu</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-premium-text mb-4">Mật Khẩu & Bảo Mật</h1>
            <div class="w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                @include('pages.user.sidebar', ['active_sidebar' => 'change_password'])
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                    <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 flex items-center gap-3">
                        <i class="fas fa-shield-alt text-premium-gold"></i> Thiết Lập Mật Khẩu
                    </h2>

                    <form method="POST" action="{{ route('user.change_password') }}" class="space-y-6">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold transition-all">
                                @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                                <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold transition-all">
                                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu mới</label>
                                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold transition-all">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <button type="submit" class="px-8 py-3 bg-premium-red text-premium-gold font-bold rounded-lg hover:bg-premium-redLight transition-all shadow-lg hover:scale-[1.02]">
                                Cập nhật mật khẩu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

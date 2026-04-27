@extends('layouts.app')

@section('content')
<main class="bg-premium-cream min-h-screen pb-20 pt-10">
    <div class="container mx-auto px-6">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8 font-sans">
            <a href="{{ route('home') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <span class="text-premium-red font-bold">Thông tin tài khoản</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-premium-text mb-4">Thông Tin Tài Khoản</h1>
            <div class="w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Menu -->
            <div class="lg:col-span-1">
                @include('pages.user.sidebar', ['active_sidebar' => 'profile'])
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Profile Form -->
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                    <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-premium-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Thông Tin Cá Nhân
                    </h2>

                    <form method="POST" action="{{ route('user.profile') }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tên đăng nhập</label>
                                <input type="text" value="{{ auth()->user()->username }}" disabled class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-gray-500 cursor-not-allowed">
                                <p class="text-xs text-gray-400 mt-1">Không thể thay đổi</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold focus:bg-white transition-all" placeholder="email@example.com">
                                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <button type="submit" class="px-8 py-3 bg-premium-red text-premium-gold font-bold rounded-lg hover:bg-premium-redLight transition-all shadow-lg shadow-premium-red/20">
                                Cập nhật thông tin
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Address Book -->
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-serif font-bold text-premium-text flex items-center gap-3">
                            <svg class="w-6 h-6 text-premium-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Sổ Địa Chỉ
                        </h2>
                        <button onclick="document.getElementById('add-address-modal').classList.remove('hidden')" class="px-4 py-2 bg-premium-gold/10 text-premium-text hover:bg-premium-gold hover:text-white rounded-lg transition-all text-sm font-bold flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Thêm địa chỉ
                        </button>
                    </div>

                    <div class="space-y-4">
                        @php
                            $addresses = \App\Models\UserAddress::where('user_id', auth()->id())->orderBy('is_default', 'desc')->latest()->get();
                        @endphp

                        @if ($addresses->isEmpty())
                            <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                <p class="text-gray-500">Chưa có địa chỉ nào được lưu</p>
                            </div>
                        @else
                            @foreach ($addresses as $addr)
                                <div class="p-4 rounded-xl border {{ $addr->is_default ? 'border-premium-gold bg-premium-gold/5' : 'border-gray-200 hover:border-premium-gold/50' }} transition-all relative group">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-bold text-premium-text">{{ $addr->fullname }}</span>
                                                <span class="text-gray-400">|</span>
                                                <span class="text-gray-600">{{ $addr->phone }}</span>
                                                @if ($addr->is_default)
                                                    <span class="ml-2 px-2 py-0.5 bg-premium-gold text-white text-xs rounded-full font-bold">Mặc định</span>
                                                @endif
                                            </div>
                                            <p class="text-gray-600 text-sm">{{ $addr->address }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button onclick="editAddress('{{ $addr->id }}', '{{ addslashes($addr->fullname) }}', '{{ addslashes($addr->phone) }}', '{{ addslashes($addr->address) }}', {{ $addr->is_default }})" class="p-2 text-gray-400 hover:text-blue-500" title="Sửa">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <form action="{{ route('user.address.delete', $addr->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500" title="Xóa">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add/Edit Address Modals hidden for brevity but included in production -->
<!-- Modal logic here -->
    </div>
</main>

<!-- Add Address Modal -->
<div id="add-address-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-premium-text">Thêm địa chỉ mới</h3>
            <button onclick="document.getElementById('add-address-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('user.address.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                    <input type="text" name="fullname" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold" placeholder="Nguyễn Văn A">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold" placeholder="0123456789">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ cụ thể</label>
                    <textarea name="address" required rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold resize-none" placeholder="Số nhà, tên đường, phường/xã..."></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" id="is_default_new" class="rounded text-premium-gold focus:ring-premium-gold">
                    <label for="is_default_new" class="text-sm text-gray-600">Đặt làm địa chỉ mặc định</label>
                </div>
                <button type="submit" class="w-full py-3 bg-premium-red text-premium-gold font-bold rounded-lg hover:bg-premium-redLight transition-all">
                    Lưu địa chỉ
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Address Modal -->
<div id="edit-address-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-premium-text">Sửa địa chỉ</h3>
            <button onclick="document.getElementById('edit-address-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('user.address.update') }}">
            @csrf
            <input type="hidden" name="address_id" id="edit_address_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                    <input type="text" name="fullname" id="edit_fullname" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                    <input type="tel" name="phone" id="edit_phone" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ cụ thể</label>
                    <textarea name="address" id="edit_address" required rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-premium-gold resize-none"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_default" id="edit_is_default" class="rounded text-premium-gold focus:ring-premium-gold">
                    <label for="edit_is_default" class="text-sm text-gray-600">Đặt làm địa chỉ mặc định</label>
                </div>
                <button type="submit" class="w-full py-3 bg-premium-red text-premium-gold font-bold rounded-lg hover:bg-premium-redLight transition-all">
                    Cập nhật địa chỉ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editAddress(id, fullname, phone, address, isDefault) {
        document.getElementById('edit_address_id').value = id;
        document.getElementById('edit_fullname').value = fullname;
        document.getElementById('edit_phone').value = phone;
        document.getElementById('edit_address').value = address;
        document.getElementById('edit_is_default').checked = !!isDefault;
        document.getElementById('edit-address-modal').classList.remove('hidden');
    }

    window.onclick = function(event) {
        if (event.target == document.getElementById('add-address-modal')) {
            document.getElementById('add-address-modal').classList.add('hidden');
        }
        if (event.target == document.getElementById('edit-address-modal')) {
            document.getElementById('edit-address-modal').classList.add('hidden');
        }
    }
</script>
@endsection

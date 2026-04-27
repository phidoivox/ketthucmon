@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('styles')
@endsection

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Quản lý người dùng</h1>
            <p class="text-gray-500 mt-1">Tổng quan và quản lý thành viên hệ thống</p>
        </div>
    </header>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng thành viên</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="fas fa-wallet text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng số dư</p>
                <p class="text-2xl font-serif font-bold text-premium-red mt-1">{{ number_format($stats['money']) }}đ</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-user-check text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đang hoạt động</p>
                <p class="text-2xl font-serif font-bold text-emerald-600 mt-1">{{ number_format($stats['active']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-600">
                <i class="fas fa-user-slash text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đã khóa</p>
                <p class="text-2xl font-serif font-bold text-slate-600 mt-1">{{ number_format($stats['banned']) }}</p>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-premium-border">
        <form method="GET" class="flex flex-col lg:flex-row gap-4" id="searchForm">
            <div class="flex-1 relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Tìm theo Username, Email, IP..."
                    class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl pl-12 pr-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-premium-gold transition-colors"></i>
            </div>

            <div class="flex flex-wrap md:flex-nowrap gap-3">
                <select name="role"
                    class="h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer text-xs font-bold uppercase tracking-widest min-w-[140px]">
                    <option value="">Mọi vai trò</option>
                    <option value="0" {{ request('role') === '0' ? 'selected' : '' }}>Thành viên</option>
                    <option value="9" {{ request('role') === '9' ? 'selected' : '' }}>Quản trị viên</option>
                </select>

                <select name="status"
                    class="h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer text-xs font-bold uppercase tracking-widest min-w-[140px]">
                    <option value="">Mọi trạng thái</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Đã khóa</option>
                </select>

                <button type="submit"
                    class="h-12 px-8 bg-premium-red text-premium-gold rounded-xl font-bold uppercase text-[10px] tracking-widest hover:bg-premium-redLight transition-all shadow-lg shadow-premium-red/20">
                    Lọc dữ liệu
                </button>

                @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.users.index') }}"
                        class="h-12 w-12 flex items-center justify-center bg-gray-100 text-gray-400 rounded-xl hover:bg-gray-200 transition-all">
                        <i class="fas fa-undo text-xs"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users List -->
    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden">
        <!-- Mobile View -->
        <div class="grid grid-cols-1 gap-4 p-4 lg:hidden">
            @forelse($users as $user)
                <div class="bg-gray-50/50 border border-gray-100 rounded-2xl p-4 relative group">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-premium-red flex items-center justify-center text-premium-gold font-bold text-lg shadow-sm">
                            {{ strtoupper(substr($user->username, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-premium-text truncate uppercase tracking-tight">{{ $user->username }}</h3>
                            <p class="text-[10px] text-gray-400 truncate">{{ $user->email }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold {{ $user->level == 9 ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }}">
                                {{ $user->level == 9 ? 'ADMIN' : 'MEMBER' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 py-3 border-y border-gray-100/50 mb-4">
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Số dư</p>
                            <p class="text-sm font-bold text-premium-red font-mono">{{ number_format($user->money) }}đ</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Trạng thái</p>
                            @if($user->ban == 1)
                                <span class="text-[9px] font-bold text-rose-600 uppercase">Đã khóa</span>
                            @else
                                <span class="text-[9px] font-bold text-emerald-600 uppercase">Hoạt động</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-[9px] text-gray-400 font-mono">
                            IP: {{ $user->ip ?? 'N/A' }}
                        </div>
                        <div class="flex gap-2">
                            <button onclick="fetchAndEditUser({{ $user->id }})" 
                                class="w-8 h-8 rounded-lg bg-white border border-gray-100 text-blue-600 shadow-sm flex items-center justify-center">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                            <button onclick="confirmAndDeleteUser({{ $user->id }}, '{{ $user->username }}')" 
                                class="w-8 h-8 rounded-lg bg-white border border-gray-100 text-red-600 shadow-sm flex items-center justify-center">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users-slash text-2xl text-gray-200"></i>
                    </div>
                    <p class="text-gray-400 font-serif italic text-base">Không tìm thấy người dùng nào phù hợp.</p>
                </div>
            @endforelse
        </div>

        <!-- Desktop View -->
        <div class="hidden lg:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left">Thành viên</th>
                        <th class="px-6 py-5 border-b border-gray-50">Số dư</th>
                        <th class="px-6 py-5 border-b border-gray-50">Địa chỉ IP</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-center">Vai trò</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-center">Trạng thái</th>
                        <th class="px-6 py-5 border-b border-gray-50">Tham gia</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-premium-red flex items-center justify-center text-premium-gold font-bold text-xs shadow-sm flex-shrink-0">
                                        {{ strtoupper(substr($user->username, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-premium-text truncate uppercase tracking-tight">{{ $user->username }}</p>
                                        <p class="text-[10px] text-gray-400 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-premium-red font-mono">{{ number_format($user->money) }}đ</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] font-mono text-gray-400 bg-gray-100 px-2 py-1 rounded border border-gray-200/50">
                                    {{ $user->ip ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[9px] font-bold {{ $user->level == 9 ? 'bg-rose-100 text-rose-600' : 'bg-slate-100 text-slate-600' }} uppercase tracking-widest">
                                    {{ $user->level == 9 ? 'Admin' : 'Member' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($user->ban == 1)
                                    <span class="inline-flex items-center gap-1.5 text-rose-600 font-bold text-[10px] uppercase">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span> Khóa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-emerald-600 font-bold text-[10px] uppercase">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Live
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-[10px] text-gray-400 font-mono italic">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center justify-end gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                    <button onclick="fetchAndEditUser({{ $user->id }})" 
                                        class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    <button onclick="confirmAndDeleteUser({{ $user->id }}, '{{ $user->username }}')" 
                                        class="w-9 h-9 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                                        <i class="fas fa-users-slash text-2xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic text-base">Không tìm thấy người dùng nào phù hợp.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="modal" class="fixed inset-0 bg-premium-red/20 z-[100] hidden backdrop-blur-md items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-xl shadow-2xl max-h-[90vh] flex flex-col transform transition-all scale-95 opacity-0 overflow-hidden border border-white/20" id="modalContent">
        <!-- Modal Header -->
        <div class="p-8 border-b border-gray-100 flex-shrink-0 relative">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-6 h-[2px] bg-premium-red"></span>
                        <span class="text-[10px] font-bold text-premium-red uppercase tracking-[0.2em]">Cập nhật tài khoản</span>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-premium-text uppercase tracking-tight" id="displayUsername">Username</h2>
                </div>
                <button onclick="closeModal()"
                    class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-rose-50 hover:text-rose-500 flex items-center justify-center transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <form id="userForm" class="p-8 space-y-6 overflow-y-auto custom-scrollbar bg-white">
            @csrf
            @method('PUT')
            <input type="hidden" id="uId">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Email -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Địa chỉ Email</label>
                    <div class="relative">
                        <input type="email" name="email" id="uEmail" required
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium">
                        <i class="fas fa-envelope absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                    </div>
                </div>

                <!-- Money -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Số dư (VNĐ)</label>
                    <div class="relative">
                        <input type="number" name="money" id="uMoney"
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-mono font-bold text-premium-red">
                        <i class="fas fa-coins absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                    </div>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Quyền hạn</label>
                    <select name="level" id="uLevel" required
                        class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer transition-all text-sm font-bold uppercase tracking-widest text-premium-text">
                        <option value="0">Thành viên</option>
                        <option value="9">Admin</option>
                    </select>
                </div>
            </div>

            <!-- Status Section -->
            <div class="p-5 bg-gray-50/50 rounded-2xl border border-gray-100">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Trạng thái hoạt động</label>
                <div class="flex gap-8">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" name="ban" value="0" id="radioActive" class="w-5 h-5 text-emerald-600 focus:ring-emerald-500 accent-emerald-600">
                        <span class="text-sm font-bold text-gray-500 group-hover:text-emerald-600 transition-colors uppercase tracking-tight">Bình thường</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" name="ban" value="1" id="radioBanned" class="w-5 h-5 text-rose-600 focus:ring-rose-500 accent-rose-600">
                        <span class="text-sm font-bold text-gray-500 group-hover:text-rose-600 transition-colors uppercase tracking-tight">Khóa tài khoản</span>
                    </label>
                </div>

                <!-- Ban Reason -->
                <div id="banReasonContainer" class="mt-6 hidden animate-fadeIn">
                    <label class="block text-[9px] font-bold text-rose-400 uppercase tracking-widest mb-2">Lý do khóa tài khoản</label>
                    <textarea name="lydo_ban" id="uBanReason" rows="3" placeholder="Nhập lý do chi tiết để thông báo cho người dùng..."
                        class="w-full border border-rose-100 bg-white rounded-xl px-4 py-3 focus:outline-none focus:border-rose-300 text-rose-800 text-sm transition-all"></textarea>
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="button" onclick="closeModal()" 
                    class="flex-1 h-14 bg-gray-50 text-gray-400 rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-gray-100 transition-all">
                    Bỏ qua
                </button>
                <button type="submit"
                    class="flex-[2] h-14 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/20 transition-all transform hover:-translate-y-1 active:translate-y-0">
                    <i class="fas fa-check-circle mr-2"></i>Cập nhật ngay
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const modal = document.getElementById('modal');
    const modalContent = document.getElementById('modalContent');
    const userForm = document.getElementById('userForm');
    const banReasonContainer = document.getElementById('banReasonContainer');

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            userForm.reset();
        }, 300);
    }

    // Toggle ban reason visibility
    document.querySelectorAll('input[name="ban"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value == '1') {
                banReasonContainer.classList.remove('hidden');
            } else {
                banReasonContainer.classList.add('hidden');
            }
        });
    });

    async function fetchAndEditUser(id) {
        try {
            const response = await fetch(`{{ url('Admin/users') }}/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.success) {
                const u = data.user;
                document.getElementById('uId').value = u.id;
                document.getElementById('displayUsername').textContent = u.username;
                document.getElementById('uEmail').value = u.email;
                document.getElementById('uMoney').value = u.money;
                document.getElementById('uLevel').value = u.level;
                
                if (u.ban == 1) {
                    document.getElementById('radioBanned').checked = true;
                    banReasonContainer.classList.remove('hidden');
                } else {
                    document.getElementById('radioActive').checked = true;
                    banReasonContainer.classList.add('hidden');
                }
                document.getElementById('uBanReason').value = u.ban_reason || '';

                openModal();
            }
        } catch (error) {
            Swal.fire('Lỗi', 'Không thể lấy dữ liệu', 'error');
        }
    }

    userForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('uId').value;
        const url = `{{ url('Admin/users') }}/${id}`;
        const formData = new FormData(this);

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                closeModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
            }
        } catch (e) {
            Swal.fire('Lỗi', 'Không thể lưu thông tin', 'error');
        }
    });

    async function confirmAndDeleteUser(id, username) {
        const result = await Swal.fire({
            title: 'Xóa tài khoản?',
            html: `Bạn có chắc chắn muốn xóa người dùng <b>${username}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/users') }}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({ '_method': 'DELETE' })
                });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Đã xóa', data.message, 'success').then(() => window.location.reload());
                } else {
                    Swal.fire('Lỗi', data.message, 'error');
                }
            } catch (e) {
                Swal.fire('Lỗi', 'Không thể xóa người dùng', 'error');
            }
        }
    }
</script>
@endsection

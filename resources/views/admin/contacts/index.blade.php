@extends('layouts.admin')

@section('title', 'Quản lý liên hệ')

@section('styles')
<style>
    /* Sticky columns support */
    @media (min-width: 768px) {
        .sticky-left {
            position: sticky;
            left: 0;
            z-index: 20;
            background: white;
            box-shadow: 4px 0 24px -4px rgba(0,0,0,0.05);
        }
        .sticky-right {
            position: sticky;
            right: 0;
            z-index: 20;
            background: white;
            box-shadow: -4px 0 24px -4px rgba(0,0,0,0.05);
        }
        thead th.sticky-left, thead th.sticky-right {
            background-color: #FDFBF7 !important; /* bg-premium-cream */
        }
        tr:hover td.sticky-left, tr:hover td.sticky-right {
            background-color: #f9fafb !important; /* bg-gray-50 */
        }
    }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Hộp thư liên hệ</h1>
            <p class="text-gray-500 mt-1">Quản lý phản hồi và yêu cầu từ khách hàng</p>
        </div>
    </header>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-inbox text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng yêu cầu</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="fas fa-comment-dots text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Chưa xử lý</p>
                <p class="text-2xl font-serif font-bold text-premium-red mt-1">{{ number_format($stats['new']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-reply-all text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đã phản hồi</p>
                <p class="text-2xl font-serif font-bold text-emerald-600 mt-1">{{ number_format($stats['replied']) }}</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Tìm theo Tên, Email, SĐT hoặc Nội dung yêu cầu..."
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl pl-12 pr-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium">
                <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-premium-gold transition-colors"></i>
            </div>

            <div class="lg:w-64 relative group">
                <select name="status"
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl px-5 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer transition-all text-sm font-bold uppercase tracking-widest text-premium-text">
                    <option value="">Tất cả trạng thái</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Chưa đọc</option>
                    <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Đã xem</option>
                    <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Đã phản hồi</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="h-14 px-8 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/10 transition-all flex items-center justify-center gap-2 whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-sliders-h"></i> Lọc dữ liệu
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.contacts.index') }}"
                        class="h-14 w-14 flex items-center justify-center bg-gray-50 text-gray-400 rounded-2xl hover:bg-rose-50 hover:text-rose-500 transition-all border border-gray-100"
                        title="Xóa bộ lọc">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Contacts List -->
    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden">
        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left bg-premium-cream/30">Người gửi</th>
                        <th class="px-6 py-5 border-b border-gray-50">Thông tin liên hệ</th>
                        <th class="px-6 py-5 border-b border-gray-50">Nội dung tóm tắt</th>
                        <th class="px-6 py-5 border-b border-gray-50">Trạng thái</th>
                        <th class="px-6 py-5 border-b border-gray-50">Thời gian</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right bg-premium-cream/30">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @php
                        $statusMap = [
                            'new' => ['label' => 'Tin nhắn mới', 'class' => 'bg-amber-50 text-amber-600 border-amber-100', 'icon' => 'fa-bell'],
                            'read' => ['label' => 'Đã xem', 'class' => 'bg-blue-50 text-blue-600 border-blue-100', 'icon' => 'fa-eye'],
                            'replied' => ['label' => 'Đã phản hồi', 'class' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'icon' => 'fa-reply']
                        ];
                    @endphp
                    @forelse($contacts as $contact)
                        @php $s = $statusMap[$contact->status] ?? $statusMap['new']; @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors group {{ $contact->status === 'new' ? 'bg-amber-50/10' : '' }}">
                            <td class="px-6 py-5 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="font-bold text-premium-text uppercase tracking-tight">{{ $contact->name }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-[10px] text-gray-500 font-mono tracking-tighter">{{ $contact->email }}</div>
                                <div class="text-[10px] text-premium-gold mt-1 font-bold tracking-widest">{{ $contact->phone }}</div>
                            </td>
                            <td class="px-6 py-5 text-gray-400 text-xs italic max-w-[250px] truncate" title="{{ $contact->message }}">
                                "{{ $contact->message ?: 'Không có nội dung tin nhắn...' }}"
                            </td>
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[9px] font-bold border {{ $s['class'] }} uppercase tracking-widest">
                                    <i class="fas {{ $s['icon'] }}"></i> {{ $s['label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-gray-400 text-[10px] font-bold uppercase tracking-widest">
                                {{ $contact->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-5 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center justify-end gap-2 opacity-30 group-hover:opacity-100 transition-opacity">
                                    <button onclick="viewContactDetail({{ $contact->id }})"
                                        class="w-9 h-9 rounded-xl bg-gray-50 text-gray-600 hover:bg-premium-text hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                    <button onclick="confirmAndDeleteContact({{ $contact->id }}, '{{ $contact->name }}')"
                                        class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                                        <i class="fas fa-inbox text-2xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic text-base">Hộp thư hiện đang trống.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View (Cards) -->
        <div class="grid grid-cols-1 gap-4 p-4 lg:hidden">
            @forelse($contacts as $contact)
                @php $s = $statusMap[$contact->status] ?? $statusMap['new']; @endphp
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm relative overflow-hidden group {{ $contact->status === 'new' ? 'border-l-4 border-l-premium-red' : '' }}">
                    <div class="flex justify-between items-start mb-3">
                        <div class="text-sm font-bold text-premium-text uppercase">{{ $contact->name }}</div>
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold border {{ $s['class'] }} uppercase">
                            {{ $s['label'] }}
                        </span>
                    </div>
                    <div class="text-[10px] text-gray-400 mb-4 truncate font-mono">
                         {{ $contact->email }} • {{ $contact->phone }}
                    </div>
                    <p class="text-xs text-gray-500 mb-4 line-clamp-2 italic">"{{ $contact->message }}"</p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-50">
                        <div class="text-[10px] text-gray-400">{{ $contact->created_at->format('d/m/Y H:i') }}</div>
                        <div class="flex gap-2">
                             <button onclick="viewContactDetail({{ $contact->id }})"
                                class="w-8 h-8 rounded-lg bg-gray-50 text-gray-600 flex items-center justify-center">
                                <i class="fas fa-eye text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-inbox text-2xl text-gray-200"></i>
                    </div>
                    <p class="text-gray-400 font-serif italic text-base">Hộp thư hiện đang trống.</p>
                </div>
            @endforelse
        </div>

        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $contacts->links() }}
        </div>
    </div>
</div>

<!-- Contact Detail Modal -->
<div id="detailModal" class="fixed inset-0 bg-black/60 z-[100] hidden backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-xl shadow-2xl max-h-[90vh] flex flex-col transform transition-all scale-95 opacity-0" id="detailModalContent">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-xl font-serif font-bold text-premium-text">Nội dung liên hệ</h2>
                <p class="text-sm text-gray-500 mt-1">Chi tiết yêu cầu hỗ trợ</p>
            </div>
            <button onclick="closeDetailModal()"
                class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-gray-100 hover:text-gray-600 flex items-center justify-center transition-colors">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <div class="p-6 space-y-6 overflow-y-auto custom-scrollbar flex-1" id="detailBody">
            <!-- Content -->
        </div>

        <div class="p-6 border-t border-gray-100 flex-shrink-0 flex gap-3 bg-gray-50/30 rounded-b-2xl">
            <div class="flex-1"></div>
            <button id="replyBtn" class="px-6 py-2.5 bg-premium-red text-premium-gold rounded-xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-lg shadow-premium-red/20 transition-all">
                <i class="fas fa-paper-plane mr-2"></i>Gửi phản hồi
            </button>
            <button onclick="closeDetailModal()" class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 font-bold uppercase tracking-widest text-[10px] transition-all">Đóng</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const detailModal = document.getElementById('detailModal');
    const detailModalContent = document.getElementById('detailModalContent');
    const detailBody = document.getElementById('detailBody');

    function closeDetailModal() {
        detailModalContent.classList.remove('scale-100', 'opacity-100');
        detailModalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
        }, 300);
    }

    async function viewContactDetail(id) {
        try {
            const response = await fetch(`{{ url('Admin/contacts') }}/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.success) {
                const c = data.contact;
                
                detailBody.innerHTML = `
                    <div class="space-y-6">
                        <div class="bg-premium-cream/50 rounded-xl p-4 border border-premium-gold/10">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Thông tin người gửi</p>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-xs text-gray-400">Họ và tên</p>
                                    <p class="font-bold text-premium-text uppercase text-sm">${c.name}</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-400">Email</p>
                                        <p class="text-xs font-mono text-gray-600">${c.email}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Số điện thoại</p>
                                        <p class="text-xs font-bold text-gray-600 tracking-widest">${c.phone}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Nội dung tin nhắn</p>
                            <div class="bg-white border border-gray-100 rounded-xl p-4 min-h-[80px] text-sm text-gray-600 leading-relaxed italic">
                                "${c.message || 'Không có nội dung tin nhắn.'}"
                            </div>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Phản hồi của quản trị viên</p>
                            <textarea id="replyMessage" rows="4" 
                                class="w-full border border-gray-100 bg-gray-50 rounded-xl p-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium"
                                placeholder="Nhập nội dung phản hồi tại đây...">${c.reply || ''}</textarea>
                        </div>

                        <div class="flex items-center gap-4 justify-end">
                            <div class="flex items-center gap-2 text-[10px] text-gray-400">
                                <i class="far fa-clock"></i>
                                Gửi lúc: ${new Date(c.created_at).toLocaleString('vi-VN')}
                            </div>
                            ${c.replied_at ? `
                            <div class="flex items-center gap-2 text-[10px] text-emerald-600 font-bold uppercase tracking-widest">
                                <i class="fas fa-check-circle"></i>
                                Phản hồi: ${new Date(c.replied_at).toLocaleString('vi-VN')}
                            </div>
                            ` : ''}
                        </div>
                    </div>
                `;

                document.getElementById('replyBtn').onclick = async () => {
                    const reply = document.getElementById('replyMessage').value;
                    if(!reply) {
                        Swal.fire('Chú ý', 'Vui lòng nhập nội dung phản hồi', 'warning');
                        return;
                    }
                    await submitReply(id, reply);
                };

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
                setTimeout(() => {
                    detailModalContent.classList.remove('scale-95', 'opacity-0');
                    detailModalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
        } catch (e) {
            Swal.fire('Lỗi', 'Không thể lấy dữ liệu', 'error');
        }
    }

    async function submitReply(id, reply) {
        try {
            const response = await fetch(`{{ url('Admin/contacts') }}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'PUT',
                    reply: reply
                })
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Thành công', data.message, 'success').then(() => {
                    closeDetailModal();
                    window.location.reload();
                });
            }
        } catch(e) {
            Swal.fire('Lỗi', 'Không thể gửi phản hồi', 'error');
        }
    }

    async function updateContactStatus(id, status) {
        try {
            const response = await fetch(`{{ url('Admin/contacts') }}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _method: 'PUT',
                    status: status
                })
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Thành công', data.message, 'success').then(() => window.location.reload());
            }
        } catch(e) {
            Swal.fire('Lỗi', 'Không thể cập nhật', 'error');
        }
    }

    async function confirmAndDeleteContact(id, name) {
        const result = await Swal.fire({
            title: 'Xóa yêu cầu?',
            html: `Bạn có chắc muốn xóa liên hệ của <b>${name}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/contacts') }}/${id}`, {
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
                }
            } catch(e) {
                Swal.fire('Lỗi', 'Không thể xóa', 'error');
            }
        }
    }
</script>
@endsection

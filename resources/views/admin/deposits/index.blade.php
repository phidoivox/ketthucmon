@extends('layouts.admin')

@section('title', 'Quản lý nạp tiền')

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
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Lịch sử nạp tiền</h1>
            <p class="text-gray-500 mt-1">Quản lý và phê duyệt giao dịch nạp tiền</p>
        </div>
    </header>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-coins text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Doanh thu nạp</p>
                <p class="text-xl font-bold text-premium-text mt-1">{{ number_format($stats['total_amount']) }}đ</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-history text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đang chờ</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($stats['pending']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-check-double text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Thành công</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($stats['completed']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="fas fa-ban text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Thất bại</p>
                <p class="text-2xl font-bold text-rose-600 mt-1">{{ number_format($stats['cancelled']) }}</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Tìm theo Mã giao dịch hoặc Username người nạp..."
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl pl-12 pr-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium">
                <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-premium-gold transition-colors"></i>
            </div>

            <div class="lg:w-64 relative group">
                <select name="status"
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl px-5 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer transition-all text-sm font-bold uppercase tracking-widest text-premium-text">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Thành công</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="h-14 px-8 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/10 transition-all flex items-center justify-center gap-2 whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-sliders-h"></i> Lọc dữ liệu
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.deposits.index') }}"
                        class="h-14 w-14 flex items-center justify-center bg-gray-50 text-gray-400 rounded-2xl hover:bg-rose-50 hover:text-rose-500 transition-all border border-gray-100"
                        title="Xóa bộ lọc">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Deposits List -->
    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden">
        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left bg-premium-cream/30">Giao dịch</th>
                        <th class="px-6 py-5 border-b border-gray-50">Khách hàng</th>
                        <th class="px-6 py-5 border-b border-gray-50">Số tiền</th>
                        <th class="px-6 py-5 border-b border-gray-50">Nội dung chuyển khoản</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-center">Trạng thái</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right bg-premium-cream/30">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @php
                        $statusMap = [
                            'pending' => ['label' => 'Đang chờ', 'class' => 'bg-amber-50 text-amber-600 border-amber-100', 'icon' => 'fa-clock'],
                            'completed' => ['label' => 'Thành công', 'class' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'icon' => 'fa-check-double'],
                            'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-rose-50 text-rose-600 border-rose-100', 'icon' => 'fa-ban'],
                            'expired' => ['label' => 'Hết hạn', 'class' => 'bg-gray-50 text-gray-500 border-gray-100', 'icon' => 'fa-hourglass-end']
                        ];
                    @endphp
                    @forelse($deposits as $deposit)
                        @php $s = $statusMap[$deposit->status] ?? $statusMap['pending']; @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors group {{ $deposit->status === 'pending' ? 'bg-amber-50/10' : '' }}">
                            <td class="px-6 py-5 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="font-bold text-premium-red font-mono tracking-tighter">{{ $deposit->deposit_code }}</div>
                                <div class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-widest">{{ $deposit->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="font-bold text-premium-text uppercase tracking-tight">{{ $deposit->user->username ?? 'N/A' }}</div>
                                <div class="text-[10px] text-gray-400 mt-1 truncate max-w-[150px] font-mono">{{ $deposit->user->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-5 font-black text-emerald-600 text-lg">
                                +{{ number_format($deposit->amount) }}đ
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-gray-500 text-xs font-mono bg-gray-50 px-3 py-2 rounded-lg border border-gray-100 max-w-[200px] truncate" title="{{ $deposit->transfer_content }}">
                                    {{ $deposit->transfer_content }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[9px] font-bold border {{ $s['class'] }} uppercase tracking-widest">
                                    <i class="fas {{ $s['icon'] }}"></i> {{ $s['label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center justify-end gap-2 opacity-30 group-hover:opacity-100 transition-opacity">
                                    <button onclick="updateDepositStatus({{ $deposit->id }}, '{{ $deposit->status }}')"
                                        class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-sync-alt text-xs"></i>
                                    </button>
                                    <button onclick="confirmAndDeleteDeposit({{ $deposit->id }}, '{{ $deposit->deposit_code }}')"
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
                                        <i class="fas fa-history text-2xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic text-base">Chưa có giao dịch nạp tiền nào.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View (Cards) -->
        <div class="grid grid-cols-1 gap-4 p-4 lg:hidden">
            @forelse($deposits as $deposit)
                @php $s = $statusMap[$deposit->status] ?? $statusMap['pending']; @endphp
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm relative overflow-hidden group">
                    <div class="flex justify-between items-start mb-3">
                        <span class="font-bold text-premium-red font-mono">{{ $deposit->deposit_code }}</span>
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold border {{ $s['class'] }} uppercase">
                            {{ $s['label'] }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between mb-4 bg-gray-50 p-2 rounded-lg">
                        <div class="text-xs font-bold text-premium-text uppercase">{{ $deposit->user->username ?? 'N/A' }}</div>
                        <div class="font-bold text-green-600">+{{ number_format($deposit->amount) }}đ</div>
                    </div>
                    <div class="text-[10px] text-gray-500 mb-4 truncate font-mono">
                        <i class="fas fa-comment-alt mr-1 opacity-50"></i> {{ $deposit->transfer_content }}
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-50">
                        <div class="text-[10px] text-gray-400">{{ $deposit->created_at->format('d/m/Y H:i') }}</div>
                        <div class="flex gap-2">
                            <button onclick="updateDepositStatus({{ $deposit->id }}, '{{ $deposit->status }}')"
                                class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-sync-alt text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-history text-2xl text-gray-200"></i>
                    </div>
                    <p class="text-gray-400 font-serif italic text-base">Chưa có giao dịch nạp tiền nào.</p>
                </div>
            @endforelse
        </div>

        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $deposits->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateDepositStatus(id, current) {
        Swal.fire({
            title: 'Cập nhật trạng thái',
            input: 'select',
            inputOptions: {
                'pending': 'Chờ thanh toán',
                'completed': 'Hoàn thành (Cộng tiền)',
                'cancelled': 'Đã hủy',
                'expired': 'Hết hạn'
            },
            inputValue: current,
            showCancelButton: true,
            confirmButtonText: 'Cập nhật',
            confirmButtonColor: '#4a0e12',
            cancelButtonText: 'Hủy'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`{{ url('Admin/deposits') }}/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'PUT',
                            status: result.value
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
        });
    }

    async function confirmAndDeleteDeposit(id, code) {
        const result = await Swal.fire({
            title: 'Xóa giao dịch?',
            html: `Bạn có chắc muốn xóa giao dịch <b>${code}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/deposits') }}/${id}`, {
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

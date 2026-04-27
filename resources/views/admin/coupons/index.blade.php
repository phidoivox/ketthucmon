@extends('layouts.admin')

@section('title', 'Quản lý mã giảm giá')

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text uppercase">Mã giảm giá</h1>
            <p class="text-gray-500 mt-1">Quản lý chương trình khuyến mãi và Coupon hệ thống</p>
        </div>
        <button onclick="openCouponModal()" class="bg-premium-red text-premium-gold px-6 py-3 rounded-xl font-bold uppercase tracking-widest text-xs shadow-lg shadow-premium-red/20 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-plus"></i> Tạo mã mới
        </button>
    </header>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-ticket-alt text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng số mã</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ \App\Models\Coupon::count() }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đang hoạt động</p>
                <p class="text-2xl font-serif font-bold text-emerald-600 mt-1">{{ \App\Models\Coupon::where('status', 'active')->count() }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-bolt text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Lượt đã dùng</p>
                <p class="text-2xl font-serif font-bold text-amber-600 mt-1">{{ \App\Models\Coupon::sum('used_count') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left">Mã Code</th>
                        <th class="px-6 py-5 border-b border-gray-50">Loại ưu đãi</th>
                        <th class="px-6 py-5 border-b border-gray-50">Giá trị</th>
                        <th class="px-6 py-5 border-b border-gray-50">Giới hạn</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-center">Trạng thái</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-8 bg-premium-red rounded-full mr-2 opacity-20 group-hover:opacity-100 transition-opacity"></div>
                                    <span class="font-mono font-bold text-premium-red bg-premium-red/5 px-3 py-1.5 rounded-xl text-xs border border-premium-red/10">{{ $coupon->code }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($coupon->type == 'percentage')
                                    <span class="inline-flex items-center gap-2 text-indigo-600 font-bold text-[10px] uppercase tracking-widest">
                                        <i class="fas fa-percent text-[8px]"></i> Chiết khấu
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 text-blue-600 font-bold text-[10px] uppercase tracking-widest">
                                        <i class="fas fa-money-bill text-[8px]"></i> Trừ tiền mặt
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-premium-text text-base">
                                    {{ $coupon->type == 'percentage' ? $coupon->value . '%' : number_format($coupon->value) . 'đ' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold text-premium-text">{{ $coupon->used_count }}</span>
                                        <span class="text-[10px] text-gray-300">đã dùng</span>
                                    </div>
                                    <div class="w-24 h-1 bg-gray-100 rounded-full overflow-hidden">
                                        @php 
                                            $percent = $coupon->quantity > 0 ? ($coupon->used_count / $coupon->quantity) * 100 : 0;
                                        @endphp
                                        <div class="h-full bg-premium-gold" style="width: {{ min($percent, 100) }}%"></div>
                                    </div>
                                    <span class="text-[9px] text-gray-400 mt-1 uppercase font-bold tracking-tighter">Hạn mức: {{ $coupon->quantity > 0 ? number_format($coupon->quantity) : 'Vô tận' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($coupon->status == 'active')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-bold bg-emerald-100 text-emerald-700 uppercase tracking-widest">
                                        <span class="w-1 h-1 rounded-full bg-emerald-600 animate-pulse"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-bold bg-rose-100 text-rose-700 uppercase tracking-widest">
                                        <span class="w-1 h-1 rounded-full bg-rose-600"></span> Paused
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center justify-end gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                    <button onclick="openCouponModal({{ $coupon->id }})" 
                                        class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    <button onclick="deleteCoupon({{ $coupon->id }})" 
                                        class="w-9 h-9 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                                        <i class="fas fa-ticket-alt text-2xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic text-base">Chưa có mã giảm giá nào được tạo.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $coupons->links() }}
        </div>
    </div>
</div>

<!-- Coupon Modal -->
<div id="couponModal" class="fixed inset-0 bg-premium-red/20 z-[100] hidden backdrop-blur-md items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-2xl shadow-2xl overflow-hidden transform transition-all scale-95 opacity-0 border border-white/20" id="couponModalContent">
        <!-- Modal Header -->
        <div class="p-8 border-b border-gray-100 flex-shrink-0 relative">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-6 h-[2px] bg-premium-red"></span>
                        <span class="text-[10px] font-bold text-premium-red uppercase tracking-[0.2em]">Cấu hình ưu đãi</span>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-premium-text uppercase tracking-tight" id="modalTitle">Tạo mã giảm giá</h2>
                </div>
                <button onclick="closeCouponModal()"
                    class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-rose-50 hover:text-rose-500 flex items-center justify-center transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <form id="couponForm" class="p-8 space-y-6 bg-white overflow-y-auto max-h-[70vh] custom-scrollbar">
            <input type="hidden" id="coupon_id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Code -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Mã Coupon (Duy nhất)</label>
                    <div class="relative">
                        <input type="text" id="code" name="code" required 
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all font-mono font-bold uppercase tracking-widest text-premium-red text-sm"
                            placeholder="VÍ DỤ: GIAMGIA10K...">
                        <i class="fas fa-ticket-alt absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                    </div>
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Loại hình giảm giá</label>
                    <select id="type" name="type" required 
                        class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer transition-all text-xs font-bold uppercase tracking-widest text-premium-text">
                        <option value="fixed">Tiền mặt (VNĐ)</option>
                        <option value="percentage">Phần trăm (%)</option>
                    </select>
                </div>

                <!-- Value -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Giá trị chiết khấu</label>
                    <div class="relative">
                        <input type="number" id="value" name="value" required min="0" 
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-bold text-premium-text">
                        <i class="fas fa-tag absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                    </div>
                </div>

                <!-- Min Order -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Đơn hàng tối thiểu</label>
                    <div class="relative">
                        <input type="number" id="min_order_value" name="min_order_value" value="0" 
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-mono">
                        <i class="fas fa-shopping-basket absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Số lượt phát hành</label>
                    <div class="relative">
                        <input type="number" id="quantity" name="quantity" value="0" 
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm">
                        <i class="fas fa-users absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                    </div>
                    <p class="text-[9px] text-gray-400 mt-1 italic">* Để "0" nếu không giới hạn lượt dùng.</p>
                </div>

                <!-- Status -->
                <div class="md:col-span-2 p-5 bg-gray-50/50 rounded-2xl border border-gray-100">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Trạng thái phát hành</label>
                    <div class="flex gap-8">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="radio" name="status" value="active" id="statusActive" class="w-5 h-5 text-emerald-600 focus:ring-emerald-500 accent-emerald-600">
                            <span class="text-sm font-bold text-gray-500 group-hover:text-emerald-600 transition-colors uppercase tracking-tight">Kích hoạt</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="radio" name="status" value="inactive" id="statusInactive" class="w-5 h-5 text-rose-600 focus:ring-rose-500 accent-rose-600">
                            <span class="text-sm font-bold text-gray-500 group-hover:text-rose-600 transition-colors uppercase tracking-tight">Tạm dừng</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="pt-4 flex gap-4">
                <button type="button" onclick="closeCouponModal()" 
                    class="flex-1 h-14 bg-gray-50 text-gray-400 rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-gray-100 transition-all">
                    Bỏ qua
                </button>
                <button type="submit" 
                    class="flex-[2] h-14 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/20 transition-all transform hover:-translate-y-1 active:translate-y-0">
                    <i class="fas fa-check-circle mr-2"></i>Lưu chương trình
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const modal = document.getElementById('couponModal');
    const modalContent = document.getElementById('couponModalContent');
    const couponForm = document.getElementById('couponForm');

    function openCouponModal(id = null) {
        couponForm.reset();
        document.getElementById('coupon_id').value = id || '';
        document.getElementById('modalTitle').textContent = id ? 'Chỉnh sửa mã giảm giá' : 'Tạo mã giảm giá mới';
        
        if (id) {
            fetch(`{{ url('Admin/coupons') }}/${id}`)
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        const data = res.data;
                        document.getElementById('code').value = data.code;
                        document.getElementById('type').value = data.type;
                        document.getElementById('value').value = data.value;
                        document.getElementById('min_order_value').value = data.min_order_value;
                        document.getElementById('quantity').value = data.quantity;
                        
                        if (data.status === 'active') {
                            document.getElementById('statusActive').checked = true;
                        } else {
                            document.getElementById('statusInactive').checked = true;
                        }
                    }
                });
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeCouponModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    couponForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('coupon_id').value;
        const url = id ? `{{ url('Admin/coupons') }}/${id}` : `{{ route('admin.coupons.store') }}`;
        const method = id ? 'PUT' : 'POST';
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        if(id) data['_method'] = 'PUT';

        fetch(url, {
            method: 'POST', // Luôn POST nếu có _method PUT
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                Swal.fire('Thành công', res.message, 'success').then(() => window.location.reload());
            } else {
                Swal.fire('Lỗi', res.message, 'error');
            }
        })
        .catch(err => Swal.fire('Lỗi', 'Đã có lỗi xảy ra!', 'error'));
    });

    async function deleteCoupon(id) {
        const result = await Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Hành động này không thể hoàn tác!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Đồng ý xóa'
        });

        if (result.isConfirmed) {
            fetch(`{{ url('Admin/coupons') }}/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire('Đã xóa', res.message, 'success').then(() => window.location.reload());
                }
            });
        }
    }
</script>
@endsection

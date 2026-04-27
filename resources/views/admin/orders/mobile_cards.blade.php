@php
    $statusMap = [
        'pending' => ['label' => 'Chờ xác nhận', 'class' => 'bg-amber-50 text-amber-600 border-amber-100', 'icon' => 'fa-clock'],
        'paid' => ['label' => 'Đã thanh toán', 'class' => 'bg-blue-50 text-blue-600 border-blue-100', 'icon' => 'fa-credit-card'],
        'processing' => ['label' => 'Đang xử lý', 'class' => 'bg-indigo-50 text-indigo-600 border-indigo-100', 'icon' => 'fa-cog fa-spin'],
        'shipping' => ['label' => 'Đang giao hàng', 'class' => 'bg-purple-50 text-purple-600 border-purple-100', 'icon' => 'fa-shipping-fast'],
        'completed' => ['label' => 'Đã hoàn thành', 'class' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'icon' => 'fa-check-double'],
        'cancelled' => ['label' => 'Đã hủy đơn', 'class' => 'bg-rose-50 text-rose-600 border-rose-100', 'icon' => 'fa-times-circle']
    ];
    $paymentLabels = [
        'cod' => 'Thanh toán COD',
        'balance' => 'Số dư'
    ];
@endphp

@foreach($orders as $order)
    @php $s = $statusMap[$order->status] ?? $statusMap['pending']; @endphp
    <div class="bg-gray-50/50 border border-gray-100 rounded-3xl p-5 relative group overflow-hidden">
        <div class="flex justify-between items-start mb-4">
            <div>
                <span class="font-bold text-premium-red font-mono text-lg">#{{ $order->order_code }}</span>
                <p class="text-[10px] text-gray-400 mt-1 uppercase font-bold">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="px-3 py-1.5 rounded-full text-[8px] font-bold border {{ $s['class'] }} uppercase tracking-widest shadow-sm">
                {{ $s['label'] }}
            </span>
        </div>
        <div class="space-y-3 mb-5">
            <div class="font-bold text-premium-text uppercase tracking-tight">{{ $order->fullname }}</div>
            <div class="flex items-center justify-between">
                <div class="text-[10px] text-gray-500 font-medium"><i class="fas fa-phone-alt mr-2 opacity-30"></i>{{ $order->phone }}</div>
                <div class="text-[10px] font-bold text-premium-gold uppercase tracking-widest">{{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</div>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-gray-100/50">
                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Tổng tiền</span>
                <span class="font-serif font-bold text-premium-red text-xl">{{ number_format($order->total) }}đ</span>
            </div>
            @if($order->coupon_code)
                <div class="flex items-center justify-between p-2 bg-emerald-50/50 rounded-xl border border-emerald-100/50">
                    <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest"><i class="fas fa-ticket-alt mr-1"></i>{{ trim($order->coupon_code) }}</span>
                    <span class="font-bold text-emerald-600 font-mono text-[10px]">-{{ number_format($order->discount_amount) }}đ</span>
                </div>
            @endif
        </div>
        <div class="flex gap-2 pt-4 border-t border-gray-100">
            <button onclick="updateOrderStatus({{ $order->id }}, '{{ $order->status }}')"
                class="flex-1 h-11 rounded-2xl bg-white border border-gray-100 text-blue-600 shadow-sm flex items-center justify-center gap-2 text-[10px] font-bold uppercase tracking-widest transition-all active:scale-95">
                <i class="fas fa-sync-alt"></i> Trạng thái
            </button>
            <button onclick="viewOrderDetail({{ $order->id }})"
                class="w-11 h-11 rounded-2xl bg-white border border-gray-100 text-gray-600 shadow-sm flex items-center justify-center transition-all active:scale-95">
                <i class="fas fa-eye text-sm"></i>
            </button>
            <button onclick="confirmAndDeleteOrder({{ $order->id }}, '{{ $order->order_code }}')"
                class="w-11 h-11 rounded-2xl bg-white border border-gray-100 text-rose-600 shadow-sm flex items-center justify-center transition-all active:scale-95">
                <i class="fas fa-trash text-sm"></i>
            </button>
        </div>
    </div>
@endforeach

@if($orders->count() == 0)
    <div class="col-span-full py-20 text-center flex flex-col items-center justify-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-box-open text-2xl text-gray-200"></i>
        </div>
        <p class="text-gray-400 font-serif italic text-base">Không tìm thấy đơn hàng nào phù hợp.</p>
    </div>
@endif

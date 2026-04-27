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
    <tr class="hover:bg-gray-50/50 transition-colors group">
        <td class="px-6 py-5 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
            <span class="font-bold text-premium-red font-mono tracking-tighter text-base">#{{ $order->order_code }}</span>
            <p class="text-[9px] text-gray-300 mt-1 uppercase font-bold">{{ $order->created_at->format('d/m/Y H:i') }}</p>
        </td>
        <td class="px-6 py-5">
            <div class="font-bold text-premium-text uppercase tracking-tight">{{ $order->fullname }}</div>
            <div class="text-[10px] text-gray-400 mt-1 flex items-center gap-2">
                <i class="fas fa-phone-alt text-[8px]"></i> {{ $order->phone }}
            </div>
        </td>
        <td class="px-6 py-5">
            <div class="flex flex-col">
                <span class="font-bold text-premium-text text-base">{{ number_format($order->total) }}đ</span>
                <span class="text-[9px] font-bold text-premium-gold uppercase tracking-widest mt-1">{{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}</span>
            </div>
        </td>
        <td class="px-6 py-5">
            @if($order->coupon_code)
                <div class="flex flex-col items-start gap-1">
                    <span class="inline-flex items-center gap-1 text-[9px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full border border-emerald-100 font-bold uppercase tracking-tighter">
                        <i class="fas fa-ticket-alt"></i> {{ trim($order->coupon_code) }}
                    </span>
                    <span class="font-bold text-emerald-600 text-[10px] ml-1">-{{ number_format($order->discount_amount) }}đ</span>
                </div>
            @else
                <span class="text-gray-300 italic text-[10px]">Không có</span>
            @endif
        </td>
        <td class="px-6 py-5">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[9px] font-bold border {{ $s['class'] }} uppercase tracking-widest">
                <i class="fas {{ $s['icon'] }}"></i> {{ $s['label'] }}
            </span>
        </td>
        <td class="px-6 py-5 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
            <div class="flex items-center justify-end gap-2 opacity-30 group-hover:opacity-100 transition-opacity">
                <button onclick="updateOrderStatus({{ $order->id }}, '{{ $order->status }}')"
                    class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                    <i class="fas fa-sync-alt text-xs"></i>
                </button>
                <button onclick="viewOrderDetail({{ $order->id }})"
                    class="w-9 h-9 rounded-xl bg-gray-50 text-gray-600 hover:bg-premium-text hover:text-white flex items-center justify-center transition-all shadow-sm">
                    <i class="fas fa-eye text-xs"></i>
                </button>
                <button onclick="confirmAndDeleteOrder({{ $order->id }}, '{{ $order->order_code }}')"
                    class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                    <i class="fas fa-trash text-xs"></i>
                </button>
            </div>
        </td>
    </tr>
@endforeach

@if($orders->count() == 0)
    <tr>
        <td colspan="6" class="px-6 py-20 text-center">
            <div class="flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-box-open text-2xl text-gray-200"></i>
                </div>
                <p class="text-gray-400 font-serif italic text-base">Không tìm thấy đơn hàng nào phù hợp.</p>
            </div>
        </td>
    </tr>
@endif

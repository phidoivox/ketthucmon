@extends('layouts.app')

@section('styles')
<style>
    .cart-item { transition: all 0.3s ease; }
    .quantity-input::-webkit-inner-spin-button, .quantity-input::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    .quantity-input { -moz-appearance: textfield; }
</style>
@endsection

@section('content')
@php
    $site_min_free_shipping = $settings->min_free_shipping ?? 500000;
    $site_shipping_fee = $settings->shipping_fee ?? 30000;
    $ship_fee = ($total < $site_min_free_shipping) ? $site_shipping_fee : 0;
@endphp

<main class="bg-premium-cream min-h-screen pb-20 pt-6 lg:pt-10">
    <div class="container mx-auto px-4 md:px-6">
        <nav class="text-[10px] md:text-sm text-gray-500 mb-6 lg:mb-8 font-sans overflow-x-auto whitespace-nowrap pb-2">
            <a href="{{ route('home') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <span class="text-premium-red font-bold">Giỏ hàng</span>
        </nav>

        <div class="text-center mb-8 lg:mb-12">
            <h1 class="text-3xl lg:text-5xl font-serif font-bold text-premium-text mb-3">Giỏ Hàng Của Bạn</h1>
            <div class="w-16 lg:w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
            <p class="text-gray-500 mt-3 text-sm" id="cart-count-text">
                {{ count($cart) }} sản phẩm trong giỏ hàng
            </p>
        </div>

        @if(empty($cart))
            <div class="text-center max-w-xl mx-auto py-10">
                <div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto mb-4 text-gray-200">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <h2 class="text-xl font-serif font-bold text-premium-text mb-2">Giỏ hàng trống</h2>
                <p class="text-gray-400 mb-6 text-sm">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-text-premium-text border border-premium-gold text-premium-text hover:bg-premium-gold hover:text-white px-6 py-2.5 rounded-full font-medium transition-all text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Tiếp tục mua sắm
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="lg:col-span-2 space-y-4" id="cart-items">
                    @foreach($cart as $item)
                        @php
                            $product = \App\Models\Product::find($item['id']);
                            $stock = $product ? $product->quantity : 0;
                        @endphp
                        <div class="cart-item bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-3 lg:p-6 flex flex-row gap-3 lg:gap-6 items-center border border-gray-100" 
                            data-id="{{ $item['id'] }}"
                            data-price="{{ $item['price'] }}">
                            <div class="w-20 h-20 lg:w-32 lg:h-32 flex-shrink-0 rounded-lg overflow-hidden border border-premium-gold/10">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-grow min-w-0">
                                <h3 class="font-serif font-bold text-sm lg:text-lg text-premium-text truncate mb-0.5 lg:mb-1">
                                    <a href="{{ route('product.detail', $item['slug']) }}" class="hover:text-premium-red transition-colors">{{ $item['name'] }}</a>
                                </h3>
                                <p class="text-premium-red font-bold text-sm lg:text-lg">{{ number_format($item['price']) }}đ</p>

                                <div class="flex flex-col gap-1 mt-2 lg:mt-3">
                                    <div class="flex items-center gap-2 lg:gap-3">
                                        <button onclick="updateQuantity({{ $item['id'] }}, -1)" 
                                            class="minus-btn-{{ $item['id'] }} w-6 h-6 lg:w-8 lg:h-8 rounded-full border border-gray-300 hover:border-premium-gold hover:bg-premium-gold hover:text-white transition-all flex items-center justify-center"
                                            {{ $item['quantity'] <= 1 ? 'disabled style=opacity:0.4;cursor:not-allowed' : '' }}>
                                            <svg class="w-3 h-3 lg:w-4 lg:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                                        </button>
                                        <input type="number" value="{{ $item['quantity'] }}" min="1" max="{{ $stock }}" class="quantity-input w-10 lg:w-14 text-center font-bold border border-gray-200 rounded-lg py-0.5 lg:py-1 text-xs lg:text-base focus:border-premium-gold focus:outline-none" onchange="setQuantity({{ $item['id'] }}, this.value)">
                                        <button onclick="updateQuantity({{ $item['id'] }}, 1)" 
                                            class="plus-btn-{{ $item['id'] }} w-6 h-6 lg:w-8 lg:h-8 rounded-full border border-gray-300 hover:border-premium-gold hover:bg-premium-gold hover:text-white transition-all flex items-center justify-center"
                                            {{ $item['quantity'] >= $stock ? 'disabled style=opacity:0.4;cursor:not-allowed' : '' }}>
                                            <svg class="w-3 h-3 lg:w-4 lg:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                        </button>
                                    </div>
                                    <div class="text-[10px] text-gray-400">Còn {{ number_format($stock) }} sp</div>
                                </div>
                            </div>

                            <div class="text-right flex-shrink-0 flex flex-col justify-between h-20 lg:h-auto">
                                <p class="item-subtotal font-bold text-base lg:text-xl text-premium-text">{{ number_format($item['price'] * $item['quantity']) }}đ</p>
                                <button onclick="removeItem({{ $item['id'] }})" class="text-[10px] lg:text-sm text-red-500 hover:text-red-700 transition-colors flex items-center justify-end gap-1 mt-auto">
                                    <svg class="w-3 h-3 lg:w-4 lg:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    Xóa
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 lg:sticky lg:top-24 border border-premium-gold/10">
                        <h2 class="text-xl lg:text-2xl font-serif font-bold text-premium-text mb-4 lg:mb-6 pb-4 border-b border-gray-100">Tóm Tắt Đơn Hàng</h2>
                        <div class="space-y-4 text-sm lg:text-base text-gray-600">
                            <div class="flex justify-between">
                                <span>Tạm tính:</span>
                                <span id="subtotal" class="font-bold text-premium-text">{{ number_format($total) }}đ</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Phí vận chuyển:</span>
                                <span id="shipping-fee" class="{{ $ship_fee > 0 ? 'text-premium-red font-bold' : 'text-green-600 font-medium font-sans' }}">
                                    {{ $ship_fee > 0 ? '+' . number_format($ship_fee) . 'đ' : 'Miễn phí' }}
                                </span>
                            </div>
                            <p id="free-ship-note" class="{{ $ship_fee > 0 ? '' : 'hidden' }} text-[10px] text-gray-400 italic text-right">
                                Miễn phí vận chuyển cho đơn hàng từ {{ number_format($site_min_free_shipping) }}đ
                            </p>
                            <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                                <span class="text-lg font-bold text-premium-text">Tổng cộng:</span>
                                <span id="total" class="text-xl lg:text-2xl font-bold text-premium-red">{{ number_format($total + $ship_fee) }}đ</span>
                            </div>
                        </div>

                        <a href="{{ route('cart.checkout') }}" id="checkout-btn" class="mt-6 lg:mt-8 w-full bg-gradient-to-r from-premium-red to-premium-redLight text-premium-gold py-3.5 lg:py-4 rounded-lg font-bold uppercase tracking-wider hover:shadow-lg hover:shadow-premium-red/30 transition-all flex items-center justify-center gap-2 group text-sm lg:text-base">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Tiến hành thanh toán
                        </a>
                        <a href="{{ route('home') }}" class="mt-3 lg:mt-4 w-full border border-premium-gold text-premium-text py-2.5 lg:py-3 rounded-lg font-medium hover:bg-premium-gold hover:text-white transition-all flex items-center justify-center gap-2 text-sm lg:text-base">
                            <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</main>
@endsection

@section('scripts')
<script>
    // Toast notification dùng chung
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    // Cập nhật trạng thái nút tăng/giảm (Logic làm mờ)
    function updateButtonStates(id, current) {
        const item = document.querySelector(`.cart-item[data-id="${id}"]`);
        if (!item) return;

        const input = item.querySelector('.quantity-input');
        const plusBtn = item.querySelector(`.plus-btn-${id}`);
        const minusBtn = item.querySelector(`.minus-btn-${id}`);
        const max = parseInt(input.max);

        // Vô hiệu hóa nút Cộng nếu đạt tồn kho
        if (current >= max) {
            plusBtn.disabled = true;
            plusBtn.style.opacity = '0.4';
            plusBtn.style.cursor = 'not-allowed';
        } else {
            plusBtn.disabled = false;
            plusBtn.style.opacity = '1';
            plusBtn.style.cursor = 'pointer';
        }

        // Vô hiệu hóa nút Trừ nếu bằng 1
        if (current <= 1) {
            minusBtn.disabled = true;
            minusBtn.style.opacity = '0.4';
            minusBtn.style.cursor = 'not-allowed';
        } else {
            minusBtn.disabled = false;
            minusBtn.style.opacity = '1';
            minusBtn.style.cursor = 'pointer';
        }
    }

    // Tăng/giảm số lượng (Nút bấm)
    function updateQuantity(id, change) {
        const item = document.querySelector(`.cart-item[data-id="${id}"]`);
        const input = item.querySelector('.quantity-input');
        const max = parseInt(input.max);
        let newQuantity = parseInt(input.value) + change;
        
        if (newQuantity < 1) newQuantity = 1;
        if (newQuantity > max) newQuantity = max;
        
        input.value = newQuantity;
        
        // Cập nhật trạng thái nút NGAY LẬP TỨC để phản hồi tức thì
        updateButtonStates(id, newQuantity);
        
        setQuantity(id, newQuantity);
    }

    // Gửi AJAX cập nhật số lượng
    function setQuantity(id, quantity) {
        const item = document.querySelector(`.cart-item[data-id="${id}"]`);
        if (!item) return;

        const input = item.querySelector('.quantity-input');

        fetch('{{ route('cart.update') }}', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: id, quantity: quantity })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const current = data.current_quantity;
                input.value = current;

                item.querySelector('.item-subtotal').textContent = data.subtotal_formatted;
                document.getElementById('subtotal').textContent = data.total_formatted;
                document.getElementById('total').textContent = data.grand_total_formatted;
                
                const shipFeeEl = document.getElementById('shipping-fee');
                if (shipFeeEl) {
                    shipFeeEl.textContent = data.ship_fee_formatted;
                    shipFeeEl.className = data.ship_fee > 0 ? 'text-premium-red font-bold' : 'text-green-600 font-medium font-sans';
                }

                // Cập nhật lại trạng thái nút sau khi có dữ liệu chính thức từ máy chủ
                updateButtonStates(id, current);
            } else {
                if (data.message !== 'Sản phẩm không đủ tồn kho!') {
                    Swal.fire({ icon: 'error', title: 'Lỗi', text: data.message });
                }
            }
        });
    }

    // Xóa sản phẩm với hiệu ứng làm mờ và trượt (Transition)
    function removeItem(id) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: 'Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route('cart.remove') }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        const item = document.querySelector(`.cart-item[data-id="${id}"]`);
                        if (item) {
                            item.style.opacity = '0';
                            item.style.transform = 'translateX(-100%)';
                            setTimeout(() => {
                                item.remove();
                                if (document.querySelectorAll('.cart-item').length === 0) {
                                    location.reload(); // Reload để hiện giao diện giỏ trống
                                }
                            }, 300);
                        }
                        
                        // Cập nhật các con số tổng quát
                        document.getElementById('subtotal').textContent = data.total_formatted;
                        document.getElementById('total').textContent = data.grand_total_formatted || data.total_formatted;
                        
                        const cartCountText = document.getElementById('cart-count-text');
                        if (cartCountText) {
                            cartCountText.textContent = document.querySelectorAll('.cart-item').length + ' sản phẩm trong giỏ hàng';
                        }

                        Toast.fire({
                            icon: 'success',
                            title: 'Đã xóa sản phẩm'
                        });
                    }
                });
            }
        });
    }
</script>
@endsection

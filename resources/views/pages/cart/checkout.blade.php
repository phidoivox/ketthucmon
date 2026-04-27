@extends('layouts.app')

@section('content')
@php
    $site_min_free_shipping = $settings->min_free_shipping ?? 500000;
    $site_shipping_fee = $settings->shipping_fee ?? 30000;
    $ship_fee = ($total < $site_min_free_shipping) ? $site_shipping_fee : 0;
@endphp

<main class="bg-premium-cream min-h-screen pb-20 pt-10">
    <div class="container mx-auto px-6">
        <nav class="text-sm text-gray-500 mb-8 font-sans">
            <a href="{{ route('home') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-premium-red transition-colors">Giỏ hàng</a>
            <span class="mx-2">/</span>
            <span class="text-premium-red font-bold">Thanh toán</span>
        </nav>

        <div class="text-center mb-12">
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-premium-text mb-4">Thanh Toán</h1>
            <div class="w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
        </div>

        <form id="checkout-form" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                    <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 bg-premium-red text-premium-gold rounded-full flex items-center justify-center font-bold">1</span>
                        Thông Tin Giao Hàng
                    </h2>

                    @if($saved_addresses->count() > 0)
                        <div class="mb-6 flex justify-between items-center bg-gray-50 p-4 rounded-xl border border-dashed border-gray-300" id="address-selection-bar">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-premium-gold/10 flex items-center justify-center text-premium-gold">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </div>
                                <div id="selected-address-preview" class="hidden">
                                    <p class="font-bold text-premium-text text-sm" id="preview-name-phone"></p>
                                    <p class="text-xs text-gray-500 truncate max-w-[200px] lg:max-w-xs" id="preview-address"></p>
                                </div>
                                <div id="no-address-selected" class="text-sm text-gray-500 italic">Chưa chọn địa chỉ</div>
                            </div>
                            <button type="button" onclick="document.getElementById('address-modal').classList.remove('hidden')" class="text-sm font-bold text-premium-gold hover:underline">Thay đổi địa chỉ</button>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 transition-all duration-300" id="address-form-fields">
                        <div>
                            <label for="fullname" class="block text-sm font-medium text-gray-700 mb-2">Họ và tên *</label>
                            <input type="text" id="fullname" name="fullname" required value="{{ auth()->user()->fullname ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-premium-gold focus:ring-2 focus:ring-premium-gold/20 outline-none transition-all" placeholder="Nguyễn Văn A">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại *</label>
                            <input type="tel" id="phone" name="phone" required value="{{ auth()->user()->phone ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-premium-gold focus:ring-2 focus:ring-premium-gold/20 outline-none transition-all" placeholder="0901 234 567">
                        </div>
                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="{{ auth()->user()->email ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-premium-gold focus:ring-2 focus:ring-premium-gold/20 outline-none transition-all" placeholder="email@example.com">
                        </div>
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ giao hàng *</label>
                            <textarea id="address" name="address" required rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-premium-gold focus:ring-2 focus:ring-premium-gold/20 outline-none transition-all resize-none" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"></textarea>
                        </div>
                        <div class="md:col-span-2 note-field">
                            <label for="note" class="block text-sm font-medium text-gray-700 mb-2">Ghi chú đơn hàng</label>
                            <textarea id="note" name="note" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-premium-gold focus:ring-2 focus:ring-premium-gold/20 outline-none transition-all resize-none" placeholder="Ghi chú thêm về đơn hàng"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                    <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 bg-premium-red text-premium-gold rounded-full flex items-center justify-center font-bold">2</span>
                        Phương Thức Thanh Toán
                    </h2>

                    <div class="space-y-4">
                        <label class="payment-option flex items-center gap-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-premium-gold transition-all">
                            <input type="radio" name="payment_method" value="cod" checked class="w-5 h-5 text-premium-gold focus:ring-premium-gold">
                            <div class="flex-grow">
                                <span class="font-bold text-premium-text block">Thanh toán khi nhận hàng (COD)</span>
                                <span class="text-sm text-gray-500">Thanh toán bằng tiền mặt khi nhận được hàng</span>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                        </label>

                        <label class="payment-option flex items-center gap-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-premium-gold transition-all {{ auth()->user()->money < ($total + $ship_fee) ? 'opacity-60' : '' }}">
                            <input type="radio" name="payment_method" value="balance" class="w-5 h-5 text-premium-gold focus:ring-premium-gold" {{ auth()->user()->money < ($total + $ship_fee) ? 'disabled' : '' }}>
                            <div class="flex-grow">
                                <span class="font-bold text-premium-text block">Thanh toán bằng số dư</span>
                                <span class="text-sm text-gray-500">Số dư hiện tại: <strong class="text-premium-red">{{ number_format(auth()->user()->money) }}đ</strong></span>
                                @if(auth()->user()->money < ($total + $ship_fee))
                                    <span class="text-xs text-red-500 block mt-1">⚠️ Số dư không đủ để thanh toán</span>
                                @endif
                            </div>
                            <div class="w-12 h-12 bg-premium-gold/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-premium-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 sticky top-24 border border-premium-gold/10">
                    <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 pb-4 border-b border-gray-100">Đơn Hàng Của Bạn</h2>

                    <div class="space-y-4 max-h-80 overflow-y-auto mb-6 pr-2">
                        @foreach ($cart as $item)
                            <div class="flex gap-3 items-center">
                                <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden border border-gray-100">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-grow min-w-0">
                                    <h4 class="font-medium text-sm text-premium-text truncate">{{ $item['name'] }}</h4>
                                    <p class="text-xs text-gray-500">x{{ $item['quantity'] }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="font-bold text-premium-red">{{ number_format($item['price'] * $item['quantity']) }}đ</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-4 mb-6">
                        <label class="block text-sm font-bold text-premium-text uppercase tracking-wider">Mã giảm giá</label>
                        <div class="flex gap-2">
                            <input type="text" id="coupon_code" name="coupon_code" value="{{ $coupon['code'] ?? '' }}" 
                                {{ isset($coupon['code']) ? 'readonly' : '' }}
                                class="flex-grow px-4 py-3 border border-gray-200 rounded-lg focus:border-premium-gold outline-none uppercase font-mono {{ isset($coupon['code']) ? 'bg-gray-100 cursor-not-allowed' : '' }}" 
                                placeholder="NHẬP MÃ TẠI ĐÂY">
                            
                            <button type="button" id="apply-coupon-btn" onclick="applyCoupon()" 
                                class="px-6 py-3 bg-gray-800 text-white font-bold rounded-lg hover:bg-black transition-all uppercase text-xs {{ isset($coupon['code']) ? 'hidden' : '' }}">
                                Áp dụng
                            </button>
                            
                            <button type="button" id="remove-coupon-btn" onclick="removeCoupon()" 
                                class="px-6 py-3 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-all uppercase text-xs {{ isset($coupon['code']) ? '' : 'hidden' }}">
                                Hủy
                            </button>
                        </div>
                        <div id="coupon-message" class="hidden text-xs mt-2"></div>
                    </div>

                    <div class="space-y-3 text-gray-600 border-t border-gray-100 pt-6">
                        <div class="flex justify-between">
                            <span>Tạm tính:</span>
                            <span class="font-bold text-premium-text">{{ number_format($total) }}đ</span>
                        </div>
                        <div class="flex justify-between items-center" id="discount-row" style="{{ $discount > 0 ? '' : 'display: none;' }}">
                            <span>Giảm giá:</span>
                            <span class="text-green-600 font-bold" id="discount-amount">-{{ number_format($discount) }}đ</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Phí vận chuyển:</span>
                            @if ($ship_fee > 0)
                                <span class="text-premium-red font-bold">+{{ number_format($ship_fee) }}đ</span>
                            @else
                                <span class="text-green-600 font-medium">Miễn phí</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                            <span class="text-lg font-bold text-premium-text">Tổng cộng:</span>
                            <span class="text-2xl font-bold text-premium-red" id="grand-total">{{ number_format(($total - $discount) + $ship_fee) }}đ</span>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" class="mt-8 w-full bg-gradient-to-r from-premium-red to-premium-redLight text-premium-gold py-4 rounded-lg font-bold uppercase tracking-wider hover:shadow-lg hover:shadow-premium-red/30 transition-all flex items-center justify-center gap-2 group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span id="btn-text">Đặt hàng</span>
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-4">Bằng việc đặt hàng, bạn đồng ý với <a href="#" class="text-premium-red hover:underline">Điều khoản dịch vụ</a></p>
                </div>
            </div>
        </form>
    </div>

    @if($saved_addresses->count() > 0)
        <div id="address-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl w-full max-w-lg p-6 animate-fade-in-up max-h-[80vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-premium-text">Chọn địa chỉ giao hàng</h3>
                    <button type="button" onclick="document.getElementById('address-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="space-y-3">
                    @foreach ($saved_addresses as $addr)
                        <div onclick="selectAddress('{{ addslashes($addr->fullname) }}', '{{ addslashes($addr->phone) }}', '{{ addslashes($addr->address) }}')" class="p-4 border border-gray-200 hover:border-premium-gold hover:bg-premium-gold/5 rounded-xl cursor-pointer transition-all">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-premium-text">{{ $addr->fullname }}</span>
                                <span class="text-gray-400">|</span>
                                <span class="text-gray-600">{{ $addr->phone }}</span>
                                @if($addr->is_default) <span class="ml-2 px-2 py-0.5 bg-premium-gold text-white text-xs rounded-full font-bold">Mặc định</span> @endif
                            </div>
                            <p class="text-sm text-gray-600">{{ $addr->address }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</main>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.payment-option').forEach(opt => {
                opt.classList.remove('border-premium-gold', 'bg-premium-gold/5');
                opt.classList.add('border-gray-200');
            });
            this.closest('.payment-option').classList.remove('border-gray-200');
            this.closest('.payment-option').classList.add('border-premium-gold', 'bg-premium-gold/5');
        });
    });

    function selectAddress(name, phone, address) {
        document.getElementById('fullname').value = name;
        document.getElementById('phone').value = phone;
        document.getElementById('address').value = address;
        document.getElementById('preview-name-phone').textContent = `${name} - ${phone}`;
        document.getElementById('preview-address').textContent = address;
        document.getElementById('no-address-selected').classList.add('hidden');
        document.getElementById('selected-address-preview').classList.remove('hidden');
        document.querySelectorAll('#address-form-fields > div:not(.note-field)').forEach(el => el.style.display = 'none');
        document.getElementById('address-modal').classList.add('hidden');
    }

    @if($saved_addresses->count() > 0)
        @php $default = $saved_addresses->first(); @endphp
        document.addEventListener('DOMContentLoaded', function () {
            selectAddress('{{ addslashes($default->fullname) }}', '{{ addslashes($default->phone) }}', '{{ addslashes($default->address) }}');
        });
    @endif

    function applyCoupon() {
        const code = document.getElementById('coupon_code').value;
        const msg = document.getElementById('coupon-message');
        const btn = event.currentTarget;
        
        if (!code) return;
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';

        fetch("{{ route('cart.coupon') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ code: code })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                msg.textContent = data.message;
                msg.classList.remove('hidden', 'text-red-500');
                msg.classList.add('text-green-600');
                
                document.getElementById('discount-row').style.display = 'flex';
                document.getElementById('discount-amount').textContent = '-' + data.discount_formatted;
                document.getElementById('grand-total').textContent = data.new_total;
                
                // Cập nhật UI button
                document.getElementById('coupon_code').readOnly = true;
                document.getElementById('coupon_code').classList.add('bg-gray-100', 'cursor-not-allowed');
                document.getElementById('apply-coupon-btn').classList.add('hidden');
                document.getElementById('remove-coupon-btn').classList.remove('hidden');

                const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                Toast.fire({ icon: 'success', title: 'Đã áp dụng mã!' });
            } else {
                msg.textContent = data.message;
                msg.classList.remove('hidden', 'text-green-600');
                msg.classList.add('text-red-500');
                Swal.fire('Lỗi', data.message, 'error');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.textContent = 'Áp dụng';
        });
    }

    function removeCoupon() {
        const btn = document.getElementById('remove-coupon-btn');
        const msg = document.getElementById('coupon-message');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';

        fetch("{{ route('cart.coupon.remove') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                msg.textContent = data.message;
                msg.classList.remove('hidden', 'text-red-500');
                msg.classList.add('text-green-600');
                
                document.getElementById('discount-row').style.display = 'none';
                document.getElementById('grand-total').textContent = data.new_total;
                
                // Cập nhật UI button
                document.getElementById('coupon_code').value = '';
                document.getElementById('coupon_code').readOnly = false;
                document.getElementById('coupon_code').classList.remove('bg-gray-100', 'cursor-not-allowed');
                document.getElementById('apply-coupon-btn').classList.remove('hidden');
                document.getElementById('remove-coupon-btn').classList.add('hidden');

                const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                Toast.fire({ icon: 'success', title: 'Đã hủy mã giảm giá!' });
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.textContent = 'Hủy';
        });
    }

    document.getElementById('checkout-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        
        submitBtn.disabled = true;
        btnText.textContent = 'Đang xử lý...';

        fetch('{{ route('cart.process') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify(Object.fromEntries(new FormData(this)))
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Thành công', text: data.message }).then(() => {
                    window.location.href = '{{ route('user.history') }}';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: data.message });
                submitBtn.disabled = false;
                btnText.textContent = 'Đặt hàng';
            }
        });
    });
</script>
@endsection

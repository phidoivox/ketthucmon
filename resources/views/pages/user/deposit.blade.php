@extends('layouts.app')

@section('content')
@php
    $settings = \App\Models\Setting::first();
@endphp
<main class="bg-premium-cream min-h-screen pb-20 pt-10">
    <div class="container mx-auto px-6">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8 font-sans">
            <a href="{{ route('home') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="{{ route('user.profile') }}" class="hover:text-premium-red transition-colors">Tài khoản</a>
            <span class="mx-2">/</span>
            <span class="text-premium-red font-bold">Nạp tiền</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-premium-text mb-4">Nạp Tiền Tài Khoản</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Nạp tiền nhanh chóng qua chuyển khoản ngân hàng. Hệ thống sẽ tự động cộng tiền vào tài khoản của bạn sau khi nhận được thanh toán.</p>
            <div class="w-24 h-1 bg-premium-gold mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                @include('pages.user.sidebar', ['active_sidebar' => 'deposit'])
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3 space-y-6">
                @if ($pendingDeposit)
                    @php
                        $qrUrl = "https://img.vietqr.io/image/".($settings->bank_code ?? 'MB')."-".($settings->bank_number ?? '')."-compact2.png?amount=".$pendingDeposit->amount."&addInfo=".urlencode($pendingDeposit->transfer_content)."&accountName=".urlencode($settings->bank_owner ?? '');
                    @endphp
                    <!-- Payment Card -->
                    <div class="bg-white rounded-[20px] shadow-[0_10px_30px_-5px_rgba(0,0,0,0.1)] overflow-hidden border border-black/5">
                        <div class="bg-[linear-gradient(135deg,#1a1a2e_0%,#16213e_100%)] px-4 py-6 sm:px-8 text-white flex justify-between items-center flex-wrap gap-4">
                            <div class="flex items-center gap-3">
                                <span class="p-2 bg-yellow-400/20 rounded-lg backdrop-blur-sm">
                                    <svg class="w-6 h-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-xl font-bold">Thanh Toán Chuyển Khoản</h2>
                                    <p class="text-xs text-blue-200 opacity-90">Vui lòng thanh toán trước khi hết hạn</p>
                                </div>
                            </div>
                            <div class="bg-white/10 px-4 py-1.5 rounded-full font-semibold flex items-center gap-2 text-sm border border-white/10 tabular-nums" id="countdown">
                                <i class="fas fa-clock"></i>
                                <span id="timer-text">--:--</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-5 h-full">
                            <!-- QR Code Column -->
                            <div class="lg:col-span-2 bg-slate-50 flex flex-col items-center p-8 lg:border-r border-b lg:border-b-0 border-slate-100 h-full">
                                <div class="bg-white p-4 rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.05)] mb-4 border border-slate-200">
                                    <img src="{{ $qrUrl }}" alt="QR Code" class="w-[240px] max-w-full h-auto block">
                                    <div class="mt-3 text-center">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                            </span>
                                            Quét để thanh toán
                                        </span>
                                    </div>
                                </div>
                                <p class="text-xs text-center text-gray-500 max-w-[200px] leading-relaxed">Sử dụng App Ngân hàng hoặc Ví điện tử (Momo, Zalopay...) để quét mã</p>
                            </div>

                            <!-- Info Column -->
                            <div class="lg:col-span-3 p-6 sm:p-8 flex-1">
                                <div class="flex flex-col h-full justify-between">
                                    <div class="space-y-1">
                                        <div class="flex justify-between items-center py-4 border-b border-dashed border-slate-200">
                                            <span class="text-slate-500 text-sm font-medium">Ngân hàng</span>
                                            <span class="font-semibold text-blue-800 uppercase text-sm">{{ $settings->bank_name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-4 border-b border-dashed border-slate-200">
                                            <span class="text-slate-500 text-sm font-medium">Chủ tài khoản</span>
                                            <span class="font-semibold text-slate-900 uppercase text-base">{{ $settings->bank_owner ?? 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-4 border-b border-dashed border-slate-200">
                                            <span class="text-slate-500 text-sm font-medium">Số tài khoản</span>
                                            <div class="flex items-center">
                                                <span class="font-semibold text-slate-800 text-lg tracking-wide font-mono">{{ $settings->bank_number ?? 'N/A' }}</span>
                                                <button class="ml-2 bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-900 p-1.5 sm:px-3 sm:py-1.5 rounded-md text-xs font-semibold transition-all inline-flex items-center gap-1.5" onclick="copyText('{{ $settings->bank_number }}', 'Số tài khoản')">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="flex justify-between items-center py-4 border-b border-dashed border-slate-200 last:border-0">
                                            <span class="text-slate-500 text-sm font-medium">Số tiền</span>
                                            <div class="flex items-center">
                                                <span class="text-red-600 text-xl font-bold">{{ number_format($pendingDeposit->amount) }}đ</span>
                                                <button class="ml-2 bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-900 p-1.5 px-2 rounded-md transition-all" onclick="copyText('{{ $pendingDeposit->amount }}', 'Số tiền')">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="p-3 bg-yellow-50 rounded-xl border border-yellow-100 mt-2">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-xs text-yellow-800 font-semibold uppercase">Nội dung chuyển khoản</span>
                                                <button class="text-[10px] bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded hover:bg-yellow-200 transition-colors font-bold uppercase tracking-wide" onclick="copyText('{{ $pendingDeposit->transfer_content }}', 'Nội dung')">Sao chép</button>
                                            </div>
                                            <div class="font-mono font-bold text-xl text-yellow-700 break-all select-all">{{ $pendingDeposit->transfer_content }}</div>
                                            <p class="text-[11px] text-red-500 font-medium mt-1">Nhập chính xác nội dung này để được cộng tiền tự động</p>
                                        </div>
                                    </div>

                                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                                        <div class="text-xs text-gray-400">Mã GD: <strong>#{{ $pendingDeposit->deposit_code }}</strong></div>
                                        <form action="{{ route('user.deposit.cancel') }}" method="POST" onsubmit="return confirm('Hủy giao dịch này?')">
                                            @csrf
                                            <input type="hidden" name="deposit_code" value="{{ $pendingDeposit->deposit_code }}">
                                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-colors font-medium">Hủy giao dịch</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Create Deposit Form -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                        <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 flex items-center gap-3">
                            <i class="fas fa-plus-circle text-premium-gold"></i> Nạp Tiền Vào Tài Khoản
                        </h2>

                        <form method="POST" action="{{ route('user.deposit') }}" id="deposit-form">
                            @csrf
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Số tiền muốn nạp</label>
                                    <div class="relative">
                                        <input type="text" name="amount" id="amount-input" required class="w-full px-4 py-4 text-2xl font-bold bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-center" placeholder="0" oninput="formatCurrency(this)">
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-xl font-bold">VNĐ</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-2">Tối thiểu: {{ number_format($settings->min_deposit ?? 10000) }}đ | Tối đa: {{ number_format($settings->max_deposit ?? 50000000) }}đ</p>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @foreach ([50000, 100000, 200000, 500000, 1000000, 2000000] as $amt)
                                        <button type="button" class="py-3 px-4 rounded-xl border border-gray-200 bg-white text-gray-700 font-medium hover:bg-red-50 hover:border-red-500 hover:text-red-500 transition-all" onclick="setQuickAmount({{ $amt }})">{{ number_format($amt) }}đ</button>
                                    @endforeach
                                </div>

                                <button type="submit" class="w-full py-4 bg-gradient-to-r from-premium-red to-premium-redLight text-premium-gold font-bold text-lg rounded-xl hover:opacity-90 transition-all shadow-lg flex items-center justify-center gap-2">
                                    <i class="fas fa-wallet"></i> Tạo Đơn Nạp Tiền
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <!-- History -->
                @if ($recentDeposits->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 border border-premium-gold/10">
                        <h2 class="text-2xl font-serif font-bold text-premium-text mb-6 flex items-center gap-3">
                            <i class="fas fa-history text-premium-gold"></i> Lịch Sử Nạp Tiền
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="py-3 px-2 text-sm text-gray-500">Mã GD</th>
                                        <th class="py-3 px-2 text-sm text-gray-500">Số tiền</th>
                                        <th class="py-3 px-2 text-sm text-gray-500">Trạng thái</th>
                                        <th class="py-3 px-2 text-sm text-gray-500">Thời gian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentDeposits as $deposit)
                                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                            <td class="py-4 px-2 font-mono text-sm">#{{ $deposit->deposit_code }}</td>
                                            <td class="py-4 px-2 font-bold">{{ number_format($deposit->amount) }}đ</td>
                                            <td class="py-4 px-2">
                                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $deposit->status == 'completed' ? 'bg-green-100 text-green-700' : ($deposit->status == 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                                    {{ $deposit->status }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-2 text-sm text-gray-500">{{ $deposit->created_at->format('H:i d/m/Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

<script>
    function formatCurrency(input) {
        let value = input.value.replace(/\D/g, '');
        if (value) input.value = parseInt(value).toLocaleString('vi-VN');
    }
    function setQuickAmount(amt) {
        document.getElementById('amount-input').value = amt.toLocaleString('vi-VN');
    }
    function copyText(text, label) {
        navigator.clipboard.writeText(text).then(() => {
            if(window.Swal) Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Đã sao chép ' + label, showConfirmButton: false, timer: 1500 });
        });
    }

    @if ($pendingDeposit)
        const expiresAt = new Date("{{ $pendingDeposit->expires_at }}").getTime();
        const countdownTimer = setInterval(function() {
            const now = new Date().getTime();
            const distance = expiresAt - now;
            if (distance < 0) {
                clearInterval(countdownTimer);
                document.getElementById("timer-text").innerHTML = "HẾT HẠN";
                return;
            }
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            document.getElementById("timer-text").innerHTML = minutes + ":" + (seconds < 10 ? "0" + seconds : seconds);
        }, 1000);
    @endif
</script>
@endsection

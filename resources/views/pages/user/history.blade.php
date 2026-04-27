@extends('layouts.app')

@section('content')
<main class="bg-premium-cream min-h-screen pb-20 pt-10">
    <div class="container mx-auto px-4 lg:px-6">
        <nav class="text-sm text-gray-500 mb-8 font-sans">
            <a href="{{ route('home') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2 opacity-50">/</span>
            <span class="text-premium-red font-semibold">Lịch sử đơn hàng</span>
        </nav>

        <div class="text-center mb-10">
            <h1 class="text-4xl lg:text-5xl font-serif font-bold text-premium-text mb-4">Hành Trình Đơn Hàng</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-transparent via-premium-gold to-transparent mx-auto rounded-full"></div>
            <p class="mt-4 text-gray-500 font-sans italic">Theo dõi và quản lý các món quà ý nghĩa của bạn</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-1">
                @include('pages.user.sidebar', ['active_sidebar' => 'history'])
            </div>

            <div class="lg:col-span-3 space-y-6">
                <!-- Search & Filter Bar -->
                <div class="bg-white rounded-2xl shadow-sm border border-premium-gold/10 p-2">
                    <form action="{{ route('user.history') }}" method="GET" class="relative flex items-center">
                        <input type="text" name="q" value="{{ $search }}"
                            placeholder="Tìm kiếm theo mã đơn hàng hoặc tên sản phẩm..."
                            class="w-full bg-transparent border-none rounded-xl py-4 pl-6 pr-14 text-sm text-premium-text placeholder-gray-400 focus:ring-0">
                        <button type="submit"
                            class="absolute right-2 bg-premium-red text-premium-gold p-3 rounded-xl hover:bg-premium-redLight transition-all shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                @if ($search)
                    <div class="flex items-center justify-between px-2">
                        <p class="text-sm text-gray-500">Kết quả tìm kiếm cho: <span class="font-bold text-premium-text">"{{ $search }}"</span> ({{ $orders->count() }} đơn hàng)</p>
                        <a href="{{ route('user.history') }}" class="text-xs font-bold text-premium-red hover:underline flex items-center gap-1">
                            <i class="fa-solid fa-rotate-left"></i> Làm mới
                        </a>
                    </div>
                @endif

                @if($orders->isEmpty())
                    <div class="py-20 text-center fade-in">
                        <div class="w-32 h-32 mx-auto mb-8 bg-white/50 rounded-full flex items-center justify-center text-premium-gold/20 border border-premium-gold/10">
                            <i class="fa-solid fa-box-open text-6xl"></i>
                        </div>
                        <h2 class="text-3xl font-serif font-bold text-premium-text mb-4 tracking-tight">Hành trình trống trải</h2>
                        <p class="text-gray-500 mb-10 max-w-md mx-auto font-light leading-relaxed">
                            Hiện tại bạn chưa có đơn hàng nào. Hãy khám phá bộ sưu tập quà tặng cao cấp của chúng tôi ngay hôm nay.
                        </p>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 bg-premium-red text-premium-gold px-12 py-4 rounded-full font-bold uppercase tracking-[0.2em] hover:bg-premium-redLight hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                            <i class="fa-solid fa-cart-shopping"></i>
                            Bắt đầu mua sắm
                        </a>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach ($orders as $order)
                            @php
                                $statusSteps = [
                                    'pending' => 1,
                                    'paid' => 2,
                                    'processing' => 3,
                                    'shipping' => 4,
                                    'completed' => 5,
                                    'cancelled' => 0
                                ];
                                
                                $statusConfig = [
                                    'pending' => ['label' => 'Chờ xác nhận', 'icon' => 'fa-clock', 'color' => 'text-amber-500', 'bg' => 'bg-amber-50'],
                                    'paid' => ['label' => 'Đã thanh toán', 'icon' => 'fa-check-circle', 'color' => 'text-blue-500', 'bg' => 'bg-blue-50'],
                                    'processing' => ['label' => 'Đang xử lý', 'icon' => 'fa-spinner fa-spin', 'color' => 'text-indigo-500', 'bg' => 'bg-indigo-50'],
                                    'shipping' => ['label' => 'Đang giao', 'icon' => 'fa-truck-fast', 'color' => 'text-purple-500', 'bg' => 'bg-purple-50'],
                                    'completed' => ['label' => 'Hoàn thành', 'icon' => 'fa-house-circle-check', 'color' => 'text-emerald-500', 'bg' => 'bg-emerald-50'],
                                    'cancelled' => ['label' => 'Đã hủy', 'icon' => 'fa-circle-xmark', 'color' => 'text-red-500', 'bg' => 'bg-red-50']
                                ];

                                $currentStatus = $statusConfig[$order->status] ?? ['label' => $order->status, 'icon' => 'fa-question', 'color' => 'text-gray-500', 'bg' => 'bg-gray-50'];
                                $currentStep = $statusSteps[$order->status] ?? 0;
                                $orderId = 'order-' . $order->id;
                            @endphp

                            <div class="group bg-white rounded-3xl shadow-sm hover:shadow-xl border border-premium-gold/10 transition-all duration-300 overflow-hidden">
                                <!-- Order Summary Header -->
                                <div onclick="toggleOrder('{{ $orderId }}')" class="cursor-pointer p-6 sm:p-8">
                                    <div class="flex flex-wrap items-center justify-between gap-6">
                                        <div class="flex items-center gap-6">
                                            <div class="w-14 h-14 bg-premium-cream rounded-2xl flex items-center justify-center text-premium-red shrink-0 group-hover:bg-premium-red group-hover:text-premium-gold transition-colors duration-300">
                                                <i class="fa-solid fa-receipt text-2xl"></i>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-3 mb-1">
                                                    <span class="text-xs font-bold uppercase tracking-widest text-gray-400">Đơn hàng</span>
                                                    <span class="font-serif font-bold text-premium-text text-lg">#{{ $order->order_code }}</span>
                                                </div>
                                                <p class="text-sm text-gray-500">Đặt vào {{ $order->created_at->format('d/m/Y') }} lúc {{ $order->created_at->format('H:i') }}</p>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-4 ml-auto sm:ml-0">
                                            <div class="text-right mr-4 hidden sm:block">
                                                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Tổng cộng</p>
                                                <p class="text-xl font-bold text-premium-red">{{ number_format($order->total) }}đ</p>
                                            </div>
                                            <div class="flex flex-col items-end gap-2">
                                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold {{ $currentStatus['bg'] }} {{ $currentStatus['color'] }} shadow-sm">
                                                    <i class="fa-solid {{ $currentStatus['icon'] }}"></i>
                                                    {{ $currentStatus['label'] }}
                                                </span>
                                                <span class="text-[10px] text-gray-400 uppercase tracking-tighter">Nhấn để xem chi tiết <i class="fa-solid fa-chevron-down ml-1 group-hover:translate-y-0.5 transition-transform" id="icon-{{ $orderId }}"></i></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Mini Preview of items -->
                                    <div class="mt-6 flex items-center gap-2 overflow-hidden">
                                        @if(is_array($order->items) || is_object($order->items))
                                            @foreach (collect($order->items)->take(4) as $item)
                                                <div class="w-10 h-10 rounded-lg border border-gray-100 overflow-hidden shrink-0 shadow-sm">
                                                    <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                                </div>
                                            @endforeach
                                            @if(count($order->items) > 4)
                                                <div class="w-10 h-10 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center text-[10px] font-bold text-gray-400 shrink-0">
                                                    +{{ count($order->items) - 4 }}
                                                </div>
                                            @endif
                                            <p class="text-xs text-gray-400 ml-2 italic">
                                                {{ count($order->items) }} sản phẩm
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Expanded Details -->
                                <div id="{{ $orderId }}" class="hidden border-t border-gray-50 bg-gray-50/50">
                                    <div class="p-6 sm:p-8">
                                        <!-- Status Timeline -->
                                        @if($order->status != 'cancelled')
                                            <div class="mb-12 relative">
                                                <div class="absolute top-5 left-0 w-full h-1 bg-gray-200 rounded-full"></div>
                                                <div class="absolute top-5 left-0 h-1 bg-premium-gold rounded-full transition-all duration-1000" style="width: {{ ($currentStep - 1) * 25 }}%"></div>
                                                
                                                <div class="relative flex justify-between">
                                                    @php
                                                        $steps = [
                                                            ['id' => 1, 'label' => 'Đặt hàng', 'icon' => 'fa-shopping-cart'],
                                                            ['id' => 2, 'label' => 'Thanh toán', 'icon' => 'fa-credit-card'],
                                                            ['id' => 3, 'label' => 'Xử lý', 'icon' => 'fa-box'],
                                                            ['id' => 4, 'label' => 'Giao hàng', 'icon' => 'fa-truck'],
                                                            ['id' => 5, 'label' => 'Hoàn thành', 'icon' => 'fa-check-double']
                                                        ];
                                                    @endphp
                                                    @foreach($steps as $step)
                                                        <div class="flex flex-col items-center group/step">
                                                            <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 transition-all duration-500 {{ $currentStep >= $step['id'] ? 'bg-premium-gold text-white shadow-lg scale-110' : 'bg-white text-gray-300 border-2 border-gray-200' }}">
                                                                <i class="fa-solid {{ $step['icon'] }} text-sm"></i>
                                                            </div>
                                                            <span class="mt-3 text-[10px] font-bold uppercase tracking-wider {{ $currentStep >= $step['id'] ? 'text-premium-text' : 'text-gray-400' }}">{{ $step['label'] }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <div class="mb-10 p-4 bg-red-50 rounded-2xl border border-red-100 flex items-center gap-4 text-red-700">
                                                <i class="fa-solid fa-circle-exclamation text-2xl"></i>
                                                <div>
                                                    <p class="font-bold">Đơn hàng đã bị hủy</p>
                                                    <p class="text-sm opacity-80">Rất tiếc, đơn hàng này không thể tiếp tục xử lý.</p>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                                            <!-- Product List -->
                                            <div class="lg:col-span-2 space-y-4">
                                                <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 flex items-center gap-2">
                                                    <i class="fa-solid fa-list-ul"></i> Chi tiết sản phẩm
                                                </h4>
                                                @foreach ($order->items as $item)
                                                    <div class="bg-white p-4 rounded-2xl flex gap-4 items-center shadow-sm border border-gray-100 group/item hover:border-premium-gold/30 transition-colors">
                                                        <a href="{{ route('product.detail', $item['slug'] ?? $item['id']) }}" class="w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden border border-gray-100 bg-gray-50 shadow-inner block">
                                                            <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                                        </a>
                                                        <div class="flex-grow min-w-0">
                                                            <a href="{{ route('product.detail', $item['slug'] ?? $item['id']) }}" class="block">
                                                                <h4 class="font-bold text-premium-text truncate group-hover/item:text-premium-red transition-colors">{{ $item['name'] }}</h4>
                                                            </a>
                                                            <p class="text-sm text-gray-500 font-sans">{{ number_format($item['price']) }}đ <span class="mx-1 text-gray-300">×</span> {{ $item['quantity'] }}</p>
                                                        </div>
                                                        <div class="text-right flex-shrink-0 flex flex-col items-end gap-3">
                                                            <span class="font-bold text-premium-red text-lg font-mono">{{ number_format($item['price'] * $item['quantity']) }}đ</span>
                                                            @if($order->status == 'completed')
                                                                @php
                                                                    $hasReviewed = \App\Models\Review::where('user_id', auth()->id())
                                                                        ->where('order_id', $order->id)
                                                                        ->where('product_id', $item['id'])
                                                                        ->exists();
                                                                @endphp
                                                                
                                                                @if(!$hasReviewed)
                                                                    <button onclick="openReviewModal('{{ $order->id }}', '{{ $item['id'] }}', '{{ addslashes($item['name']) }}', '{{ $item['image'] ?? '' }}')" 
                                                                        class="group/btn relative px-4 py-1.5 overflow-hidden rounded-lg">
                                                                        <span class="relative z-10 text-[10px] font-bold uppercase tracking-widest text-premium-gold group-hover/btn:text-white transition-colors duration-300">Viết đánh giá</span>
                                                                        <div class="absolute inset-0 bg-premium-red translate-y-full group-hover/btn:translate-y-0 transition-transform duration-300"></div>
                                                                        <div class="absolute inset-0 border-2 border-premium-red rounded-lg"></div>
                                                                    </button>
                                                                @else
                                                                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg flex items-center gap-1">
                                                                        <i class="fa-solid fa-circle-check"></i> Đã đánh giá
                                                                    </span>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach

                                                <!-- Financial Summary -->
                                                <div class="mt-8 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-3">
                                                    <div class="flex justify-between text-sm">
                                                        <span class="text-gray-500">Tạm tính:</span>
                                                        <span class="font-medium text-premium-text">{{ number_format($order->total - ($order->shipping_fee ?? 0) + ($order->discount_amount ?? 0)) }}đ</span>
                                                    </div>
                                                    @if($order->discount_amount)
                                                        <div class="flex justify-between text-sm items-center">
                                                            <div class="flex items-center gap-2">
                                                                <span class="text-gray-500">Giảm giá</span>
                                                                <span class="px-2 py-0.5 bg-premium-red/10 text-premium-red text-[9px] font-bold rounded uppercase tracking-wider">FREE</span>
                                                                <span class="text-gray-400 text-xs">:</span>
                                                            </div>
                                                            <span class="font-bold text-premium-red">-{{ number_format($order->discount_amount) }}đ</span>
                                                        </div>
                                                    @endif
                                                    <div class="flex justify-between text-sm">
                                                        <span class="text-gray-500">Phí vận chuyển:</span>
                                                        <span class="font-medium text-premium-text">
                                                            @if(($order->shipping_fee ?? 0) > 0)
                                                                {{ number_format($order->shipping_fee) }}đ
                                                            @else
                                                                Miễn phí
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <div class="h-px bg-gray-100 my-4"></div>
                                                    <div class="flex justify-between items-center">
                                                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-premium-text">Tổng thanh toán</span>
                                                        <span class="text-2xl font-bold text-premium-red font-sans tracking-tighter">{{ number_format($order->total) }}đ</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Information Sidebar -->
                                            <div class="space-y-6">
                                                <div class="bg-premium-cream/50 p-6 rounded-3xl border border-premium-gold/20 space-y-6">
                                                    <h4 class="text-xs font-bold uppercase tracking-widest text-premium-gold flex items-center gap-2">
                                                        <i class="fa-solid fa-circle-info"></i> Thông tin nhận hàng
                                                    </h4>
                                                    
                                                    <div class="space-y-4">
                                                        <div class="flex gap-4">
                                                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-premium-red shadow-sm">
                                                                <i class="fa-solid fa-user text-sm"></i>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] uppercase font-bold text-gray-400">Người nhận</p>
                                                                <p class="text-sm font-bold text-premium-text">{{ $order->fullname }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="flex gap-4">
                                                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-premium-red shadow-sm">
                                                                <i class="fa-solid fa-phone text-sm"></i>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] uppercase font-bold text-gray-400">Số điện thoại</p>
                                                                <p class="text-sm font-bold text-premium-text">{{ $order->phone }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="flex gap-4">
                                                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-premium-red shadow-sm">
                                                                <i class="fa-solid fa-location-dot text-sm"></i>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] uppercase font-bold text-gray-400">Địa chỉ</p>
                                                                <p class="text-sm font-medium text-premium-text leading-relaxed">{{ $order->address }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="flex gap-4">
                                                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-premium-red shadow-sm">
                                                                <i class="fa-solid fa-credit-card text-sm"></i>
                                                            </div>
                                                            <div>
                                                                <p class="text-[10px] uppercase font-bold text-gray-400">Thanh toán</p>
                                                                <p class="text-sm font-bold text-premium-text">
                                                                    {{ $order->payment_method == 'cod' ? 'Thanh toán khi nhận hàng' : 'Thanh toán số dư' }}
                                                                </p>
                                                            </div>
                                                        </div>

                                                        @if($order->note)
                                                            <div class="flex gap-4">
                                                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-premium-red shadow-sm">
                                                                    <i class="fa-solid fa-comment-dots text-sm"></i>
                                                                </div>
                                                                <div class="flex-grow">
                                                                    <p class="text-[10px] uppercase font-bold text-gray-400">Ghi chú</p>
                                                                    <div class="mt-1 p-3 bg-white/50 rounded-xl text-xs text-gray-600 italic border border-white">
                                                                        "{{ $order->note }}"
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="pt-4 border-t border-premium-gold/10">
                                                        <button class="w-full py-3 bg-white text-premium-text text-xs font-bold uppercase tracking-widest rounded-xl border border-premium-gold/20 hover:bg-premium-gold hover:text-white transition-all shadow-sm">
                                                            <i class="fa-solid fa-headset mr-2"></i> Cần hỗ trợ?
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- Pagination (if needed) -->
                <div class="mt-10">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal (Enhanced) -->
    <div id="reviewModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-premium-text/80 backdrop-blur-md" onclick="closeReviewModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[95%] max-w-4xl max-h-[90vh] overflow-y-auto no-scrollbar my-4">
            <div class="bg-white rounded-[2rem] md:rounded-[3rem] shadow-2xl overflow-hidden border border-premium-gold/20 animate-fade-in-up flex flex-col md:flex-row">
                <!-- Left Side: Header & Product (Desktop: 40%) -->
                <div class="bg-premium-red w-full md:w-[40%] p-8 md:p-12 text-center flex flex-col justify-center items-center relative overflow-hidden shrink-0">
                    <!-- Background texture -->
                    <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                        <i class="fa-solid fa-star text-[150px] md:text-[300px] -rotate-12"></i>
                    </div>
                    
                    <div class="relative z-10 space-y-8 w-full">
                        <div class="space-y-2">
                            <h3 class="text-2xl md:text-4xl font-serif font-bold text-premium-gold">Chia Sẻ</h3>
                            <p class="text-premium-gold/70 text-[10px] md:text-xs uppercase tracking-[0.3em]">Trải nghiệm quý giá</p>
                        </div>

                        <div class="p-2 bg-white/10 rounded-[2.5rem] backdrop-blur-sm border border-white/10">
                            <div class="bg-white rounded-[2rem] p-4 shadow-xl">
                                <div class="aspect-square w-full rounded-2xl overflow-hidden mb-4">
                                    <img id="modal_product_img" src="" class="w-full h-full object-cover">
                                </div>
                                <h4 id="modal_product_name" class="text-premium-text font-serif font-bold text-sm md:text-base line-clamp-2"></h4>
                                <div class="mt-2 pt-2 border-t border-gray-100">
                                    <p class="text-[9px] text-gray-400 uppercase font-bold tracking-widest">Mã đơn: <span id="modal_order_code_display" class="text-premium-red"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button onclick="closeReviewModal()" class="md:hidden absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-black/20 text-premium-gold">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                
                <!-- Right Side: Form (Desktop: 60%) -->
                <div class="w-full md:w-[60%] p-8 md:p-14 relative">
                    <button onclick="closeReviewModal()" class="hidden md:flex absolute top-8 right-8 w-10 h-10 items-center justify-center rounded-full bg-gray-50 text-gray-400 hover:bg-premium-cream hover:text-premium-red transition-all">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>

                    <form action="{{ route('reviews.store') }}" method="POST" class="space-y-10">
                        @csrf
                        <input type="hidden" name="order_id" id="modal_order_id">
                        <input type="hidden" name="product_id" id="modal_product_id">
                        
                        <div class="space-y-6">
                            <div class="space-y-4">
                                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Bạn cảm thấy sản phẩm này thế nào?</label>
                                <div class="flex gap-4 text-4xl md:text-5xl text-gray-100" id="modal-star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star cursor-pointer hover:text-premium-gold hover:scale-110 transition-all duration-300" data-rating="{{ $i }}" onclick="setModalRating({{ $i }})"></i>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="modal-rating-input" value="5" required>
                                <p class="text-[11px] text-premium-goldDark font-bold uppercase tracking-widest" id="modal-rating-desc">Tuyệt vời - Rất hài lòng</p>
                            </div>

                            <div class="space-y-4 pt-4">
                                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Lời nhắn từ trái tim</label>
                                <textarea name="comment" rows="5" 
                                    class="w-full bg-gray-50 border-2 border-gray-50 rounded-[2rem] p-6 text-sm focus:outline-none focus:border-premium-gold focus:bg-white transition-all shadow-inner leading-relaxed" 
                                    placeholder="Hãy chia sẻ những điều bạn yêu thích nhất về món quà này..."></textarea>
                            </div>
                        </div>

                        <button type="submit" class="group relative w-full h-16 overflow-hidden rounded-2xl bg-premium-red shadow-xl hover:shadow-2xl transition-all duration-500">
                            <span class="relative z-10 text-premium-gold font-bold uppercase tracking-[0.2em] group-hover:scale-105 transition-transform inline-block">
                                Gửi trao đánh giá <i class="fa-solid fa-paper-plane ml-3 text-xs"></i>
                            </span>
                            <div class="absolute inset-0 bg-premium-redLight translate-x-full group-hover:translate-x-0 transition-transform duration-700 ease-out"></div>
                        </button>

                        <p class="text-center text-[10px] text-gray-400 italic">"Mọi đóng góp của bạn đều giúp chúng tôi hoàn thiện hơn mỗi ngày."</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    function toggleOrder(id) {
        const content = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        const isHidden = content.classList.contains('hidden');
        
        // Close all other expanded orders for a cleaner accordion effect (optional)
        // document.querySelectorAll('[id^="order-"]').forEach(el => {
        //     if(el.id !== id) el.classList.add('hidden');
        // });

        if (isHidden) {
            content.classList.remove('hidden');
            content.classList.add('animate-fade-in-up');
            icon.style.transform = 'rotate(180deg)';
        } else {
            content.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }

    function openReviewModal(orderId, productId, productName, productImg) {
        document.getElementById('modal_order_id').value = orderId;
        document.getElementById('modal_product_id').value = productId;
        document.getElementById('modal_product_name').innerText = productName;
        document.getElementById('modal_product_img').src = productImg;
        
        // Find order code for display
        const orderCard = document.querySelector(`[onclick="toggleOrder('order-${orderId}')"]`);
        const orderCodeElement = orderCard.querySelector('.text-premium-text.text-lg');
        const orderCode = orderCodeElement ? orderCodeElement.innerText : '...';
        document.getElementById('modal_order_code_display').innerText = orderCode;
        
        document.getElementById('reviewModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setModalRating(5);
    }

    function closeReviewModal() {
        document.getElementById('reviewModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function setModalRating(rating) {
        document.getElementById('modal-rating-input').value = rating;
        const stars = document.querySelectorAll('#modal-star-rating i');
        const desc = document.getElementById('modal-rating-desc');
        const labels = {
            1: 'Rất tệ - Không hài lòng',
            2: 'Tệ - Cần cải thiện',
            3: 'Bình thường - Tạm được',
            4: 'Tốt - Hài lòng',
            5: 'Tuyệt vời - Rất hài lòng'
        };
        
        desc.innerText = labels[rating];

        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.remove('text-gray-200');
                star.classList.add('text-premium-gold');
            } else {
                star.classList.add('text-gray-200');
                star.classList.remove('text-premium-gold');
            }
        });
    }
</script>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.4s ease-out forwards;
    }
</style>
@endsection

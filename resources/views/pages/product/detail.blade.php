@extends('layouts.app')

@section('styles')
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(212, 175, 55, 0.2);
    }
    .product-thumb:hover { border-color: rgba(212, 175, 55, 0.5); transform: translateY(-2px); }
    .product-thumb.active { border-color: #d4af37; box-shadow: 0 0 15px rgba(212, 175, 55, 0.3); transform: translateY(-2px); }
    .main-img-container { cursor: crosshair; }
    .main-img-container img { transition: transform 0.1s ease-out; }
    .nav-btn { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(4px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .nav-btn:hover { background: #4a0e12; color: #d4af37; }
    .sticky-buy { position: sticky; top: 100px; }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    .float-anim { animation: float 4s ease-in-out infinite; }
    .tab-btn { position: relative; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .tab-btn::after { content: ''; position: absolute; bottom: -2px; left: 50%; width: 0; height: 2px; background: #4a0e12; transition: all 0.4s ease; transform: translateX(-50%); }
    .tab-btn.active { color: #4a0e12; }
    .tab-btn.active::after { width: 100%; }
    .tab-pane { display: none; animation: fadeIn 0.5s ease-out forwards; }
    .tab-pane.active { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection

@section('content')
<main class="bg-premium-cream min-h-screen pb-20 pt-8 lg:pt-12 overflow-x-hidden">
    <div class="fixed top-0 right-0 -z-10 opacity-5 pointer-events-none translate-x-1/4 -translate-y-1/4">
        <img src="https://cdn-icons-png.flaticon.com/512/3966/3966953.png" class="w-[600px] rotate-12" alt="">
    </div>

    <div class="container mx-auto px-4 md:px-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <nav class="text-[11px] md:text-sm text-gray-400 font-sans tracking-wide">
                <a href="{{ url('/') }}" class="hover:text-premium-red transition-colors uppercase">Trang chủ</a>
                <span class="mx-3 opacity-30">/</span>
                @if($product->category)
                    <a href="{{ route('category', $product->category->slug) }}" class="hover:text-premium-red transition-colors uppercase">{{ $product->category->name }}</a>
                    <span class="mx-3 opacity-30">/</span>
                @endif
                <span class="text-premium-red font-bold uppercase tracking-tighter">{{ $product->name }}</span>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 xl:gap-20">
            <div class="lg:col-span-7 xl:col-span-7">
                <div class="flex flex-col gap-6 animate-fade-in-up">
                    @php
                        $images = $product->images_list;
                        $main_image = $product->first_image;
                    @endphp
                    <div class="w-full relative group">
                        <div class="main-img-container aspect-square rounded-3xl overflow-hidden bg-white border border-premium-gold/10 shadow-[0_30px_60px_rgba(0,0,0,0.08)] relative"
                            onmousemove="zoomImage(event, this)" onmouseleave="resetZoom(this)">
                            <a id="main-product-link" href="{{ $main_image }}" onclick="event.preventDefault(); openFancybox()">
                                <img id="main-product-img" src="{{ $main_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-all duration-300" style="transform-origin: center center;">
                            </a>
                            @if(count($images) > 1)
                                <div class="absolute inset-x-4 top-1/2 -translate-y-1/2 flex justify-between pointer-events-none opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                                    <button onclick="prevImage(event)" class="nav-btn w-12 h-12 rounded-full flex items-center justify-center pointer-events-auto shadow-lg text-premium-red"><i class="fa-solid fa-chevron-left"></i></button>
                                    <button onclick="nextImage(event)" class="nav-btn w-12 h-12 rounded-full flex items-center justify-center pointer-events-auto shadow-lg text-premium-red"><i class="fa-solid fa-chevron-right"></i></button>
                                </div>
                            @endif
                            @if($product->discount_percentage > 0)
                                <div class="absolute top-6 left-6 flex flex-col gap-2">
                                    <span class="bg-premium-red text-premium-gold px-3 py-1.5 font-bold text-[10px] rounded-lg shadow-lg uppercase tracking-wider">
                                        Giảm {{ $product->discount_percentage }}%
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                    @if(count($images) > 1)
                        <div class="flex gap-4 overflow-x-auto no-scrollbar py-2 px-1">
                            @foreach($images as $index => $img_url)
                                <div onclick="changeImage('{{ $img_url }}', this, {{ $index }})" data-index="{{ $index }}"
                                    class="product-thumb flex-shrink-0 w-20 h-20 md:w-24 md:h-24 aspect-square rounded-2xl overflow-hidden border-2 cursor-pointer transition-all bg-white shadow-sm hover:shadow-md {{ $index === 0 ? 'active border-premium-gold' : 'border-transparent' }}">
                                    <img src="{{ $img_url }}" class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5 xl:col-span-5">
                <div class="sticky-buy space-y-8 animate-fade-in-up" style="animation-delay: 200ms">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="inline-block w-8 h-[1px] bg-premium-gold"></span>
                            <span class="text-premium-gold tracking-[3px] uppercase text-xs font-bold leading-none">
                                {{ $product->category->name ?? 'Premium Collection' }}
                            </span>
                        </div>
                        <h1 class="text-4xl lg:text-6xl font-serif font-bold text-premium-text leading-tight">{{ $product->name }}</h1>
                        <div class="flex items-center gap-4 text-sm text-gray-400">
                            <div class="flex text-premium-gold items-center gap-1">
                                <span class="font-bold text-lg text-premium-red pt-0.5">{{ number_format($product->reviews_avg_rating ?? 0, 1) }}</span>
                                <div class="flex text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= round($product->reviews_avg_rating ?? 0) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                            <span>|</span>
                            <span>Đã bán {{ number_format($product->sold_count ?? 0) }}+</span>
                            <span>|</span>
                            @if($product->quantity > 0)
                                <span class="text-green-600 font-medium">Còn {{ number_format($product->quantity) }} sản phẩm</span>
                            @else
                                <span class="text-red-500 font-medium">Hết hàng</span>
                            @endif
                        </div>
                    </div>

                    <div class="glass-card p-6 lg:p-8 rounded-3xl shadow-xl">
                        <div class="flex flex-wrap items-baseline gap-4 mb-6">
                            <span class="text-4xl lg:text-5xl font-bold text-premium-red font-sans tracking-tighter">{{ number_format($product->price) }}đ</span>
                            @if(!empty($product->old_price))
                                <span class="text-xl text-gray-400 line-through decoration-1 ml-2">{{ number_format($product->old_price) }}đ</span>
                            @endif
                        </div>

                        @if($product->quantity > 0)
                            <div class="flex items-center gap-6 mb-8">
                                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Số lượng:</label>
                                <div class="flex items-center border border-premium-gold/30 rounded-full h-12 bg-white px-2">
                                    <button onclick="updateQty(-1)" class="w-10 h-10 flex items-center justify-center text-premium-red hover:bg-premium-cream rounded-full transition-all"><i class="fa-solid fa-minus text-xs"></i></button>
                                    <input type="number" id="buy-qty" value="1" min="1" max="{{ $product->quantity }}" class="w-12 text-center bg-transparent font-bold outline-none" readonly>
                                    <button onclick="updateQty(1)" class="w-10 h-10 flex items-center justify-center text-premium-red hover:bg-premium-cream rounded-full transition-all"><i class="fa-solid fa-plus text-xs"></i></button>
                                </div>
                            </div>
                            <div class="flex flex-col gap-4">
                                <button onclick="addToCart({{ $product->id }})" class="w-full bg-premium-red text-premium-gold h-14 lg:h-16 rounded-2xl font-bold uppercase tracking-widest hover:bg-premium-redLight hover:-translate-y-1 transition-all shadow-xl shadow-premium-red/20 active:translate-y-0 flex items-center justify-center gap-3">
                                    <i class="fa-solid fa-cart-plus text-xl"></i>
                                    <span>Thêm vào giỏ hàng</span>
                                </button>
                            </div>
                        @else
                            <div class="flex flex-col gap-4">
                                <button disabled class="w-full bg-gray-200 text-gray-400 h-14 lg:h-16 rounded-2xl font-bold uppercase tracking-widest cursor-not-allowed flex items-center justify-center gap-3">
                                    <i class="fa-solid fa-ban text-xl"></i>
                                    <span>Tạm thời hết hàng</span>
                                </button>
                            </div>
                        @endif
                    </div>
                    <!-- Trust Markers (Separated) -->
                    <div class="pt-8 flex flex-col gap-6">
                        <div class="grid grid-cols-2 gap-y-8 gap-x-4">
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white shadow-sm border border-premium-gold/10 flex items-center justify-center">
                                    <i class="fa-solid fa-certificate text-premium-gold text-base"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-bold text-premium-text uppercase tracking-widest leading-tight">Chính Hãng</span>
                                    <span class="text-[9px] text-gray-400 uppercase tracking-tighter mt-1">Hoàn tiền 100%</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white shadow-sm border border-premium-gold/10 flex items-center justify-center">
                                    <i class="fa-solid fa-truck-fast text-premium-gold text-base"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-bold text-premium-text uppercase tracking-widest leading-tight">Giao Hỏa Tốc</span>
                                    <span class="text-[9px] text-gray-400 uppercase tracking-tighter mt-1">Trong vòng 2h</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white shadow-sm border border-premium-gold/10 flex items-center justify-center">
                                    <i class="fa-solid fa-box-open text-premium-gold text-base"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-bold text-premium-text uppercase tracking-widest leading-tight">Đổi Trả</span>
                                    <span class="text-[9px] text-gray-400 uppercase tracking-tighter mt-1">7 ngày miễn phí</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white shadow-sm border border-premium-gold/10 flex items-center justify-center">
                                    <i class="fa-solid fa-shield-halved text-premium-gold text-base"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-bold text-premium-text uppercase tracking-widest leading-tight">Bảo Mật</span>
                                    <span class="text-[9px] text-gray-400 uppercase tracking-tighter mt-1">Mã hóa SSL 100%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20 lg:mt-32 max-w-6xl mx-auto px-4">
            <div class="flex justify-center items-center gap-8 lg:gap-16 border-b border-premium-gold/10 mb-12">
                <button onclick="switchTab('tab-details', this)" class="tab-btn active text-sm lg:text-base font-bold uppercase tracking-[0.2em] py-4 text-gray-400 hover:text-premium-text">Thông tin chi tiết</button>
                <button onclick="switchTab('tab-reviews', this)" class="tab-btn text-sm lg:text-base font-bold uppercase tracking-[0.2em] py-4 text-gray-400 hover:text-premium-text">Đánh giá khách hàng</button>
            </div>

            <div id="tab-details" class="tab-pane active">
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-[2.5rem] p-8 lg:p-14 shadow-sm border border-premium-gold/10 relative">
                        <div class="prose prose-sm lg:prose-lg prose-stone max-w-none prose-headings:font-serif prose-headings:text-premium-text prose-p:text-gray-600 prose-p:leading-relaxed prose-strong:text-premium-red prose-img:rounded-3xl">
                            @if(!empty($product->description))
                                <div class="text-lg text-premium-red/90 font-serif italic mb-10 pb-10 border-b border-premium-gold/5">{!! nl2br(e($product->description)) !!}</div>
                            @endif
                            @if(!empty($product->content))
                                <div class="content-body text-gray-700 leading-relaxed">{!! $product->content !!}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div id="tab-reviews" class="tab-pane">
                <div class="lg:max-w-5xl mx-auto space-y-12">
                    <!-- Review Summary Card -->
                    <div class="bg-white rounded-[3rem] p-8 lg:p-12 shadow-[0_30px_100px_rgba(0,0,0,0.04)] border border-premium-gold/5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-premium-cream rounded-full -translate-y-1/2 translate-x-1/2 opacity-50 blur-3xl"></div>
                        
                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-12 items-center">
                            <!-- Overall Score -->
                            <div class="md:col-span-4 text-center space-y-4 border-b md:border-b-0 md:border-r border-gray-100 pb-8 md:pb-0 md:pr-12">
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-[0.3em]">Điểm trung bình</p>
                                <div class="flex flex-col items-center">
                                    <h3 class="text-7xl lg:text-8xl font-bold text-premium-red leading-none mb-2">
                                        {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                                    </h3>
                                    <div class="flex text-premium-gold text-xl gap-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= round($product->reviews_avg_rating ?? 0) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                        @endfor
                                    </div>
                                    <p class="text-xs text-gray-500 mt-4 font-sans italic">Dựa trên {{ $product->reviews->count() }} nhận xét</p>
                                </div>
                            </div>

                            <!-- Detailed Ratings Bar -->
                            <div class="md:col-span-5 space-y-3 px-0 md:px-4">
                                @php
                                    $totalReviews = $product->reviews->count();
                                    $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                                    foreach($product->reviews as $r) { $dist[$r->rating]++; }
                                @endphp
                                @foreach ($dist as $s => $count)
                                    @php $p = $totalReviews > 0 ? ($count / $totalReviews * 100) : 0; @endphp
                                    <div class="group flex items-center gap-4">
                                        <div class="flex items-center gap-1 w-8 shrink-0">
                                            <span class="text-xs font-bold text-premium-text">{{ $s }}</span>
                                            <i class="fa-solid fa-star text-[8px] text-premium-gold"></i>
                                        </div>
                                        <div class="flex-grow h-1.5 bg-gray-50 rounded-full overflow-hidden shadow-inner">
                                            <div class="h-full bg-gradient-to-r from-premium-gold to-premium-goldDark rounded-full transition-all duration-1000 group-hover:scale-x-105 origin-left" style="width: {{ $p }}%"></div>
                                        </div>
                                        <span class="text-[10px] text-gray-400 font-bold w-8 text-right">{{ round($p) }}%</span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- CTA Section -->
                            <div class="md:col-span-3 text-center md:text-right space-y-4">
                                <div class="bg-premium-cream rounded-2xl p-6 border border-premium-gold/10">
                                    <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mb-4">Bạn đã mua hàng?</p>
                                    <a href="{{ route('user.history') }}" class="group relative inline-flex items-center justify-center px-6 py-3 overflow-hidden font-bold rounded-xl bg-premium-red text-premium-gold transition-all duration-300 shadow-lg hover:shadow-premium-red/20">
                                        <span class="relative z-10 text-[10px] uppercase tracking-[0.1em]">Viết đánh giá</span>
                                        <div class="absolute inset-0 bg-premium-redLight translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                                    </a>
                                    <p class="text-[9px] text-gray-400 mt-3 italic leading-snug">Chia sẻ cảm nhận để nhận ưu đãi cho lần mua sau</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($canReview)
                        <div class="animate-fade-in-up bg-white rounded-[2.5rem] p-8 lg:p-12 shadow-xl border border-premium-red/5">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-12 h-12 bg-premium-red rounded-2xl flex items-center justify-center text-premium-gold">
                                    <i class="fa-solid fa-pen-nib"></i>
                                </div>
                                <h3 class="text-2xl font-serif font-bold text-premium-text">Viết đánh giá của bạn</h3>
                            </div>
                            
                            <form action="{{ route('reviews.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="order_id" value="{{ $orderId }}">
                                
                                <div class="space-y-6">
                                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 shadow-inner">
                                        <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 text-center">Xếp hạng của bạn</label>
                                        <div class="flex justify-center gap-3 text-4xl text-gray-200" id="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa-solid fa-star cursor-pointer hover:text-premium-gold hover:scale-110 transition-all duration-300" data-value="{{ $i }}"></i>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input" value="5" required>
                                        <p class="text-center text-[10px] text-gray-400 mt-4 uppercase tracking-tighter" id="rating-desc">Tuyệt vời - Rất hài lòng</p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <label for="comment" class="block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Nội dung đánh giá</label>
                                    <textarea name="comment" id="comment" rows="4" 
                                        class="w-full bg-gray-50 border-2 border-gray-50 rounded-3xl p-6 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm shadow-inner"
                                        placeholder="Sản phẩm này có gì đặc biệt? Hãy chia sẻ cảm nhận của bạn..."></textarea>
                                    
                                    <button type="submit" class="w-full h-14 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest shadow-xl hover:bg-premium-redLight hover:-translate-y-1 active:translate-y-0 transition-all flex items-center justify-center gap-3 group">
                                        <span>Gửi đánh giá ngay</span>
                                        <i class="fa-solid fa-paper-plane text-xs group-hover:translate-x-1 transition-transform"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const stars = document.querySelectorAll('#rating-stars i');
                                const input = document.getElementById('rating-input');
                                const desc = document.getElementById('rating-desc');
                                const labels = {
                                    1: 'Rất tệ - Không hài lòng',
                                    2: 'Tệ - Cần cải thiện',
                                    3: 'Bình thường - Tạm được',
                                    4: 'Tốt - Hài lòng',
                                    5: 'Tuyệt vời - Rất hài lòng'
                                };

                                function setRating(value) {
                                    input.value = value;
                                    desc.innerText = labels[value];
                                    stars.forEach((s, idx) => {
                                        if (idx < value) {
                                            s.classList.remove('text-gray-200');
                                            s.classList.add('text-premium-gold');
                                        } else {
                                            s.classList.add('text-gray-200');
                                            s.classList.remove('text-premium-gold');
                                        }
                                    });
                                }

                                stars.forEach(star => {
                                    star.addEventListener('click', () => setRating(parseInt(star.dataset.value)));
                                });
                                setRating(5);
                            });
                        </script>
                    @endif

                    <!-- Review List Section -->
                    <div class="space-y-8">
                        <div class="flex items-center justify-between mb-2 px-2">
                            <h4 class="text-lg font-serif font-bold text-premium-text uppercase tracking-widest">Tất cả nhận xét</h4>
                            <div class="h-[1px] flex-grow mx-8 bg-premium-gold/10 hidden md:block"></div>
                            <div class="flex gap-2">
                                <button class="w-10 h-10 rounded-full border border-premium-gold/10 flex items-center justify-center text-premium-red hover:bg-premium-cream transition-colors"><i class="fa-solid fa-arrow-down-short-wide text-xs"></i></button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            @if ($product->reviews->isEmpty())
                                <div class="bg-white rounded-[2.5rem] p-20 text-center border border-dashed border-premium-gold/20">
                                    <div class="w-20 h-20 bg-premium-cream rounded-full flex items-center justify-center mx-auto mb-6 text-premium-gold/30">
                                        <i class="fa-solid fa-message-slash text-3xl"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic">Hành trình trải nghiệm của sản phẩm này đang chờ lời đánh giá đầu tiên của bạn...</p>
                                </div>
                            @else
                                @foreach ($product->reviews as $review)
                                    <div class="bg-white rounded-[2.5rem] p-8 lg:p-10 shadow-sm border border-gray-50 hover:shadow-xl hover:border-premium-gold/5 transition-all duration-500 group">
                                        <div class="flex flex-col md:flex-row gap-8 items-start">
                                            <!-- Reviewer Info -->
                                            <div class="md:w-48 shrink-0 flex flex-row md:flex-col items-center md:items-start gap-4 md:border-r border-gray-50 md:pr-8">
                                                @php
                                                    $colors = ['bg-amber-100 text-amber-700', 'bg-emerald-100 text-emerald-700', 'bg-blue-100 text-blue-700', 'bg-rose-100 text-rose-700', 'bg-indigo-100 text-indigo-700'];
                                                    $userColor = $colors[($review->user->id ?? 0) % count($colors)];
                                                @endphp
                                                <div class="w-16 h-16 rounded-2xl {{ $userColor }} flex items-center justify-center text-xl font-serif font-bold shadow-sm group-hover:scale-110 transition-transform duration-500">
                                                    {{ substr($review->user->username ?? 'U', 0, 1) }}
                                                </div>
                                                <div class="space-y-1">
                                                    <h5 class="font-bold text-premium-text text-sm truncate max-w-[120px]">{{ $review->user->username ?? 'Khách hàng' }}</h5>
                                                    <div class="flex items-center gap-1.5 text-[9px] text-emerald-600 font-bold uppercase tracking-wider bg-emerald-50 px-2 py-0.5 rounded-full">
                                                        <i class="fa-solid fa-circle-check"></i>
                                                        <span>Verified</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Content -->
                                            <div class="flex-grow space-y-4">
                                                <div class="flex flex-wrap items-center justify-between gap-4">
                                                    <div class="flex text-premium-gold text-[10px] gap-0.5 bg-premium-cream px-3 py-1.5 rounded-full shadow-inner">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="{{ $i <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                                        @endfor
                                                    </div>
                                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter italic">
                                                        Đã đánh giá vào {{ $review->created_at->diffForHumans() }}
                                                    </span>
                                                </div>

                                                <div class="relative">
                                                    <i class="fa-solid fa-quote-left absolute -top-2 -left-4 text-premium-gold/10 text-3xl pointer-events-none"></i>
                                                    @if (!empty($review->comment))
                                                        <p class="text-gray-600 leading-relaxed text-sm font-sans relative z-10 px-2">
                                                            {!! nl2br(e($review->comment)) !!}
                                                        </p>
                                                    @else
                                                        <p class="text-gray-400 italic text-sm font-sans px-2">Khách hàng không để lại nội dung nhận xét.</p>
                                                    @endif
                                                </div>

                                                <!-- Review Footer Actions -->
                                                <div class="flex items-center gap-6 pt-4">
                                                    <button class="flex items-center gap-2 text-[10px] font-bold text-gray-400 hover:text-premium-red transition-colors group/like">
                                                        <i class="fa-regular fa-thumbs-up group-hover/like:scale-125 transition-transform"></i>
                                                        <span>Hữu ích (0)</span>
                                                    </button>
                                                    <button class="flex items-center gap-2 text-[10px] font-bold text-gray-400 hover:text-premium-text transition-colors">
                                                        <i class="fa-regular fa-flag"></i>
                                                        <span>Báo cáo</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($relatedProducts->count() > 0)
            <div class="mt-24 lg:mt-40">
                <div class="text-center mb-10 lg:mb-16 space-y-3 lg:space-y-4">
                    <span class="text-premium-red font-sans uppercase tracking-[0.4em] text-xs lg:text-sm">Sản phẩm cùng loại</span>
                    <h2 class="text-3xl lg:text-5xl font-serif text-premium-text font-bold">Quà Tặng Tương Tự</h2>
                    <div class="w-20 lg:w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-8">
                    @foreach($relatedProducts as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        @endif

        @if($recommendedProducts->count() > 0)
            <div class="mt-24 lg:mt-32">
                <div class="text-center mb-10 lg:mb-16 space-y-3 lg:space-y-4">
                    <span class="text-premium-red font-sans uppercase tracking-[0.4em] text-xs lg:text-sm">Được yêu thích nhất</span>
                    <h2 class="text-3xl lg:text-5xl font-serif text-premium-text font-bold">Gợi Ý Riêng Cho Bạn</h2>
                    <div class="w-20 lg:w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-8">
                    @foreach($recommendedProducts as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</main>
@endsection

@section('scripts')
<script>
    let currentImgIdx = 0;
    const allImages = {!! json_encode($product->images_list) !!};

    function changeImage(url, el, index) {
        currentImgIdx = index;
        const mainImg = document.getElementById('main-product-img');
        const mainLink = document.getElementById('main-product-link');
        mainImg.style.opacity = 0.5;
        setTimeout(() => {
            mainImg.src = url;
            if (mainLink) mainLink.href = url;
            mainImg.style.opacity = 1;
            document.querySelectorAll('.product-thumb').forEach(item => item.classList.remove('active', 'border-premium-gold'));
            if (el) el.classList.add('active', 'border-premium-gold');
        }, 150);
    }

    function nextImage(e) { if(e) e.stopPropagation(); currentImgIdx = (currentImgIdx + 1) % allImages.length; updateMainImageFromIdx(); }
    function prevImage(e) { if(e) e.stopPropagation(); currentImgIdx = (currentImgIdx - 1 + allImages.length) % allImages.length; updateMainImageFromIdx(); }
    function updateMainImageFromIdx() {
        const url = allImages[currentImgIdx];
        const thumb = document.querySelector(`.product-thumb[data-index="${currentImgIdx}"]`);
        changeImage(url, thumb, currentImgIdx);
    }

    function zoomImage(e, container) {
        if (window.innerWidth < 1024) return;
        const img = document.getElementById('main-product-img');
        const moveX = e.offsetX / container.offsetWidth * 100;
        const moveY = e.offsetY / container.offsetHeight * 100;
        img.style.transformOrigin = `${moveX}% ${moveY}%`;
        img.style.transform = 'scale(2)';
    }

    function resetZoom() {
        const img = document.getElementById('main-product-img');
        img.style.transform = 'scale(1)';
        img.style.transformOrigin = 'center center';
    }

    function updateQty(val) {
        const input = document.getElementById('buy-qty');
        const max = parseInt(input.getAttribute('max') || 999);
        let newQty = parseInt(input.value) + val;
        if (newQty < 1) newQty = 1;
        if (newQty > max) newQty = max;
        input.value = newQty;
    }

    function switchTab(tabId, el) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        el.classList.add('active');
    }

    function addToCart(productId) {
        const qty = parseInt(document.getElementById('buy-qty').value);
        fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId, quantity: qty })
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Thành công', text: 'Đã thêm sản phẩm vào giỏ hàng', showConfirmButton: false, timer: 1500 });
                window.location.reload();
            } else {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: data.message });
            }
        });
    }

    function openFancybox() {
        const images = allImages.map(img => ({ src: img, type: "image", }));
        Fancybox.show(images, { startIndex: currentImgIdx });
    }

    // Auto switch to reviews tab if order_id is present
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('order_id')) {
            const reviewTabBtn = document.querySelector('button[onclick*="tab-reviews"]');
            if (reviewTabBtn) {
                switchTab('tab-reviews', reviewTabBtn);
                setTimeout(() => {
                    document.getElementById('tab-reviews').scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 500);
            }
        }
    });
</script>
@endsection

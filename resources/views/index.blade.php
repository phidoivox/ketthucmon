@extends('layouts.app')

@section('content')
    <!-- Hero Multi-Style Carousel Section -->
    <section class="relative bg-premium-red overflow-hidden min-h-[800px] lg:min-h-[750px] flex items-center">
        <!-- Slides Container -->
        <div id="hero-carousel" class="relative w-full h-full min-h-[800px] lg:min-h-[750px]">
            @php
                $slides = [
                    [
                        'type' => 'classic',
                        'sub' => 'Trao gửi tâm giao ngày Tết',
                        'title' => 'Premium <br/> <span class="italic text-white">Tết Gift Sets</span>',
                        'desc' => 'Bộ sưu tập quà Tết sơn mài cao cấp, kết hợp tinh hoa ẩm thực truyền thống và rượu vang thượng hạng.',
                        'img' => 'https://gifgo.vn/uploads/media/830744/gio-qua-tet-dep(1)_1701427897.jpg?q=80&w=800&auto=format&fit=crop',
                        'bg' => 'bg-velvet',
                        'accent' => 'text-premium-gold'
                    ],
                    [
                        'type' => 'modern-split',
                        'sub' => 'Luxury Collection 2026',
                        'title' => 'Sắc Xuân <br/> <span class="text-premium-red">Tinh Hoa</span>',
                        'desc' => 'Những chai vang danh tiếng tuyển chọn từ các vùng nho lâu đời nhất nước Ý và Pháp.',
                        'img' => 'https://winecellar.vn/wp-content/uploads/2025/07/hop-qua-tang-tet-thuan-buom-xuoi-gio-f-gold-24-karat-4-mon-do-600x600.jpg',
                        'bg' => 'bg-premium-cream',
                        'accent' => 'text-premium-redLight'
                    ],
                    [
                        'type' => 'minimalist',
                        'sub' => 'Dịch vụ Doanh Nghiệp',
                        'title' => 'Gói Quà <br/> <span class="text-white">Đẳng Cấp</span>',
                        'desc' => 'Giải pháp quà tặng chuyên nghiệp, khắc logo tinh xảo, thể hiện tầm vóc của thương hiệu.',
                        'img' => 'https://cdn-media.sforum.vn/storage/app/media/wp-content/uploads/2024/01/qua-tet-cao-cap-Thumbnail.jpg',
                        'bg' => 'bg-black',
                        'accent' => 'text-premium-gold'
                    ]
                ];
            @endphp

            @foreach ($slides as $idx => $slide)
                <div class="hero-slide absolute inset-0 transition-all duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100 z-20 scale-100' : 'opacity-0 z-10 scale-110' }}"
                    data-index="{{ $idx }}">

                    @if ($slide['type'] === 'classic')
                        <div class="absolute inset-0 {{ $slide['bg'] }}">
                            <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png')"></div>
                        </div>
                        <div class="container mx-auto px-6 h-full flex items-center relative z-10 pt-20 lg:pt-0">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center w-full">
                                <div class="space-y-4 lg:space-y-8 slide-content-left opacity-0 translate-y-[30px] transition-all duration-1000 delay-300 text-center lg:text-left pb-24 lg:pb-0">
                                    <span class="inline-block px-4 py-1 border border-premium-gold text-premium-gold text-[10px] lg:text-xs tracking-widest uppercase rounded-full">{{ $slide['sub'] }}</span>
                                    <h2 class="text-4xl lg:text-8xl font-serif {{ $slide['accent'] }} font-bold leading-tight lg:leading-none px-2 lg:px-0">
                                        {!! $slide['title'] !!}
                                    </h2>
                                    <p class="text-premium-cream/70 text-sm lg:text-lg max-w-md mx-auto lg:mx-0 font-light px-4 lg:px-0">
                                        {{ $slide['desc'] }}
                                    </p>
                                    <div class="pt-4 lg:pt-6">
                                        <a href="{{ route('category', $categories->first()->slug ?? 'all') }}" class="inline-block px-8 lg:px-10 py-3 lg:py-4 bg-premium-gold text-premium-red font-bold uppercase tracking-widest hover:bg-white transition-colors duration-300 rounded-sm shadow-2xl text-[10px] lg:text-base">Khám Phá Ngay</a>
                                    </div>
                                </div>
                                <div class="relative slide-content-right opacity-0 translate-y-[30px] transition-all duration-1000 delay-500 order-first lg:order-last">
                                    <div class="relative z-10 overflow-hidden rounded-tr-[50px] lg:rounded-tr-[100px] rounded-bl-[50px] lg:rounded-bl-[100px] border-4 lg:border-8 border-premium-gold/20 mx-auto max-w-[260px] lg:max-w-none">
                                        <img src="{{ $slide['img'] }}" class="w-full h-[240px] lg:h-[550px] object-cover hover:scale-110 transition-transform duration-1000">
                                    </div>
                                    <div class="absolute -top-4 -right-4 lg:-top-10 lg:-right-10 w-20 h-20 lg:w-40 lg:h-40 border-t-2 border-r-2 border-premium-gold/40"></div>
                                    <div class="absolute -bottom-4 -left-4 lg:-bottom-10 lg:-left-10 w-20 h-20 lg:w-40 lg:h-40 border-b-2 border-l-2 border-premium-gold/40"></div>
                                </div>
                            </div>
                        </div>

                    @elseif ($slide['type'] === 'modern-split')
                        <div class="absolute inset-0 flex flex-col lg:flex-row">
                            <div class="w-full lg:w-1/2 h-[40%] lg:h-full overflow-hidden">
                                <img src="{{ $slide['img'] }}" class="w-full h-full object-cover slide-img-zoom opacity-0 transition-all duration-[2000ms]">
                            </div>
                            <div class="w-full lg:w-1/2 h-[60%] lg:h-full {{ $slide['bg'] }} flex items-center px-6 lg:px-24">
                                <div class="space-y-4 lg:space-y-8 slide-content-up opacity-0 translate-y-[50px] transition-all duration-1000 delay-500 text-center lg:text-left w-full">
                                    <p class="text-gray-400 font-sans tracking-[0.2em] uppercase text-[10px] lg:text-sm">{{ $slide['sub'] }}</p>
                                    <h2 class="text-4xl lg:text-7xl font-serif {{ $slide['accent'] }} font-bold leading-tight">{!! $slide['title'] !!}</h2>
                                    <div class="w-20 h-1 bg-premium-red mx-auto lg:mx-0"></div>
                                    <p class="text-gray-600 text-sm lg:text-lg max-w-sm mx-auto lg:mx-0">{{ $slide['desc'] }}</p>
                                    <div class="pt-2">
                                        <a href="{{ route('category', $categories->skip(1)->first()->slug ?? ($categories->first()->slug ?? 'all')) }}" class="inline-flex items-center gap-4 text-premium-red font-bold uppercase tracking-widest border-b-2 border-premium-red pb-1 hover:gap-6 transition-all text-xs lg:text-base">
                                            Xem Bộ Sưu Tập <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif ($slide['type'] === 'minimalist')
                        <div class="absolute inset-0">
                            <img src="{{ $slide['img'] }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/40 to-black/80"></div>
                        </div>
                        <div class="container mx-auto px-6 h-full flex items-center justify-center relative z-10">
                            <div class="text-center space-y-6 lg:space-y-8 max-w-3xl slide-content-fade opacity-0 scale-95 transition-all duration-1000 delay-300">
                                <div class="flex items-center justify-center gap-4">
                                    <div class="h-[1px] w-8 lg:w-12 bg-premium-gold"></div>
                                    <span class="text-premium-gold tracking-[0.3em] lg:tracking-[0.5em] uppercase text-[10px] lg:text-sm">{{ $slide['sub'] }}</span>
                                    <div class="h-[1px] w-8 lg:w-12 bg-premium-gold"></div>
                                </div>
                                <h2 class="text-5xl lg:text-9xl font-serif text-white font-bold tracking-tighter">{!! $slide['title'] !!}</h2>
                                <p class="text-white/60 text-sm lg:text-xl font-light mx-auto max-w-xl">{{ $slide['desc'] }}</p>
                                <div class="pt-6 lg:pt-10 flex flex-col sm:flex-row justify-center gap-4 lg:gap-6 px-4">
                                    <a href="{{ route('business') }}" class="px-8 lg:px-12 py-3 lg:py-4 bg-white text-black font-bold uppercase tracking-widest hover:bg-premium-gold hover:text-white transition-all rounded-full text-xs lg:text-base">Dành Cho Doanh Nghiệp</a>
                                    <a href="{{ route('contact.index') }}" class="px-8 lg:px-12 py-3 lg:py-4 border border-white text-white font-bold uppercase tracking-widest hover:bg-white hover:text-black transition-all rounded-full text-xs lg:text-base">Liên Hệ Tư Vấn</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Carousel Indicators -->
        <div class="absolute bottom-6 lg:bottom-10 left-6 lg:left-12 z-40 flex lg:flex-col gap-3 lg:space-y-4">
            @foreach ($slides as $idx => $slide)
                <button class="hero-dot group flex items-center gap-2 lg:gap-4 text-white/50 hover:text-white transition-all" data-index="{{ $idx }}">
                    <span class="text-[10px] lg:text-xs font-bold font-sans">0{{ $idx + 1 }}</span>
                    <div class="w-8 lg:w-12 h-[2px] bg-white/20 relative overflow-hidden">
                        <div class="dot-progress absolute inset-0 bg-premium-gold translate-x-[-100%] transition-transform duration-[6000ms] ease-linear"></div>
                    </div>
                </button>
            @endforeach
        </div>

        <!-- Navigation Buttons -->
        <div class="absolute bottom-6 lg:bottom-10 right-6 lg:right-12 z-40 flex gap-2 lg:gap-4">
            <button id="hero-prev" class="w-10 h-10 lg:w-14 lg:h-14 border border-white/20 flex items-center justify-center text-white hover:bg-premium-gold hover:border-premium-gold transition-all rounded-full lg:rounded-none">
                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button id="hero-next" class="w-10 h-10 lg:w-14 lg:h-14 border border-white/20 flex items-center justify-center text-white hover:bg-premium-gold hover:border-premium-gold transition-all rounded-full lg:rounded-none">
                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="bg-premium-cream pt-16 lg:pt-24 pb-8 relative overflow-hidden">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex flex-row items-start justify-between mb-10 gap-6">
                <div class="space-y-3">
                    <span class="text-premium-red font-sans uppercase tracking-[0.2em] text-xs lg:text-sm">Phân Loại</span>
                    <h2 class="text-3xl lg:text-5xl font-serif text-premium-text font-bold">Danh Mục Tuyển Chọn</h2>
                    <div class="w-20 h-1 bg-premium-gold rounded-full"></div>
                </div>
                <a href="{{ route('category', $categories->first()->slug ?? 'all') }}" class="text-premium-red font-bold uppercase tracking-widest text-[10px] md:text-xs border-b-2 border-premium-gold pb-1 hover:text-black transition-colors flex-shrink-0 mt-1">Xem tất cả</a>
            </div>

            <div class="flex gap-4 lg:gap-8 overflow-x-auto pb-8 snap-x no-scrollbar">
                @forelse ($categories as $cat)
                    <a href="{{ route('category', $cat->slug) }}" class="flex-shrink-0 w-40 lg:w-64 snap-start group cursor-pointer">
                        <div class="relative aspect-[4/5] rounded-2xl overflow-hidden mb-4 border border-premium-gold/10 group-hover:border-premium-gold/40 transition-all duration-500">
                            <img src="{{ \Illuminate\Support\Str::startsWith($cat->image, ['http://', 'https://']) ? $cat->image : asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-premium-red/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                            <div class="absolute inset-0 flex items-center justify-center translate-y-4 group-hover:translate-y-0 transition-transform">
                                <span class="px-4 py-2 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-full text-xs font-bold uppercase tracking-tighter opacity-0 group-hover:opacity-100 transition-opacity">Khám phá</span>
                            </div>
                        </div>
                        <h3 class="text-center font-serif font-bold text-premium-text text-sm lg:text-lg group-hover:text-premium-red transition-colors">{{ $cat->name }}</h3>
                    </a>
                @empty
                    <div class="text-gray-500 text-center col-span-full py-8">Đang cập nhật danh mục...</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 1. Sản phẩm mới -->
    @if($new_products->count() > 0)
    <section class="bg-premium-cream pb-12 lg:pb-20 relative">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 lg:mb-12 gap-4">
                <div class="space-y-2 lg:space-y-4">
                    <span class="text-premium-red font-sans uppercase tracking-[0.2em] text-[10px] lg:text-xs font-bold">New Arrivals</span>
                    <h2 class="text-3xl lg:text-5xl font-serif text-premium-text font-bold uppercase">Sản Phẩm Mới</h2>
                    <div class="w-16 lg:w-20 h-1 bg-premium-gold rounded-full"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-8">
                @foreach ($new_products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 2. Sản phẩm khuyến mãi -->
    @if($sale_products->count() > 0)
    <section class="bg-[#FDFBF7] py-16 lg:py-24 relative overflow-hidden border-y border-premium-gold/10">
        <div class="absolute right-0 top-0 w-1/3 h-full bg-premium-red/5 -skew-x-12 transform translate-x-1/2"></div>
        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 lg:mb-12 gap-4">
                <div class="space-y-2 lg:space-y-4">
                    <span class="text-premium-red font-sans uppercase tracking-[0.2em] text-[10px] lg:text-xs font-bold">Special Offers</span>
                    <h2 class="text-3xl lg:text-5xl font-serif text-premium-text font-bold uppercase">Ưu Đãi Đặc Biệt</h2>
                    <div class="w-16 lg:w-20 h-1 bg-premium-gold rounded-full"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-8">
                @foreach ($sale_products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 4. Tất cả sản phẩm -->
    <section id="all-products" class="bg-white py-16 lg:py-24 border-t border-gray-100">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-12 lg:mb-16 space-y-3 lg:space-y-4">
                <span class="text-premium-red font-sans uppercase tracking-[0.2em] text-[10px] lg:text-xs font-bold">Full Collection</span>
                <h2 class="text-3xl lg:text-5xl font-serif text-premium-text font-bold uppercase">Tất Cả Sản Phẩm</h2>
                <div class="w-20 lg:w-24 h-1 bg-premium-gold mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-8">
                @forelse ($all_products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-full text-center text-gray-500 py-10 font-serif italic">Sản phẩm đang được cập nhật...</div>
                @endforelse
            </div>

            <div class="mt-12 lg:mt-16 flex justify-center">
                {{ $all_products->fragment('all-products')->links() }}
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        const prevBtn = document.getElementById('hero-prev');
        const nextBtn = document.getElementById('hero-next');
        let currentIdx = 0;
        let slideInterval;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('opacity-100', 'z-20', 'scale-100');
                slide.classList.add('opacity-0', 'z-10', 'scale-110');
                const contents = slide.querySelectorAll('.slide-content-left, .slide-content-right, .slide-content-up, .slide-content-fade, .slide-img-zoom');
                contents.forEach(c => {
                    c.classList.add('opacity-0');
                    if(!c.classList.contains('slide-content-fade') && !c.classList.contains('slide-img-zoom')) c.classList.add('translate-y-[30px]');
                    if(c.classList.contains('slide-content-fade')) c.classList.add('scale-95');
                    if(c.classList.contains('slide-img-zoom')) c.classList.add('scale-125');
                });
            });

            slides[index].classList.remove('opacity-0', 'z-10', 'scale-110');
            slides[index].classList.add('opacity-100', 'z-20', 'scale-100');

            setTimeout(() => {
                const slide = slides[index];
                const contents = slide.querySelectorAll('.slide-content-left, .slide-content-right, .slide-content-up, .slide-content-fade, .slide-img-zoom');
                contents.forEach(c => {
                    c.classList.remove('opacity-0');
                    if(!c.classList.contains('slide-content-fade') && !c.classList.contains('slide-img-zoom')) c.classList.remove('translate-y-[30px]');
                    if(c.classList.contains('slide-content-fade')) c.classList.remove('scale-95');
                    if(c.classList.contains('slide-img-zoom')) {
                        c.classList.remove('scale-125');
                        c.classList.add('opacity-100', 'scale-100');
                    }
                });
            }, 100);

            dots.forEach((dot, i) => {
                const progress = dot.querySelector('.dot-progress');
                if (i === index) {
                    dot.classList.add('text-white');
                    dot.classList.remove('text-white/50');
                    progress.style.transition = 'none';
                    progress.style.transform = 'translateX(-100%)';
                    setTimeout(() => {
                        progress.style.transition = 'transform 6000ms linear';
                        progress.style.transform = 'translateX(0)';
                    }, 50);
                } else {
                    dot.classList.remove('text-white');
                    dot.classList.add('text-white/50');
                    progress.style.transition = 'none';
                    progress.style.transform = 'translateX(-100%)';
                }
            });
            currentIdx = index;
        }

        function nextSlide() { showSlide((currentIdx + 1) % slides.length); }
        function prevSlide() { showSlide((currentIdx - 1 + slides.length) % slides.length); }
        function startInterval() { clearInterval(slideInterval); slideInterval = setInterval(nextSlide, 6000); }

        if(nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); startInterval(); });
        if(prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); startInterval(); });
        dots.forEach((dot, i) => { dot.addEventListener('click', () => { showSlide(i); startInterval(); }); });

        showSlide(0);
        startInterval();
    });
</script>
@endsection

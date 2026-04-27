<div class="group bg-white rounded-xl border border-premium-border/50 hover:border-premium-gold/50 transition-all duration-300 hover:shadow-2xl overflow-hidden flex flex-col items-center p-3 lg:p-4">
    <div class="relative w-full aspect-square overflow-hidden rounded-lg mb-3 lg:mb-4 bg-gray-100">
        @if ($product->first_image)
            <img src="{{ $product->first_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 {{ $product->quantity <= 0 ? 'grayscale opacity-75' : '' }}">
        @else
            <div class="w-full h-full flex items-center justify-center bg-premium-red/5">
                <i class="fas fa-box-open text-premium-gold/30 text-4xl"></i>
            </div>
        @endif
 
        @if ($product->quantity <= 0)
            <div class="absolute inset-0 bg-black/40 z-20 flex items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-black/70 flex items-center justify-center border border-white/20 backdrop-blur-sm">
                    <div class="text-center">
                        <span class="block text-white text-[10px] font-bold uppercase leading-tight">Hết</span>
                        <span class="block text-white text-[10px] font-bold uppercase leading-tight">hàng</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Badges (Top Left) -->
        <div class="absolute top-2 left-2 flex flex-col items-start gap-1.5 z-30">
            @if ($product->discount_percentage > 0)
                <div class="bg-yellow-400 text-premium-red text-[8px] lg:text-[10px] font-bold px-2 py-1 rounded shadow-sm border border-yellow-500/20 whitespace-nowrap">
                    -{{ $product->discount_percentage }}%
                </div>
            @endif
            <div class="bg-premium-red/90 text-white text-[8px] lg:text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider backdrop-blur-md shadow-sm border border-white/10 whitespace-nowrap">
                {{ $product->category->name ?? 'Premium' }}
            </div>
        </div>

        <!-- Utility Buttons (Top Right) -->
        <div class="absolute top-2 right-2 flex flex-col gap-2 z-30 lg:opacity-0 lg:group-hover:opacity-100 transition-all duration-300 lg:translate-x-2 lg:group-hover:translate-x-0">
            <button onclick="toggleWishlist(event, {{ $product->id }})" 
                    class="wishlist-btn-{{ $product->id }} w-8 h-8 lg:w-9 lg:h-9 rounded-full bg-white/95 backdrop-blur-sm shadow-xl flex items-center justify-center text-gray-400 hover:text-red-500 hover:scale-110 transition-all duration-300 group/wishlist {{ Auth::check() && Auth::user()->wishlists()->where('product_id', $product->id)->exists() ? 'text-red-500' : '' }}"
                    title="Thêm vào yêu thích">
                <i class="fas fa-heart text-xs lg:text-sm transition-transform duration-300 group-hover/wishlist:scale-125"></i>
            </button>
        </div>

        <div class="hidden lg:flex absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 justify-center bg-gradient-to-t from-black/50 to-transparent">
            <a href="{{ route('product.detail', $product->slug) }}" class="bg-premium-gold text-premium-red text-sm font-bold px-4 py-2 rounded-full shadow-lg hover:bg-white transition-colors">Xem Chi Tiết</a>
        </div>

        <a href="{{ route('product.detail', $product->slug) }}" class="lg:hidden absolute inset-0 z-10"></a>
    </div>

    <div class="text-center space-y-1 lg:space-y-2 w-full">
        <h3 class="font-serif font-bold text-base lg:text-xl text-premium-text truncate px-1">
            <a href="{{ route('product.detail', $product->slug) }}" class="hover:text-premium-red transition-colors">{{ $product->name }}</a>
        </h3>

        <div class="flex items-center justify-center gap-2 text-xs text-gray-500">
            <div class="flex items-center text-premium-gold gap-0.5">
                <span class="font-bold text-premium-red">{{ number_format($product->reviews_avg_rating ?? 0, 1) }}</span>
                <i class="fas fa-star text-[10px]"></i>
            </div>
            <span class="text-gray-300">|</span>
            <span>{{ $product->reviews_count ?? 0 }} đánh giá</span>
        </div>

        <p class="hidden lg:block text-xs text-gray-500 line-clamp-2 h-8 px-2">{{ $product->description }}</p>
        <div class="pt-1 lg:pt-2 border-t border-premium-border/30 w-full mt-1 lg:mt-2 flex items-center justify-center gap-2">
            <span class="text-premium-red font-bold text-base lg:text-lg font-sans">@money($product->price)</span>
            @if ($product->old_price > $product->price)
                <span class="text-xs text-gray-400 line-through decoration-premium-gold/40 decoration-1">@money($product->old_price)</span>
            @endif
        </div>
    </div>
</div>

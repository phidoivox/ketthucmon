@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích - ' . ($settings->site_name ?? 'TOTA'))

@section('content')
<main class="bg-premium-cream min-h-screen py-10 lg:py-16">
    <div class="container mx-auto px-4 md:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                @include('pages.user.sidebar', ['active_sidebar' => 'wishlist'])
            </div>

            <!-- Main Content Area -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-3xl shadow-sm border border-premium-gold/10 overflow-hidden">
                    <!-- Header -->
                    <div class="p-6 md:p-8 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-white to-premium-cream/30">
                        <div>
                            <h1 class="text-xl md:text-2xl font-serif font-bold text-premium-text uppercase tracking-tight">Danh sách yêu thích</h1>
                            <p class="text-xs md:text-sm text-gray-500 mt-1 italic">Lưu giữ những món quà tinh hoa bạn đã chọn</p>
                        </div>
                        <div class="flex items-center gap-2 px-4 py-2 bg-premium-red/5 rounded-full border border-premium-red/10">
                            <i class="fas fa-heart text-premium-red text-xs md:text-sm animate-pulse"></i>
                            <span class="text-premium-red font-bold text-xs md:text-sm">{{ $products->total() }}</span>
                        </div>
                    </div>

                    <div class="p-6 md:p-8">
                        @if($products->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8">
                                @foreach($products as $product)
                                    <div class="group relative bg-white rounded-2xl border border-gray-100 hover:border-premium-gold/30 transition-all duration-500 hover:shadow-xl hover:shadow-premium-red/5 overflow-hidden flex flex-col h-full">
                                        <!-- Image Section -->
                                        <div class="relative aspect-square overflow-hidden bg-gray-50">
                                            <img src="{{ $product->first_image }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $product->name }}">
                                            
                                            <!-- Remove Action -->
                                            <button onclick="toggleWishlist(event, {{ $product->id }})" 
                                                    class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm shadow-md flex items-center justify-center text-premium-red hover:bg-premium-red hover:text-white transition-all z-20 group/btn"
                                                    title="Xóa khỏi yêu thích">
                                                <i class="fas fa-times text-xs"></i>
                                            </button>

                                            <!-- Category Badge -->
                                            <div class="absolute bottom-3 left-3 bg-premium-red/80 backdrop-blur-sm text-white text-[8px] font-bold px-2 py-0.5 rounded uppercase tracking-widest z-10">
                                                {{ $product->category->name ?? 'Premium' }}
                                            </div>
                                        </div>

                                        <!-- Content Section -->
                                        <div class="p-4 flex flex-col flex-1">
                                            <h3 class="font-serif font-bold text-premium-text text-sm md:text-base line-clamp-1 mb-2 group-hover:text-premium-red transition-colors">
                                                <a href="{{ route('product.detail', $product->slug) }}">{{ $product->name }}</a>
                                            </h3>
                                            
                                            <div class="flex items-baseline gap-2 mb-4">
                                                <span class="text-premium-red font-bold text-base">@money($product->price)</span>
                                                @if($product->old_price > $product->price)
                                                    <span class="text-[10px] text-gray-400 line-through">@money($product->old_price)</span>
                                                @endif
                                            </div>

                                            <div class="mt-auto">
                                                <button onclick="addToCart(this, {{ $product->id }})" 
                                                        class="w-full py-2.5 bg-premium-red text-premium-gold text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-premium-redLight transition-all shadow-md shadow-premium-red/10 flex items-center justify-center gap-2">
                                                    <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-10 pt-6 border-t border-gray-50">
                                {{ $products->links() }}
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-20 text-center">
                                <div class="w-24 h-24 bg-premium-cream rounded-full flex items-center justify-center mb-6 border border-premium-gold/10">
                                    <i class="fas fa-heart-broken text-4xl text-premium-gold/30"></i>
                                </div>
                                <h3 class="text-xl font-serif font-bold text-premium-text mb-2">Chưa có sản phẩm yêu thích</h3>
                                <p class="text-gray-400 text-sm max-w-xs mx-auto mb-8">Hãy dạo quanh cửa hàng và chọn cho mình những món quà ưng ý nhất nhé!</p>
                                <a href="{{ route('home') }}" class="px-8 py-3 bg-premium-red text-premium-gold rounded-full font-bold uppercase tracking-widest text-xs hover:shadow-lg transition-all">Khám phá ngay</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection

@section('scripts')
<script>
function addToCart(btn, productId) {
    const oldContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Đang thêm...';

    fetch("{{ route('cart.add') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: 'Đã thêm vào giỏ hàng!'
            }).then(() => window.location.reload());
        } else {
            Swal.fire('Lỗi', data.message || 'Không thể thêm vào giỏ hàng', 'error');
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire('Lỗi', 'Đã có lỗi xảy ra!', 'error');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = oldContent;
    });
}
</script>
@endsection

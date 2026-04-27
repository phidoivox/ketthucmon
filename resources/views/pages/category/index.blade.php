@extends('layouts.app')

@section('content')
<main class="bg-premium-cream min-h-screen pb-20 pt-6 lg:pt-10">
    <div class="container mx-auto px-4 md:px-6">
        <nav class="text-[10px] md:text-sm text-gray-500 mb-6 lg:mb-8 font-sans overflow-x-auto whitespace-nowrap pb-2">
            <a href="{{ url('/') }}" class="hover:text-premium-red transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <span class="text-premium-red font-bold">{{ $category->name }}</span>
        </nav>

        <div class="relative rounded-3xl overflow-hidden mb-12 lg:mb-16 aspect-[21/9] lg:aspect-[4/1] flex items-center shadow-2xl">
            <img src="{{ \Illuminate\Support\Str::startsWith($category->image, ['http://', 'https://']) ? $category->image : asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
            <div class="relative z-10 px-8 lg:px-16 max-w-2xl">
                <span class="text-premium-gold tracking-[0.3em] uppercase text-xs lg:text-sm mb-4 block">Danh Mục Tuyển Chọn</span>
                <h1 class="text-4xl lg:text-6xl font-serif font-bold text-white mb-4">{{ $category->name }}</h1>
                @if(!empty($category->description))
                    <p class="text-white/80 text-sm lg:text-lg font-light line-clamp-2">{{ $category->description }}</p>
                @endif
            </div>
        </div>

        <div class="text-center mb-10 space-y-2">
            <h2 class="text-2xl lg:text-3xl font-serif text-premium-text font-bold">Sản phẩm nổi bật</h2>
            <div class="w-16 h-1 bg-premium-gold mx-auto rounded-full"></div>
        </div>

        @if($products->isEmpty())
            <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-premium-gold/30">
                <div class="text-gray-400 mb-4"><i class="fas fa-box-open text-6xl"></i></div>
                <h3 class="text-xl font-serif text-premium-text">Chưa có sản phẩm nào trong danh mục này</h3>
                <p class="text-gray-500 mt-2">Vui lòng quay lại sau hoặc tham khảo các danh mục khác.</p>
                <a href="{{ url('/') }}" class="mt-8 inline-block px-8 py-3 bg-premium-red text-premium-gold rounded-full font-bold uppercase tracking-widest text-sm hover:bg-premium-redLight transition-all">Quay lại trang chủ</a>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-8">
                @foreach($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-16 flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</main>
@endsection

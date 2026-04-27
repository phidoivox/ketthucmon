@extends('layouts.app')

@section('title', 'Blog & Tin tức - ' . ($settings->site_name ?? 'TOTA'))

@section('content')
<main class="bg-gray-50 min-h-screen font-sans">
    <!-- Page Header -->
    <section class="bg-white border-b border-gray-200 py-16">
        <div class="container mx-auto px-4 md:px-6 text-center">
            <span class="text-premium-red font-bold tracking-widest uppercase text-xs mb-2 block">Our Journal</span>
            <h1 class="text-3xl md:text-5xl font-serif font-bold text-gray-900 mb-4">Blog & Tin Tức</h1>
            <p class="text-gray-500 max-w-2xl mx-auto font-light leading-relaxed">
                Chia sẻ kiến thức về quà tặng, văn hóa doanh nghiệp và những câu chuyện đầy cảm hứng.
            </p>
        </div>
    </section>

    <div class="container mx-auto px-4 md:px-6 py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Left Column -->
            <div class="lg:w-2/3">
                @if(request('search'))
                    <div class="mb-8 p-4 bg-blue-50 text-blue-800 rounded-lg flex items-center justify-between">
                        <span>Kết quả tìm kiếm cho: <strong>"{{ request('search') }}"</strong></span>
                        <a href="{{ route('blog.index') }}" class="text-sm underline hover:text-blue-600">Xóa bộ lọc</a>
                    </div>
                @endif

                @if($blogs->isEmpty())
                    <div class="text-center py-20 bg-white rounded-lg border border-gray-100 shadow-sm">
                        <i class="fa-solid fa-magnifying-glass text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Không tìm thấy bài viết nào.</p>
                    </div>
                @else
                    <div class="space-y-12">
                        @foreach ($blogs as $blog)
                            <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col md:flex-row group border border-gray-100">
                                <a href="{{ route('blog.detail', $blog->slug) }}" class="md:w-2/5 relative overflow-hidden aspect-[4/3] md:aspect-auto">
                                    @if ($blog->image_url)
                                        <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-premium-red/5 flex items-center justify-center">
                                            <i class="fas fa-newspaper text-premium-gold/30 text-5xl"></i>
                                        </div>
                                    @endif
                                </a>
                                <div class="p-6 md:p-8 md:w-3/5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-3 text-xs text-gray-500 uppercase tracking-wider mb-3">
                                            <span class="text-premium-red font-bold">Tin tức</span>
                                            <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                            <span>{{ $blog->created_at->format('d/m/Y') }}</span>
                                        </div>
                                        <h2 class="text-xl md:text-2xl font-serif font-bold text-gray-900 mb-3 group-hover:text-premium-red transition-colors leading-tight">
                                            <a href="{{ route('blog.detail', $blog->slug) }}">{{ $blog->title }}</a>
                                        </h2>
                                        <p class="text-gray-600 font-light text-sm md:text-base leading-relaxed line-clamp-3 mb-4">
                                            {{ $blog->summary }}
                                        </p>
                                    </div>
                                    <div class="flex items-center justify-between pt-4 border-t border-gray-50 mt-auto">
                                        <a href="{{ route('blog.detail', $blog->slug) }}" class="text-sm font-bold text-gray-900 hover:text-premium-red transition-colors flex items-center gap-2 group/link">
                                            Đọc tiếp <i class="fa-solid fa-arrow-right transform group-hover/link:translate-x-1 transition-transform text-xs"></i>
                                        </a>
                                        <div class="flex items-center gap-2 text-gray-400 text-xs">
                                            <i class="fa-regular fa-eye"></i> {{ number_format($blog->views) }}
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-16">
                        {{ $blogs->links() }}
                    </div>
                @endif
            </div>

            <!-- Right Column: Sidebar -->
            <div class="lg:w-1/3 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-serif font-bold text-lg mb-4 text-gray-900">Tìm kiếm</h3>
                    <form action="{{ route('blog.index') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm bài viết..." class="w-full h-12 border border-gray-200 rounded-lg pl-4 pr-12 focus:outline-none focus:border-premium-red transition-all text-sm">
                        <button type="submit" class="absolute right-0 top-0 h-12 w-12 text-gray-400 hover:text-premium-red transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </form>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-serif font-bold text-lg text-gray-900">Bài viết nổi bật</h3>
                        <span class="w-12 h-0.5 bg-premium-red"></span>
                    </div>
                    <div class="space-y-5">
                        @foreach (\App\Models\Blog::orderBy('views', 'desc')->take(5)->get() as $pBlog)
                            <a href="{{ route('blog.detail', $pBlog->slug) }}" class="flex gap-4 group">
                                <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                                    @if ($pBlog->image_url)
                                        <img src="{{ $pBlog->image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $pBlog->title }}">
                                    @else
                                        <div class="w-full h-full bg-premium-red/5 flex items-center justify-center">
                                            <i class="fas fa-newspaper text-premium-gold/30 text-2xl"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-bold text-gray-900 group-hover:text-premium-red transition-colors line-clamp-2 leading-snug mb-1">
                                        {{ $pBlog->title }}
                                    </h4>
                                    <div class="text-xs text-gray-400 flex items-center gap-2">
                                        <span>{{ $pBlog->created_at->format('d/m/Y') }}</span>
                                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                        <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($pBlog->views) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="bg-gradient-to-br from-[#2C2C2C] to-[#1a1a1a] p-8 rounded-2xl shadow-lg text-center text-white relative overflow-hidden">
                    <i class="fa-regular fa-envelope text-3xl text-premium-gold mb-4 relative z-10"></i>
                    <h3 class="font-serif font-bold text-xl mb-2 relative z-10">Đăng ký nhận tin</h3>
                    <p class="text-gray-400 text-sm mb-6 relative z-10 font-light">Nhận những ưu đãi độc quyền và bài viết mới nhất từ chúng tôi.</p>
                    <form class="relative z-10 space-y-3">
                        <input type="email" placeholder="Email của bạn" class="w-full h-10 px-4 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/40 focus:outline-none focus:border-premium-gold text-sm backdrop-blur-sm">
                        <button type="button" class="w-full h-10 bg-premium-red text-white font-bold uppercase text-xs tracking-wider rounded-lg hover:opacity-90 transition-colors">Đăng ký ngay</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

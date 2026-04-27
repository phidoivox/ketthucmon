@extends('layouts.app')

@section('title', $blog->title . ' - ' . ($settings->site_name ?? 'TOTA'))

@section('styles')
<style>
    .animate-fade-in-up { animation: fadeInUp 1s ease-out forwards; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection

@section('content')
<main class="bg-[#FCFAF8] min-h-screen font-sans selection:bg-premium-red selection:text-premium-cream">
    <!-- Hero Image -->
    <div class="relative h-[50vh] min-h-[400px] w-full overflow-hidden">
        <img src="{{ $blog->image ?: 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&q=80' }}" alt="{{ $blog->title }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]"></div>

        <div class="absolute inset-0 flex items-center justify-center text-center px-6">
            <div class="max-w-4xl animate-fade-in-up">
                <div class="flex items-center justify-center gap-2 text-premium-gold font-bold text-xs uppercase tracking-[0.2em] mb-4">
                    <span>Journal</span>
                    <span class="w-1 h-1 rounded-full bg-premium-gold"></span>
                    <span>{{ $blog->created_at->format('d/m/Y') }}</span>
                </div>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-serif text-white font-bold leading-tight mb-6 drop-shadow-xl">
                    {{ $blog->title }}
                </h1>
                <div class="flex items-center justify-center gap-2 text-white/80 text-sm font-light">
                    <span>Đăng bởi <strong>Admin</strong></span>
                    <span class="border-l border-white/30 h-3 mx-2"></span>
                    <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($blog->views) }} lượt xem</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 md:px-6 py-16 -mt-20 relative z-10">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Article Body -->
            <article class="lg:w-2/3">
                <div class="bg-white p-6 md:p-12 rounded-2xl shadow-lg border border-gray-100">
                    <p class="text-xl md:text-2xl font-serif font-medium text-gray-700 leading-relaxed mb-10 border-l-4 border-premium-red pl-6 italic">
                        {{ $blog->summary }}
                    </p>

                    <div class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:font-bold prose-headings:text-premium-text prose-p:text-gray-600 prose-p:font-light prose-p:leading-8 prose-a:text-premium-red prose-img:rounded-xl">
                        {!! $blog->content !!}
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex flex-wrap gap-2 text-sm">
                            <span class="font-bold text-gray-900 mr-2">Tags:</span>
                            <a href="#" class="px-3 py-1 bg-gray-50 text-gray-600 rounded hover:bg-premium-red hover:text-white transition-colors">#Quà Tết</a>
                            <a href="#" class="px-3 py-1 bg-gray-50 text-gray-600 rounded hover:bg-premium-red hover:text-white transition-colors">#Văn Hóa</a>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-gray-900">Chia sẻ:</span>
                            <a href="#" class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center hover:-translate-y-1 transition-transform shadow-md"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-sky-500 text-white flex items-center justify-center hover:-translate-y-1 transition-transform shadow-md"><i class="fa-brands fa-twitter text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
                    <a href="{{ route('blog.index') }}" class="group p-6 bg-white border border-gray-100 rounded-xl hover:border-premium-red/30 hover:shadow-md transition-all">
                        <span class="text-xs text-gray-400 uppercase tracking-wider block mb-1 font-bold group-hover:text-premium-red transition-colors"><i class="fa-solid fa-arrow-left mr-1"></i> Quay lại</span>
                        <span class="font-serif font-bold text-gray-800 group-hover:underline">Danh sách bài viết</span>
                    </a>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="lg:w-1/3 space-y-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full overflow-hidden border-2 border-premium-gold p-1 mb-4">
                        <img src="https://i.pravatar.cc/150?u=admin" class="w-full h-full object-cover rounded-full" alt="Author">
                    </div>
                    <p class="text-xs text-premium-red font-bold uppercase tracking-widest mb-2">Tác giả</p>
                    <h3 class="font-serif font-bold text-xl text-gray-900 mb-3">Ban Biên Tập</h3>
                    <p class="text-gray-500 text-sm font-light leading-relaxed">Chia sẻ những câu chuyện về văn hóa quà tặng và nghệ thuật sống Việt.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-serif font-bold text-lg mb-6 text-gray-900 border-b border-gray-100 pb-2">Bài Viết Phổ Biến</h3>
                    <div class="space-y-6">
                        @foreach (\App\Models\Blog::where('id', '!=', $blog->id)->orderBy('views', 'desc')->take(4)->get() as $pBlog)
                            <a href="{{ route('blog.detail', $pBlog->slug) }}" class="flex gap-4 group">
                                <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden relative">
                                    <img src="{{ $pBlog->image ?: 'https://via.placeholder.com/150' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-bold text-gray-900 group-hover:text-premium-red transition-colors line-clamp-2 leading-snug mb-1">{{ $pBlog->title }}</h4>
                                    <span class="text-xs text-gray-400 group-hover:text-premium-gold transition-colors font-medium">Đọc ngay</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>
@endsection

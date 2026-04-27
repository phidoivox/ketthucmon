@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <header class="flex items-center gap-4">
        <a href="{{ route('admin.blogs.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-premium-red hover:shadow-md transition-all">
            <i class="fas fa-chevron-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-serif font-bold text-premium-text">Chỉnh sửa bài viết</h1>
            <p class="text-gray-500 mt-1">Cập nhật nội dung cho bài viết #{{ $blog->id }}.</p>
        </div>
    </header>

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 space-y-6">
                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Tiêu đề <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required value="{{ old('title', $blog->title) }}" 
                           class="w-full bg-gray-50 border border-gray-100 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all text-lg font-bold"
                           placeholder="Nhập tiêu đề bài viết...">
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $blog->slug) }}" 
                           class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all font-mono text-xs"
                           placeholder="vi-du-tieu-de-bai-viet">
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Nội dung chi tiết</label>
                    <textarea name="content" rows="15" 
                              class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all">{{ old('content', $blog->content) }}</textarea>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Ảnh bìa (URL)</label>
                    <div class="mb-3">
                        <img src="{{ $blog->image ?: 'https://via.placeholder.com/300x180' }}" class="w-full rounded-xl shadow-sm aspect-video object-cover">
                    </div>
                    <input type="url" name="image" value="{{ old('image', $blog->image) }}" 
                           class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all text-sm"
                           placeholder="https://example.com/image.jpg">
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Tóm tắt ngắn</label>
                    <textarea name="summary" rows="6" 
                              class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all text-sm resize-none"
                              placeholder="Mô tả ngắn gọn hiển thị ở danh sách bài viết...">{{ old('summary', $blog->summary) }}</textarea>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-premium-red text-premium-gold py-4 rounded-2xl font-bold uppercase tracking-widest hover:bg-premium-redLight hover:-translate-y-1 shadow-xl shadow-premium-red/20 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i> Cập nhật bài viết
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

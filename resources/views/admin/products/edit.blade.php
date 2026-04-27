@extends('layouts.admin')

@section('title', 'Chỉnh sửa sản phẩm')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <header class="flex items-center gap-4">
        <a href="{{ route('admin.products.index') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-premium-red hover:shadow-md transition-all">
            <i class="fas fa-chevron-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-serif font-bold text-premium-text">Chỉnh sửa sản phẩm</h1>
            <p class="text-gray-500 mt-1">Cập nhật thông tin sản phẩm #{{ $product->id }}.</p>
        </div>
    </header>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Tên sản phẩm <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}" 
                           class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all font-bold">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Giá bán (đ) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" required value="{{ old('price', $product->price) }}" 
                               class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Số lượng <span class="text-red-500">*</span></label>
                        <input type="number" name="quantity" required value="{{ old('quantity', $product->quantity) }}" 
                               class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Danh mục <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all">
                        <option value="">Chọn danh mục...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-3 uppercase tracking-widest">Trạng thái</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="status" value="active" {{ $product->status == 'active' ? 'checked' : '' }} class="hidden peer">
                            <div class="w-5 h-5 rounded-full border-2 border-gray-200 peer-checked:border-premium-red peer-checked:bg-premium-red transition-all"></div>
                            <span class="text-sm font-medium text-gray-500 peer-checked:text-premium-red">Đang bán</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="status" value="inactive" {{ $product->status == 'inactive' ? 'checked' : '' }} class="hidden peer">
                            <div class="w-5 h-5 rounded-full border-2 border-gray-200 peer-checked:border-premium-red peer-checked:bg-premium-red transition-all"></div>
                            <span class="text-sm font-medium text-gray-500 peer-checked:text-premium-red">Tạm ẩn</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Ảnh sản phẩm (URL)</label>
                    <div class="mb-3">
                        <img src="{{ $product->image ?: 'https://via.placeholder.com/200x200' }}" class="w-32 h-32 object-cover rounded-xl border border-gray-100 shadow-sm">
                    </div>
                    <input type="url" name="image" value="{{ old('image', $product->image) }}" 
                           class="w-full bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all text-sm"
                           placeholder="https://example.com/product.jpg">
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Mô tả ngắn</label>
                    <textarea name="description" rows="4" 
                              class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all text-sm resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-premium-text mb-2 uppercase tracking-widest">Nội dung chi tiết</label>
                    <textarea name="content" rows="6" 
                              class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-premium-gold/50 focus:bg-white transition-all text-sm">{{ old('content', $product->content) }}</textarea>
                </div>
            </div>

            <div class="md:col-span-2 pt-6">
                <button type="submit" class="w-full bg-premium-red text-premium-gold py-4 rounded-2xl font-bold uppercase tracking-widest hover:bg-premium-redLight shadow-xl shadow-premium-red/20 transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i> Lưu bộ thay đổi
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

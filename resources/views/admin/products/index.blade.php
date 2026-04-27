@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('styles')
@endsection

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Quản lý sản phẩm</h1>
            <p class="text-gray-500 mt-1">Danh sách và thông tin chi tiết sản phẩm</p>
        </div>
        <button onclick="openCreateModal()"
            class="px-6 py-3 bg-premium-red text-premium-gold rounded-xl font-bold hover:bg-premium-redLight shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 uppercase text-xs tracking-widest">
            <i class="fas fa-plus"></i> Thêm sản phẩm
        </button>
    </header>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-boxes text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sản phẩm</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-purple-50 flex items-center justify-center text-purple-600">
                <i class="fas fa-th-list text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Danh mục</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['categories']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="fas fa-fire text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đang giảm giá</p>
                <p class="text-2xl font-serif font-bold text-rose-600 mt-1">{{ number_format($stats['on_sale']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-tag text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Giá trung bình</p>
                <p class="text-xl font-serif font-bold text-emerald-600 mt-1">{{ number_format($stats['avg_price']) }}đ</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Tìm kiếm sản phẩm theo tên, mã SKU hoặc slug..."
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl pl-12 pr-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium">
                <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-premium-gold transition-colors"></i>
            </div>

            <div class="lg:w-72 relative group">
                <select name="category"
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl px-5 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer transition-all text-sm font-bold uppercase tracking-widest text-premium-text">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="h-14 px-8 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/10 transition-all flex items-center justify-center gap-2 whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-sliders-h"></i> Lọc dữ liệu
                </button>
                @if(request()->hasAny(['search', 'category']))
                    <a href="{{ route('admin.products.index') }}"
                        class="h-14 w-14 flex items-center justify-center bg-gray-50 text-gray-400 rounded-2xl hover:bg-rose-50 hover:text-rose-500 transition-all border border-gray-100"
                        title="Xóa bộ lọc">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
          <!-- Products List -->
    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden">
        <!-- Desktop View (Table) -->
        <div class="hidden lg:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left">Thông tin sản phẩm</th>
                        <th class="px-6 py-5 border-b border-gray-50">Danh mục</th>
                        <th class="px-6 py-5 border-b border-gray-50">Giá bán</th>
                        <th class="px-6 py-5 border-b border-gray-50">Tồn kho</th>
                        <th class="px-6 py-5 border-b border-gray-50">Cập nhật</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="relative w-14 h-14 rounded-2xl bg-gray-50 flex-shrink-0 overflow-hidden border border-gray-100 flex items-center justify-center group-hover:border-premium-gold/30 transition-colors shadow-sm">
                                        <img src="{{ $product->first_image }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                        @if($product->old_price > $product->price)
                                            <div class="absolute top-0 right-0 bg-rose-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded-bl-lg">
                                                -{{ $product->discount_percentage }}%
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 max-w-[280px]">
                                        <p class="font-bold text-premium-text uppercase tracking-tight truncate">{{ $product->name }}</p>
                                        <p class="text-[10px] text-gray-400 truncate flex items-center gap-1 mt-1 font-mono uppercase">
                                            <i class="fas fa-barcode text-[8px]"></i> {{ $product->slug }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[9px] font-bold bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase tracking-widest">
                                    {{ $product->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-premium-red text-base">{{ number_format($product->price) }}đ</span>
                                    @if($product->old_price > $product->price)
                                        <span class="text-[10px] text-gray-300 line-through italic">{{ number_format($product->old_price) }}đ</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-premium-text text-sm">{{ number_format($product->quantity) }}</span>
                                    @php
                                        $statusClass = $product->quantity <= 0 ? 'bg-rose-500 shadow-rose-200' : ($product->quantity < 10 ? 'bg-amber-500 shadow-amber-200' : 'bg-emerald-500 shadow-emerald-200');
                                    @endphp
                                    <div class="w-2 h-2 rounded-full {{ $statusClass }} shadow-[0_0_8px_rgba(0,0,0,0.1)]"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-[10px] text-gray-400 font-mono">
                                {{ $product->updated_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center justify-end gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                    <button onclick="fetchAndEditProduct({{ $product->id }})"
                                        class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    <button onclick="confirmAndDeleteProduct({{ $product->id }}, '{{ $product->name }}')"
                                        class="w-9 h-9 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                                        <i class="fas fa-box-open text-2xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic text-base">Không tìm thấy sản phẩm nào phù hợp.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View (Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 lg:hidden">
            @forelse($products as $product)
                <div class="bg-gray-50/50 border border-gray-100 rounded-3xl p-5 relative group overflow-hidden">
                    @if($product->old_price > $product->price)
                        <div class="absolute top-0 right-0 bg-rose-500 text-white text-[10px] font-bold px-3 py-1.5 rounded-bl-2xl z-10 shadow-sm">
                            -{{ $product->discount_percentage }}%
                        </div>
                    @endif

                    <div class="flex gap-4 mb-4">
                        <div class="w-20 h-20 rounded-2xl bg-white border border-gray-100 flex-shrink-0 overflow-hidden shadow-sm">
                            <img src="{{ $product->first_image }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0 py-1">
                            <p class="text-[9px] font-bold text-premium-gold uppercase tracking-widest mb-1">
                                {{ $product->category->name ?? 'N/A' }}
                            </p>
                            <h3 class="font-bold text-premium-text line-clamp-2 text-sm leading-snug uppercase tracking-tight mb-2">
                                {{ $product->name }}
                            </h3>
                            <div class="flex items-baseline gap-2">
                                 <span class="font-bold text-premium-red text-lg">{{ number_format($product->price) }}đ</span>
                                @if($product->old_price > $product->price)
                                    <span class="text-[10px] text-gray-300 line-through">{{ number_format($product->old_price) }}đ</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100/50">
                        <div class="flex flex-col gap-1">
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter italic">Cập nhật: {{ $product->updated_at->format('d/m/Y') }}</span>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold text-premium-text">Kho: {{ number_format($product->quantity) }}</span>
                                <div class="w-1.5 h-1.5 rounded-full {{ $product->quantity > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="fetchAndEditProduct({{ $product->id }})"
                                class="w-10 h-10 rounded-2xl bg-white border border-gray-100 text-blue-600 shadow-sm flex items-center justify-center transition-all active:scale-95">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button onclick="confirmAndDeleteProduct({{ $product->id }}, '{{ $product->name }}')"
                                class="w-10 h-10 rounded-2xl bg-white border border-gray-100 text-red-600 shadow-sm flex items-center justify-center transition-all active:scale-95">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-box-open text-2xl text-gray-200"></i>
                    </div>
                    <p class="text-gray-400 font-serif italic text-base">Không tìm thấy sản phẩm nào phù hợp.</p>
                </div>
            @endforelse
        </div>

        <div class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $products->links() }}
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="modal" class="fixed inset-0 bg-premium-red/20 z-[100] hidden backdrop-blur-md items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-3xl shadow-2xl max-h-[95vh] flex flex-col transform transition-all scale-95 opacity-0 overflow-hidden border border-white/20" id="modalContent">
        <!-- Modal Header -->
        <div class="p-8 border-b border-gray-100 flex-shrink-0 relative">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-6 h-[2px] bg-premium-red"></span>
                        <span class="text-[10px] font-bold text-premium-red uppercase tracking-[0.2em]">Cấu hình sản phẩm</span>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-premium-text uppercase tracking-tight" id="modalTitle">Thêm sản phẩm mới</h2>
                </div>
                <button onclick="closeModal()"
                    class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-rose-50 hover:text-rose-500 flex items-center justify-center transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <form id="prodForm" class="p-8 space-y-6 overflow-y-auto custom-scrollbar bg-white" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="methodField" name="_method" value="POST">
            <input type="hidden" id="pId">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Main Info Section -->
                <div class="md:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                        <div class="md:col-span-1">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tên sản phẩm đầy đủ <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="pName" required
                                class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-bold uppercase tracking-tight text-premium-text placeholder:text-gray-300"
                                placeholder="VÍ DỤ: LAPTOP MACBOOK PRO 2024...">
                        </div>
                        <div class="md:col-span-1">
                            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 flex flex-col justify-center">
                                <div class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-1">Đường dẫn tĩnh (Slug)</div>
                                <div class="text-[10px] text-premium-red font-mono truncate" id="pSlugPreview">/product/...</div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Giá niêm yết (đ) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" name="price" id="pPrice" required min="0"
                                    class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-bold text-premium-red">
                                <i class="fas fa-tag absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Giá gốc (đ)</label>
                            <div class="relative">
                                <input type="number" name="old_price" id="pOldPrice" min="0"
                                    class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-mono text-gray-400">
                                <i class="fas fa-history absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Số lượng tồn kho</label>
                            <div class="relative">
                                <input type="number" name="quantity" id="pQuantity" min="0"
                                    class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-mono">
                                <i class="fas fa-cubes absolute right-4 top-1/2 -translate-y-1/2 text-gray-200"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Section -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Danh mục phân loại <span class="text-red-500">*</span></label>
                    <select name="category_id" id="pCat" required
                        class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white cursor-pointer transition-all text-[10px] font-bold uppercase tracking-widest text-premium-text">
                        <option value="">-- CHỌN DANH MỤC --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Hình ảnh (Multi-upload)</label>
                    <div class="relative group h-12">
                        <input type="file" name="images[]" id="pImages" multiple accept="image/*" class="hidden" onchange="updateFileName(this)">
                        <label for="pImages" class="flex items-center justify-between w-full h-full border border-gray-100 bg-gray-50 rounded-xl px-4 cursor-pointer hover:border-premium-gold transition-all group-hover:bg-white">
                            <span id="fileNameDisplay" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Chọn tệp hình ảnh...</span>
                            <i class="fas fa-cloud-upload-alt text-premium-gold"></i>
                        </label>
                    </div>
                    <p class="mt-2 text-[8px] text-gray-400 italic">* Upload mới sẽ thay thế hoàn toàn bộ sưu tập ảnh cũ.</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Mô tả ngắn gọn</label>
                    <textarea name="description" id="pDesc" rows="2"
                        class="w-full border border-gray-100 bg-gray-50 rounded-2xl px-4 py-3 focus:outline-none focus:border-premium-gold focus:bg-white text-sm transition-all italic text-gray-600"
                        placeholder="Tóm tắt tính năng nổi bật..."></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Nội dung chi tiết sản phẩm</label>
                    <div class="rounded-2xl overflow-hidden border border-gray-100 shadow-inner">
                        <textarea name="content" id="pContent" rows="8"></textarea>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex gap-4 sticky bottom-0 bg-white">
                <button type="button" onclick="closeModal()" 
                    class="flex-1 h-14 bg-gray-50 text-gray-400 rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-gray-100 transition-all">
                    Bỏ qua
                </button>
                <button type="submit"
                    class="flex-[2] h-14 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/20 transition-all transform hover:-translate-y-1 active:translate-y-0 text-center">
                    <i class="fas fa-save mr-2"></i>Lưu thông tin sản phẩm
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/super-build/ckeditor.js"></script>
<script>
    // Xử lý Slug preview ngay khi trang load xong
    document.addEventListener('DOMContentLoaded', function() {
        const pNameInput = document.getElementById('pName');
        const pSlugPreview = document.getElementById('pSlugPreview');
        
        if (pNameInput && pSlugPreview) {
            pNameInput.addEventListener('input', function() {
                const slug = createSlug(this.value);
                pSlugPreview.textContent = '/product/' + (slug || '...');
            });
        }
    });

    let editorInstance;

    // CKEditor 5 Superbuild setup
    CKEDITOR.ClassicEditor
        .create(document.querySelector('#pContent'), {
            removePlugins: [
                'AIAssistant',
                'CKBox',
                'CKFinder',
                'EasyImage',
                'RealTimeCollaborativeComments',
                'RealTimeCollaborativeTrackChanges',
                'RealTimeCollaborativeRevisionHistory',
                'PresenceList',
                'Comments',
                'TrackChanges',
                'TrackChangesData',
                'RevisionHistory',
                'Pagination',
                'WProofreader',
                'MathType',
                'SlashCommand',
                'Template',
                'DocumentOutline',
                'FormatPainter',
                'TableOfContents',
                'PasteFromOfficeEnhanced',
                'CaseChange'
            ],
            toolbar: {
                items: [
                    'findAndReplace', 'selectAll', '|',
                    'heading', '|',
                    'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                    'bulletedList', 'numberedList', 'todoList', '|',
                    'outdent', 'indent', '|',
                    'undo', 'redo',
                    '-',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                    'alignment', '|',
                    'link', 'insertImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                    'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                    'textPartLanguage', '|',
                    'sourceEditing'
                ],
                shouldNotGroupWhenFull: true
            },
            list: {
                properties: {
                    styles: true,
                    startIndex: true,
                    reversed: true
                }
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            },
            fontFamily: {
                supportAllValues: true
            },
            fontSize: {
                options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                supportAllValues: true
            },
            htmlSupport: {
                allow: [
                    {
                        name: /.*/,
                        attributes: true,
                        classes: true,
                        styles: true
                    }
                ]
            },
            htmlEmbed: {
                showPreviews: true
            },
            link: {
                addTargetToExternalLinks: true,
                defaultProtocol: 'https://',
                decorators: {
                    toggleDownloadable: {
                        mode: 'manual',
                        label: 'Downloadable',
                        attributes: {
                            download: 'file'
                        }
                    }
                }
            },
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    function updateFileName(input) {
        const display = document.getElementById('fileNameDisplay');
        if (input.files.length > 0) {
            display.textContent = `Đã chọn ${input.files.length} tệp hình ảnh`;
            display.classList.add('text-premium-text');
        } else {
            display.textContent = 'Chọn tệp hình ảnh...';
            display.classList.remove('text-premium-text');
        }
    }

    const modal = document.getElementById('modal');
    const modalContent = document.getElementById('modalContent');
    const prodForm = document.getElementById('prodForm');

    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Thêm sản phẩm mới';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('pId').value = '';
        prodForm.reset();
        if (editorInstance) editorInstance.setData('');
        document.getElementById('pSlugPreview').textContent = '/product/...';
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    async function fetchAndEditProduct(id) {
        try {
            const response = await fetch(`{{ url('Admin/products') }}/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.success) {
                const p = data.product;
                document.getElementById('modalTitle').textContent = 'Cập nhật sản phẩm';
                document.getElementById('methodField').value = 'PUT';
                document.getElementById('pId').value = p.id;
                document.getElementById('pName').value = p.name;
                document.getElementById('pPrice').value = p.price;
                document.getElementById('pOldPrice').value = p.old_price || '';
                document.getElementById('pQuantity').value = p.quantity || 0;
                document.getElementById('pCat').value = p.category_id;
                document.getElementById('pDesc').value = p.description || '';
                document.getElementById('pSlugPreview').textContent = '/product/' + p.slug;
                if (editorInstance) editorInstance.setData(p.content || '');

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
        } catch (error) {
            Swal.fire('Lỗi', 'Không thể lấy dữ liệu', 'error');
        }
    }



    prodForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('pId').value;
        const method = document.getElementById('methodField').value;
        const url = method === 'POST' ? `{{ url('Admin/products') }}` : `{{ url('Admin/products') }}/${id}`;
        
        const formData = new FormData(this);
        if (editorInstance) {
            formData.set('content', editorInstance.getData());
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                closeModal();
                Swal.fire('Thành công', data.message, 'success').then(() => window.location.reload());
            } else {
                Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
            }
        } catch (e) {
            Swal.fire('Lỗi', 'Không thể lưu sản phẩm', 'error');
        }
    });

    async function confirmAndDeleteProduct(id, name) {
        const result = await Swal.fire({
            title: 'Xóa sản phẩm?',
            html: `Bạn có chắc muốn xóa <b>${name}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/products') }}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({ '_method': 'DELETE' })
                });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Đã xóa', data.message, 'success').then(() => window.location.reload());
                }
            } catch (e) {
                Swal.fire('Lỗi', 'Không thể xóa sản phẩm', 'error');
            }
        }
    }
</script>
@endsection

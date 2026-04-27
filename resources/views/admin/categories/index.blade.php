@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('styles')
@endsection

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Danh mục sản phẩm</h1>
            <p class="text-gray-500 mt-1">Quản lý phân loại và cấu trúc sản phẩm</p>
        </div>
        <button onclick="openCreateModal()"
            class="px-6 py-3 bg-premium-red text-premium-gold rounded-xl font-bold hover:bg-premium-redLight shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 uppercase text-xs tracking-widest">
            <i class="fas fa-plus"></i> Thêm danh mục
        </button>
    </header>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-folder-open text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng danh mục</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-check-double text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Đang hoạt động</p>
                <p class="text-2xl font-serif font-bold text-emerald-600 mt-1">{{ number_format($stats['active']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-box-open text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sản phẩm liên kết</p>
                <p class="text-2xl font-serif font-bold text-amber-600 mt-1">{{ number_format($stats['total_products'] ?? 0) }}</p>
            </div>
        </div>
    </div>

    <!-- Categories List -->
    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left">Thông tin danh mục</th>
                        <th class="px-6 py-5 border-b border-gray-50">Mô tả</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-center">Liên kết</th>
                        <th class="px-6 py-5 border-b border-gray-50">Cập nhật</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($category_list as $category)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 sticky-left bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex-shrink-0 overflow-hidden border border-gray-100 flex items-center justify-center group-hover:border-premium-gold/30 transition-colors shadow-sm">
                                        @if($category->image)
                                            <img src="{{ \Illuminate\Support\Str::startsWith($category->image, ['http://', 'https://']) ? $category->image : asset('storage/' . $category->image) }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                        @else
                                            <i class="fas fa-folder text-gray-200 text-2xl"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-premium-text uppercase tracking-tight">{{ $category->name }}</p>
                                        <p class="text-[10px] text-gray-400 truncate flex items-center gap-1 mt-1 font-mono uppercase">
                                            <i class="fas fa-link text-[8px]"></i> {{ $category->slug }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-500 text-xs line-clamp-2 max-w-xs italic leading-relaxed">
                                    {{ $category->description ?: 'Không có mô tả chi tiết cho danh mục này.' }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[9px] font-bold bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase tracking-widest">
                                    {{ number_format($category->products_count) }} sản phẩm
                                </span>
                            </td>
                            <td class="px-6 py-4 text-[10px] text-gray-400 font-mono">
                                {{ $category->updated_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right sticky-right bg-white group-hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center justify-end gap-2 opacity-40 group-hover:opacity-100 transition-opacity">
                                    <button onclick="fetchAndEditCategory({{ $category->id }})" 
                                        class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    <button onclick="confirmAndDeleteCategory({{ $category->id }}, '{{ $category->name }}')" 
                                        class="w-9 h-9 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition-all shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                                        <i class="fas fa-folder-open text-2xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-serif italic text-base">Hiện tại chưa có danh mục nào.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View -->
        <div class="grid grid-cols-1 gap-4 p-4 lg:hidden">
            @forelse($category_list as $category)
                <div class="bg-gray-50/50 border border-gray-100 rounded-3xl p-5 relative group">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-16 h-16 rounded-2xl bg-white border border-gray-100 flex-shrink-0 overflow-hidden shadow-sm">
                            @if($category->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($category->image, ['http://', 'https://']) ? $category->image : asset('storage/' . $category->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-folder text-gray-200 text-xl"></i>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-premium-text truncate uppercase tracking-tight">{{ $category->name }}</h3>
                            <p class="text-[10px] text-gray-400 truncate font-mono uppercase">{{ $category->slug }}</p>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-500 line-clamp-2 mb-4 italic px-1">
                        {{ $category->description ?: 'Không có mô tả cho danh mục này.' }}
                    </p>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100/50">
                        <span class="text-[10px] font-bold bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-lg uppercase">
                            {{ $category->products_count }} sản phẩm
                        </span>
                        <div class="flex gap-2">
                            <button onclick="fetchAndEditCategory({{ $category->id }})" 
                                class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-blue-600 shadow-sm flex items-center justify-center">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                            <button onclick="confirmAndDeleteCategory({{ $category->id }}, '{{ $category->name }}')" 
                                class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-red-600 shadow-sm flex items-center justify-center">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-folder-open text-2xl text-gray-200"></i>
                    </div>
                    <p class="text-gray-400 font-serif italic text-base">Hiện tại chưa có danh mục nào.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="modal" class="fixed inset-0 bg-premium-red/20 z-[100] hidden backdrop-blur-md items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-xl shadow-2xl max-h-[90vh] flex flex-col transform transition-all scale-95 opacity-0 overflow-hidden border border-white/20" id="modalContent">
        <!-- Modal Header -->
        <div class="p-8 border-b border-gray-100 flex-shrink-0 relative">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-6 h-[2px] bg-premium-red"></span>
                        <span class="text-[10px] font-bold text-premium-red uppercase tracking-[0.2em]">Cấu hình danh mục</span>
                    </div>
                    <h2 class="text-2xl font-serif font-bold text-premium-text uppercase tracking-tight" id="modalTitle">Thêm danh mục mới</h2>
                </div>
                <button onclick="closeModal()"
                    class="w-10 h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-rose-50 hover:text-rose-500 flex items-center justify-center transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <form id="catForm" class="p-8 space-y-6 overflow-y-auto custom-scrollbar bg-white">
            @csrf
            <input type="hidden" id="methodField" name="_method" value="POST">
            <input type="hidden" id="cId">

            <div class="space-y-6">
                <!-- Name & Slug -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tên danh mục <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="cName" required
                            class="w-full h-12 border border-gray-100 bg-gray-50 rounded-xl px-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-bold uppercase tracking-tight text-premium-text placeholder:text-gray-300"
                            placeholder="VÍ DỤ: ĐIỆN THOẠI CAO CẤP...">
                    </div>
                    <div class="md:col-span-2">
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Đường dẫn tĩnh (Slug)</div>
                            <div class="text-xs text-premium-red font-mono break-all" id="slugPreview">/category/...</div>
                        </div>
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="p-5 bg-gray-50/50 rounded-2xl border border-gray-100">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Hình ảnh đại diện</label>
                    <div class="flex items-center gap-6">
                        <div id="imagePreview" class="w-20 h-20 rounded-2xl border-2 border-dashed border-gray-200 bg-white flex items-center justify-center overflow-hidden flex-shrink-0 group-hover:border-premium-gold transition-colors">
                            <i class="fas fa-cloud-upload-alt text-gray-200 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="image" id="cImg" accept="image/*"
                                class="hidden"
                                onchange="previewImage(this)">
                            <label for="cImg" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-lg text-[10px] font-bold uppercase tracking-widest text-premium-text hover:bg-premium-gold hover:text-white transition-all cursor-pointer shadow-sm">
                                <i class="fas fa-image mr-2"></i> Chọn ảnh
                            </label>
                            <p class="text-[9px] text-gray-400 mt-2 leading-relaxed">Định dạng hỗ trợ: JPG, PNG, WEBP. <br>Dung lượng tối đa: 2.0 MB.</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Mô tả ngắn</label>
                    <textarea name="description" id="cDesc" rows="3"
                        class="w-full border border-gray-100 bg-gray-50 rounded-2xl px-4 py-3 focus:outline-none focus:border-premium-gold focus:bg-white text-sm transition-all italic text-gray-600"
                        placeholder="Nhập mô tả ngắn gọn về danh mục này..."></textarea>
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="button" onclick="closeModal()" 
                    class="flex-1 h-14 bg-gray-50 text-gray-400 rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-gray-100 transition-all">
                    Hủy bỏ
                </button>
                <button type="submit"
                    class="flex-[2] h-14 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/20 transition-all transform hover:-translate-y-1 active:translate-y-0">
                    <i class="fas fa-save mr-2"></i>Lưu thông tin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const modal = document.getElementById('modal');
    const modalContent = document.getElementById('modalContent');
    const catForm = document.getElementById('catForm');

    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Thêm danh mục mới';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('cId').value = '';
        catForm.reset();
        document.getElementById('slugPreview').textContent = '/category/...';
        document.getElementById('imagePreview').innerHTML = '<i class="fas fa-image text-gray-300 text-xl"></i>';
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function closeModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    async function fetchAndEditCategory(id) {
        try {
            const response = await fetch(`{{ url('Admin/categories') }}/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.success) {
                const c = data.category;
                document.getElementById('modalTitle').textContent = 'Cập nhật danh mục';
                document.getElementById('methodField').value = 'PUT';
                document.getElementById('cId').value = c.id;
                document.getElementById('cName').value = c.name;
                document.getElementById('slugPreview').textContent = '/category/' + c.slug;
                document.getElementById('cDesc').value = c.description || '';
                
                const preview = document.getElementById('imagePreview');
                if (c.image) {
                    const imgSrc = c.image.startsWith('http') ? c.image : `{{ asset('storage') }}/${c.image}`;
                    preview.innerHTML = `<img src="${imgSrc}" class="w-full h-full object-cover">`;
                } else {
                    preview.innerHTML = '<i class="fas fa-image text-gray-300 text-xl"></i>';
                }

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

    document.getElementById('cName').addEventListener('input', function() {
        const slug = createSlug(this.value);
        document.getElementById('slugPreview').textContent = '/category/' + (slug || '...');
    });

    catForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('cId').value;
        const method = document.getElementById('methodField').value;
        const url = method === 'POST' ? `{{ url('Admin/categories') }}` : `{{ url('Admin/categories') }}/${id}`;
        
        const formData = new FormData(this);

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
            Swal.fire('Lỗi', 'Không thể lưu danh mục', 'error');
        }
    });

    async function confirmAndDeleteCategory(id, name) {
        const result = await Swal.fire({
            title: 'Xóa danh mục?',
            html: `Bạn có chắc muốn xóa <b>${name}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/categories') }}/${id}`, {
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
                } else {
                    Swal.fire('Lỗi', data.message, 'error');
                }
            } catch (e) {
                Swal.fire('Lỗi', 'Không thể xóa danh mục', 'error');
            }
        }
    }
</script>
@endsection

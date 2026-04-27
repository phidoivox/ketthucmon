@extends('layouts.admin')

@section('title', 'Quản lý bài viết')

@section('styles')
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/super-build/ckeditor.js"></script>
@endsection

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Tin tức & Bài viết</h1>
            <p class="text-gray-500 mt-1">Quản lý nội dung blog của website</p>
        </div>
        <button onclick="openBlogModal()"
            class="px-6 py-3 bg-premium-red text-premium-gold rounded-xl font-bold hover:bg-premium-redLight shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 uppercase text-xs tracking-widest">
            <i class="fas fa-edit"></i> Viết bài mới
        </button>
    </header>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-feather-alt text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng bài viết</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-fire-alt text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Lượt xem tin</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['views']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="fas fa-pen-nib text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cập nhật cuối</p>
                <p class="text-sm font-bold text-premium-red mt-1 uppercase tracking-tighter">{{ $stats['latest'] ? $stats['latest']->diffForHumans() : 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
        <form method="GET" class="flex flex-col lg:flex-row gap-4" id="searchForm">
            <div class="flex-1 relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Tìm kiếm theo tiêu đề hoặc nội dung bài viết..."
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl pl-12 pr-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium">
                <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-premium-gold transition-colors"></i>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="h-14 px-8 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/10 transition-all flex items-center justify-center gap-2 whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-sliders-h"></i> Lọc kết quả
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.blogs.index') }}" class="h-14 w-14 flex items-center justify-center bg-gray-50 text-gray-400 rounded-2xl hover:bg-rose-50 hover:text-rose-500 transition-all border border-gray-100" title="Xóa bộ lọc">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Blog List -->
    <div class="grid grid-cols-1 gap-6">
        @forelse($blogs as $blog)
            <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-premium-border hover:shadow-xl hover:border-premium-gold/30 transition-all duration-500 group relative overflow-hidden">
                <div class="flex flex-col lg:flex-row items-start gap-8 relative z-10">
                    <!-- Thumbnail -->
                    <div class="w-full lg:w-72 aspect-[16/10] lg:h-48 rounded-3xl overflow-hidden flex-shrink-0 relative shadow-2xl shadow-premium-text/5">
                        <img src="{{ $blog->image ?: 'https://via.placeholder.com/600x400?text=Premium+Blog' }}" 
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-60"></div>
                        <div class="absolute top-4 left-4">
                            <span class="text-[8px] font-black text-premium-gold bg-premium-red/90 backdrop-blur-md px-3 py-1.5 rounded-full uppercase tracking-[0.2em] border border-premium-gold/30">
                                TIN TỨC
                            </span>
                        </div>
                    </div>

                    <!-- Content Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center border border-gray-100">
                                    <i class="fas fa-user-shield text-[10px] text-premium-gold"></i>
                                </div>
                                <span class="text-[10px] font-bold text-premium-text uppercase tracking-widest">Administrator</span>
                            </div>
                            <div class="h-1 w-1 rounded-full bg-gray-200"></div>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                                <i class="far fa-calendar-alt mr-2"></i>{{ $blog->created_at->format('d M, Y') }}
                            </span>
                        </div>
                        
                        <h3 class="text-2xl font-serif font-bold text-premium-text mb-3 line-clamp-1 group-hover:text-premium-red transition-colors uppercase tracking-tight leading-none">
                            {{ $blog->title }}
                        </h3>
                        
                        <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed mb-6 italic font-medium">
                            {{ $blog->summary ?: 'Chia sẻ những kiến thức mới nhất và tin tức thị trường đến khách hàng của chúng tôi...' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-6">
                            <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-full border border-gray-100">
                                <i class="far fa-eye text-premium-gold text-xs"></i>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ number_format($blog->views) }} Lượt đọc</span>
                            </div>
                            <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-full border border-gray-100">
                                <i class="far fa-comments text-premium-gold text-xs"></i>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">0 Phản hồi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex lg:flex-col gap-3 w-full lg:w-auto lg:border-l border-gray-100 lg:pl-8 pt-6 lg:pt-2">
                        <button onclick="fetchAndEditBlog({{ $blog->id }})" 
                            class="flex-1 lg:w-12 lg:h-12 rounded-2xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center gap-3 lg:gap-0 h-12 transition-all font-bold text-[10px] uppercase shadow-sm">
                            <i class="fas fa-pen-nib text-sm"></i><span class="lg:hidden">Sửa bài</span>
                        </button>
                        <a href="{{ url('Blog/'.$blog->slug) }}" target="_blank"
                            class="flex-1 lg:w-12 lg:h-12 rounded-2xl bg-premium-red text-premium-gold hover:bg-premium-redLight flex items-center justify-center gap-3 lg:gap-0 h-12 transition-all font-bold text-[10px] uppercase shadow-sm shadow-premium-red/10">
                            <i class="fas fa-external-link-alt text-sm"></i><span class="lg:hidden">Xem trước</span>
                        </a>
                        <button onclick="confirmAndDeleteBlog({{ $blog->id }}, '{{ $blog->title }}')" 
                            class="flex-1 lg:w-12 lg:h-12 rounded-2xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center gap-3 lg:gap-0 h-12 transition-all font-bold text-[10px] uppercase shadow-sm">
                            <i class="fas fa-trash-alt text-sm"></i><span class="lg:hidden">Xóa bài</span>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-[2.5rem] p-24 text-center border-2 border-premium-border border-dashed">
                <div class="flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6 shadow-inner">
                        <i class="fas fa-newspaper text-2xl text-gray-200"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-300 uppercase tracking-[0.2em]">Bảng tin đang trống</h3>
                    <p class="text-sm text-gray-400 mt-3 font-serif italic">Khởi tạo bài viết đầu tiên để làm phong phú nội dung website của bạn.</p>
                    <button onclick="openBlogModal()" class="mt-10 px-12 py-4 bg-premium-red text-premium-gold rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] shadow-2xl shadow-premium-red/20 hover:scale-105 transition-all">
                        Viết bài ngay
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    @if($blogs->hasPages())
        <div class="mt-8">
            {{ $blogs->links() }}
        </div>
    @endif
</div>

<!-- Blog Modal -->
<div id="blogModal" class="fixed inset-0 bg-black/60 z-[100] hidden backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-5xl shadow-2xl max-h-[90vh] flex flex-col transform transition-all scale-95 opacity-0" id="blogModalContent">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-xl font-serif font-bold text-premium-text" id="modalTitle">Viết bài mới</h2>
                <p class="text-sm text-gray-500 mt-1">Soạn thảo nội dung chia sẻ</p>
            </div>
            <button onclick="closeBlogModal()"
                class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-gray-100 hover:text-gray-600 flex items-center justify-center transition-colors">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <form id="blogForm" class="p-6 space-y-6 overflow-y-auto custom-scrollbar flex-1">
            @csrf
            <input type="hidden" id="methodField" name="_method" value="POST">
            <input type="hidden" id="bId">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tiêu đề bài viết <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="bTitle" required
                            class="w-full border border-gray-100 bg-gray-50 rounded-xl px-4 py-3 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-bold uppercase"
                            placeholder="NHẬP TIÊU ĐỀ...">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nội dung bài viết</label>
                        <textarea name="content" id="bContent"></textarea>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Đường dẫn tĩnh</div>
                        <div class="text-xs text-premium-red font-mono break-all" id="slugPreview">/blog/...</div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Ảnh bìa (URL)</label>
                        <div class="relative group mb-3">
                            <div class="w-full h-32 rounded-xl bg-gray-100 border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden">
                                <img id="bImgPreview" src="" class="w-full h-full object-cover hidden">
                                <div id="bImgPlaceholder" class="text-center">
                                    <i class="fas fa-image text-2xl text-gray-300"></i>
                                    <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-tight">Chưa có ảnh</p>
                                </div>
                            </div>
                        </div>
                        <input type="url" name="image" id="bImg"
                            class="w-full border border-gray-100 bg-gray-50 rounded-xl px-4 py-3 focus:outline-none focus:border-premium-gold focus:bg-white text-xs font-mono"
                            placeholder="https://...">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tóm tắt ngắn</label>
                        <textarea name="summary" id="bSummary" rows="4"
                            class="w-full border border-gray-100 bg-gray-50 rounded-xl px-4 py-3 focus:outline-none focus:border-premium-gold focus:bg-white text-xs transition-all resize-none"
                            placeholder="Mô tả tóm tắt ngắn..."></textarea>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeBlogModal()" class="flex-1 py-4 bg-gray-100 text-gray-500 rounded-xl font-bold uppercase tracking-widest text-[10px] hover:bg-gray-200 transition-all">Hủy bỏ</button>
                <button type="submit"
                    class="flex-[2] py-4 bg-premium-red text-premium-gold rounded-xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-lg shadow-premium-red/20 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-save mr-2"></i>Lưu bài viết
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const blogModal = document.getElementById('blogModal');
    const blogModalContent = document.getElementById('blogModalContent');
    const blogForm = document.getElementById('blogForm');
    let editorInstance;

    // CKEditor 5 Superbuild setup
    CKEDITOR.ClassicEditor
        .create(document.querySelector('#bContent'), {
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
                    'bold', 'italic', 'strikethrough', 'underline', 'removeFormat', '|',
                    'bulletedList', 'numberedList', 'todoList', '|',
                    'outdent', 'indent', '|',
                    'undo', 'redo',
                    '-',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|',
                    'alignment', '|',
                    'link', 'insertImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'htmlEmbed', '|',
                    'horizontalLine', 'pageBreak', '|',
                    'sourceEditing'
                ],
                shouldNotGroupWhenFull: true
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            },
            fontFamily: { supportAllValues: true },
            fontSize: { options: [ 10, 12, 14, 'default', 18, 20, 22 ], supportAllValues: true },
            htmlSupport: { allow: [{ name: /.*/, attributes: true, classes: true, styles: true }] },
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    function openBlogModal() {
        document.getElementById('modalTitle').textContent = 'Viết bài mới';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('bId').value = '';
        blogForm.reset();
        if (editorInstance) editorInstance.setData('');
        document.getElementById('slugPreview').textContent = '/blog/...';
        
        // Reset Preview
        document.getElementById('bImgPreview').classList.add('hidden');
        document.getElementById('bImgPlaceholder').classList.remove('hidden');

        blogModal.classList.remove('hidden');
        blogModal.classList.add('flex');
        setTimeout(() => {
            blogModalContent.classList.remove('scale-95', 'opacity-0');
            blogModalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeBlogModal() {
        blogModalContent.classList.remove('scale-100', 'opacity-100');
        blogModalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            blogModal.classList.add('hidden');
            blogModal.classList.remove('flex');
        }, 300);
    }

    document.getElementById('bTitle').addEventListener('input', function() {
        const slug = createSlug(this.value);
        document.getElementById('slugPreview').textContent = '/blog/' + (slug || '...');
    });

    document.getElementById('bImg').addEventListener('input', function() {
        const preview = document.getElementById('bImgPreview');
        const placeholder = document.getElementById('bImgPlaceholder');
        if (this.value) {
            preview.src = this.value;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    });

    async function fetchAndEditBlog(id) {
        try {
            const response = await fetch(`{{ url('Admin/blogs') }}/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.success) {
                const b = data.blog;
                document.getElementById('modalTitle').textContent = 'Chỉnh sửa bài viết';
                document.getElementById('methodField').value = 'PUT';
                document.getElementById('bId').value = b.id;
                document.getElementById('bTitle').value = b.title;
                document.getElementById('bImg').value = b.image || '';
                if (b.image) {
                    const preview = document.getElementById('bImgPreview');
                    preview.src = b.image;
                    preview.classList.remove('hidden');
                    document.getElementById('bImgPlaceholder').classList.add('hidden');
                } else {
                    document.getElementById('bImgPreview').classList.add('hidden');
                    document.getElementById('bImgPlaceholder').classList.remove('hidden');
                }
                document.getElementById('bSummary').value = b.summary || '';
                if (editorInstance) editorInstance.setData(b.content || '');
                document.getElementById('slugPreview').textContent = '/blog/' + b.slug;

                blogModal.classList.remove('hidden');
                blogModal.classList.add('flex');
                setTimeout(() => {
                    blogModalContent.classList.remove('scale-95', 'opacity-0');
                    blogModalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
        } catch (e) {
            Swal.fire('Lỗi', 'Không thể lấy dữ liệu', 'error');
        }
    }

    blogForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('bId').value;
        const method = document.getElementById('methodField').value;
        const url = method === 'POST' ? `{{ url('Admin/blogs') }}` : `{{ url('Admin/blogs') }}/${id}`;
        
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
                closeBlogModal();
                Swal.fire('Thành công', data.message, 'success').then(() => window.location.reload());
            } else {
                Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
            }
        } catch (e) {
            Swal.fire('Lỗi', 'Không thể lưu bài viết', 'error');
        }
    });

    async function confirmAndDeleteBlog(id, title) {
        const result = await Swal.fire({
            title: 'Xóa bài viết?',
            html: `Bạn có chắc muốn xóa bài <b>${title}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/blogs') }}/${id}`, {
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
                Swal.fire('Lỗi', 'Không thể xóa', 'error');
            }
        }
    }
</script>
@endsection

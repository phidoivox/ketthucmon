@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('styles')
@endsection

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Quản lý đơn hàng</h1>
            <p class="text-gray-500 mt-1">Theo dõi và xử lý đơn vận hệ thống</p>
        </div>
    </header>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <i class="fas fa-shopping-bag text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tổng đơn hàng</p>
                <p class="text-2xl font-serif font-bold text-premium-text mt-1">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600">
                <i class="fas fa-hand-holding-usd text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Doanh thu</p>
                <p class="text-2xl font-serif font-bold text-premium-red mt-1">{{ number_format($stats['revenue']) }}đ</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Chờ xử lý</p>
                <p class="text-2xl font-serif font-bold text-amber-600 mt-1">{{ number_format($stats['pending']) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border/50 flex items-center gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-check-double text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Hoàn thành</p>
                <p class="text-2xl font-serif font-bold text-emerald-600 mt-1">{{ number_format($stats['total'] - $stats['pending'] - $stats['cancelled']) }}</p>
            </div>
        </div>
    </div>

    <!-- Order Status Tabs -->
    <div class="bg-white rounded-3xl p-2 shadow-sm border border-premium-border overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar pb-2" id="tabsScroll">
            <nav class="flex gap-2 min-w-max p-1">
                @php
                    $currentStatus = request('status', '');
                    $tabs = [
                        ['id' => '', 'label' => 'Tất cả đơn', 'icon' => 'fa-th-large'],
                        ['id' => 'pending', 'label' => 'Mới (Chờ duyệt)', 'icon' => 'fa-bell'],
                        ['id' => 'paid', 'label' => 'Đã thanh toán', 'icon' => 'fa-credit-card'],
                        ['id' => 'processing', 'label' => 'Đang xử lý', 'icon' => 'fa-spinner'],
                        ['id' => 'shipping', 'label' => 'Đang giao', 'icon' => 'fa-shipping-fast'],
                        ['id' => 'completed', 'label' => 'Đã hoàn tất', 'icon' => 'fa-check-double'],
                        ['id' => 'cancelled', 'label' => 'Đã hủy bỏ', 'icon' => 'fa-ban'],
                    ];
                @endphp

                @foreach($tabs as $tab)
                    <button type="button" 
                       onclick="filterByStatus('{{ $tab['id'] }}', this)"
                       data-status="{{ $tab['id'] }}"
                       class="order-tab flex items-center gap-3 px-6 py-3.5 rounded-2xl text-[10px] font-bold uppercase tracking-[0.15em] transition-all duration-300 whitespace-nowrap
                       {{ $currentStatus == $tab['id'] 
                          ? 'bg-premium-red text-premium-gold shadow-lg shadow-premium-red/20 active-tab' 
                          : 'text-gray-400 hover:text-premium-text hover:bg-gray-50' }}">
                        <i class="fas {{ $tab['icon'] }} {{ $tab['id'] == 'processing' ? 'fa-spin' : '' }}"></i>
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </nav>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
        <form id="filterForm" method="GET" class="flex flex-col lg:flex-row gap-4">
            <input type="hidden" name="status" id="filterStatus" value="{{ request('status') }}">
            <div class="flex-1 relative group">
                <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                    placeholder="Tìm theo Mã đơn, Tên khách hoặc SĐT khách hàng..."
                    class="w-full h-14 border border-gray-100 bg-gray-50 rounded-2xl pl-12 pr-4 focus:outline-none focus:border-premium-gold focus:bg-white transition-all text-sm font-medium">
                <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-premium-gold transition-colors"></i>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="h-14 px-8 bg-premium-red text-premium-gold rounded-2xl font-bold uppercase tracking-widest text-[10px] hover:bg-premium-redLight shadow-xl shadow-premium-red/10 transition-all flex items-center justify-center gap-2 whitespace-nowrap transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-search-plus"></i> Tìm kiếm nhanh
                </button>
            </div>
        </form>
    </div>

    <!-- Orders List -->
    <div class="bg-white rounded-3xl shadow-sm border border-premium-border overflow-hidden relative">
        <!-- Loading Overlay -->
        <div id="tableLoader" class="absolute inset-0 bg-white/60 backdrop-blur-[2px] z-50 flex items-center justify-center hidden">
            <div class="flex flex-col items-center">
                <div class="w-12 h-12 border-4 border-premium-gold/20 border-t-premium-red rounded-full animate-spin"></div>
                <p class="text-[10px] font-bold text-premium-red uppercase tracking-widest mt-4">Đang đồng bộ...</p>
            </div>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead class="bg-premium-cream/30">
                    <tr class="text-gray-400 text-[10px] uppercase font-bold tracking-[0.2em]">
                        <th class="px-6 py-5 border-b border-gray-50 sticky-left bg-premium-cream/30">Mã đơn hàng</th>
                        <th class="px-6 py-5 border-b border-gray-50">Khách hàng</th>
                        <th class="px-6 py-5 border-b border-gray-50">Thanh toán</th>
                        <th class="px-6 py-5 border-b border-gray-50">Ưu đãi</th>
                        <th class="px-6 py-5 border-b border-gray-50">Trạng thái</th>
                        <th class="px-6 py-5 border-b border-gray-50 text-right sticky-right bg-premium-cream/30">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="orderTableBody" class="divide-y divide-gray-50 text-sm">
                    @include('admin.orders.table')
                </tbody>
            </table>
        </div>

        <!-- Mobile View (Cards) -->
        <div id="orderCardsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 lg:hidden">
            @include('admin.orders.mobile_cards')
        </div>
        
        <div id="paginationContainer" class="p-6 border-t border-gray-50 bg-gray-50/30">
            {{ $orders->links() }}
        </div>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="detailModal" class="fixed inset-0 bg-black/60 z-[100] hidden backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl max-h-[90vh] flex flex-col transform transition-all scale-95 opacity-0" id="detailModalContent">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 flex-shrink-0">
            <div>
                <h2 class="text-xl font-serif font-bold text-premium-text">Chi tiết đơn hàng</h2>
                <p class="text-sm text-gray-500 mt-1" id="displayOrderCode">#ORDER_CODE</p>
            </div>
            <button onclick="closeDetailModal()"
                class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-gray-100 hover:text-gray-600 flex items-center justify-center transition-colors">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <div class="p-6 space-y-6 overflow-y-auto custom-scrollbar flex-1" id="detailBody">
            <!-- Dynamic Content -->
        </div>

        <div class="p-6 border-t border-gray-100 flex-shrink-0 flex justify-end bg-gray-50/30 rounded-b-2xl">
            <button onclick="closeDetailModal()" class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 font-bold uppercase tracking-widest text-[10px] transition-all">Đóng</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const detailModal = document.getElementById('detailModal');
    const detailModalContent = document.getElementById('detailModalContent');
    const detailBody = document.getElementById('detailBody');

    function closeDetailModal() {
        detailModalContent.classList.remove('scale-100', 'opacity-100');
        detailModalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
        }, 300);
    }

    async function viewOrderDetail(id) {
        try {
            const response = await fetch(`{{ url('Admin/orders') }}/${id}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.success) {
                const order = data.order;
                document.getElementById('displayOrderCode').textContent = '#' + (order.order_code || order.id);
                
                let items = order.items;
                if (typeof items === 'string') {
                    try { items = JSON.parse(items); } catch(e) { items = []; }
                }
                if (!Array.isArray(items)) items = [];
                
                const statusMap = {
                    'pending': { label: 'Chờ xác nhận', class: 'bg-yellow-100 text-yellow-800' },
                    'paid': { label: 'Đã thanh toán', class: 'bg-blue-100 text-blue-800' },
                    'processing': { label: 'Đang xử lý', class: 'bg-indigo-100 text-indigo-800' },
                    'shipping': { label: 'Đang giao', class: 'bg-purple-100 text-purple-800' },
                    'completed': { label: 'Hoàn thành', class: 'bg-green-100 text-green-800' },
                    'cancelled': { label: 'Đã hủy', class: 'bg-red-100 text-red-800' }
                };
                const paymentLabels = {
                    'cod': 'Thanh toán COD',
                    'balance': 'Số dư'
                };
                const s = statusMap[order.status] || statusMap['pending'];

                let itemsHtml = items.map(i => {
                    const imgs = i.image ? i.image.split('\n') : [];
                    const img = imgs.length > 0 ? imgs[0].trim() : '';
                    return `
                        <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                            <div class="w-14 h-14 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden border border-gray-200 flex items-center justify-center text-gray-400">
                                ${img ? `<img src="${img}" class="w-full h-full object-cover">` : `<i class="fas fa-box text-xl"></i>`}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-premium-text text-sm uppercase truncate font-serif">${i.name}</p>
                                <p class="text-[10px] text-gray-400 mt-0.5">${Number(i.price).toLocaleString()}đ x ${i.quantity}</p>
                            </div>
                            <div class="font-bold text-premium-red font-mono text-sm">${(i.price * i.quantity).toLocaleString()}đ</div>
                        </div>
                    `;
                }).join('');

                detailBody.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-premium-cream/50 rounded-xl p-4 border border-premium-gold/10">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Người mua</p>
                            <div class="space-y-1.5">
                                <p class="font-bold text-premium-text uppercase text-sm">${order.fullname}</p>
                                <p class="text-xs text-gray-500"><i class="fas fa-phone-alt mr-2 opacity-30 text-center w-4"></i>${order.phone}</p>
                                <p class="text-xs text-gray-500 leading-relaxed"><i class="fas fa-map-marker-alt mr-2 opacity-30 text-center w-4"></i>${order.address}</p>
                            </div>
                        </div>
                        <div class="bg-premium-cream/50 rounded-xl p-4 border border-premium-gold/10">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Đơn vận</p>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-gray-400">Hình thức:</span>
                                    <span class="font-bold text-premium-text uppercase text-[10px]">${paymentLabels[order.payment_method] || order.payment_method}</span>
                                </div>
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-gray-400">Trạng thái:</span>
                                    <span class="px-2 py-0.5 rounded font-bold uppercase text-[9px] ${s.class}">${s.label}</span>
                                </div>
                                <div class="flex justify-between items-center text-xs pt-1 border-t border-premium-gold/5">
                                    <span class="text-gray-400">Thời gian:</span>
                                    <span class="font-medium text-gray-600">${new Date(order.created_at).toLocaleString('vi-VN')}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    ${order.note ? `
                        <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-100 flex gap-3 text-xs">
                            <i class="fas fa-sticky-note text-yellow-500 mt-0.5"></i>
                            <div><span class="font-bold text-yellow-800 uppercase tracking-tighter mr-1">Ghi chú:</span> <span class="text-yellow-700">${order.note}</span></div>
                        </div>
                    ` : ''}

                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <i class="fas fa-box-open text-premium-red"></i> Sản phẩm đơn hàng (${items.length})
                        </p>
                        <div class="bg-white border border-gray-100 rounded-xl p-2">
                            ${itemsHtml || '<p class="text-center py-4 text-gray-400 italic font-serif">Trống</p>'}
                        </div>
                    </div>

                    ${order.coupon_code ? `
                        <div class="flex items-center justify-between pt-4 border-t border-dashed border-gray-100 mt-4 text-xs">
                            <span class="text-gray-500 uppercase tracking-widest text-[10px] font-bold">Mã giảm giá (${order.coupon_code})</span>
                            <span class="font-bold text-green-600 font-mono">-${Number(order.discount_amount).toLocaleString()}đ</span>
                        </div>
                    ` : ''}

                    <div class="flex items-center justify-between pt-4 border-t-2 border-dashed border-gray-100 mt-4">
                        <span class="font-bold text-premium-text uppercase tracking-widest text-[10px]">Tổng thanh toán</span>
                        <span class="font-bold text-2xl text-premium-red font-mono">${Number(order.total).toLocaleString()}đ</span>
                    </div>
                `;

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
                setTimeout(() => {
                    detailModalContent.classList.remove('scale-95', 'opacity-0');
                    detailModalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            }
        } catch(e) {
            console.error(e);
            Swal.fire('Lỗi', 'Không thể xem chi tiết', 'error');
        }
    }

    function updateOrderStatus(id, current) {
        Swal.fire({
            title: 'Cập nhật trạng thái',
            input: 'select',
            inputOptions: {
                'pending': 'Chờ xác nhận',
                'paid': 'Đã thanh toán',
                'processing': 'Đang xử lý',
                'shipping': 'Đang giao',
                'completed': 'Hoàn thành',
                'cancelled': 'Đã hủy'
            },
            inputValue: current,
            showCancelButton: true,
            confirmButtonText: 'Cập nhật',
            confirmButtonColor: '#4a0e12',
            cancelButtonText: 'Hủy'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`{{ url('Admin/orders') }}/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'PUT',
                            status: result.value
                        })
                    });
                    const data = await response.json();
                    if (data.success) {
                        Swal.fire('Thành công', data.message, 'success').then(() => window.location.reload());
                    }
                } catch(e) {
                    Swal.fire('Lỗi', 'Không thể cập nhật', 'error');
                }
            }
        });
    }

    async function confirmAndDeleteOrder(id, code) {
        const result = await Swal.fire({
            title: 'Xóa đơn hàng?',
            html: `Bạn có chắc muốn xóa đơn <b>${code}</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a0e12',
            confirmButtonText: 'Xác nhận xóa'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`{{ url('Admin/orders') }}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({ '_method': 'DELETE' })
                });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Đã xóa', data.message, 'success').then(() => filterByStatus(document.getElementById('filterStatus').value));
                }
            } catch(e) {
                Swal.fire('Lỗi', 'Không thể xóa', 'error');
            }
        }
    }

    // AJAX Filtering Logic
    const filterForm = document.getElementById('filterForm');
    const filterStatusInput = document.getElementById('filterStatus');
    const orderTableBody = document.getElementById('orderTableBody');
    const paginationContainer = document.getElementById('paginationContainer');
    const tableLoader = document.getElementById('tableLoader');

    async function filterByStatus(status, btn = null) {
        // Update active tab UI
        if (btn) {
            document.querySelectorAll('.order-tab').forEach(t => {
                t.classList.remove('bg-premium-red', 'text-premium-gold', 'shadow-lg', 'shadow-premium-red/20', 'active-tab');
                t.classList.add('text-gray-400', 'hover:text-premium-text', 'hover:bg-gray-50');
            });
            btn.classList.add('bg-premium-red', 'text-premium-gold', 'shadow-lg', 'shadow-premium-red/20', 'active-tab');
            btn.classList.remove('text-gray-400', 'hover:text-premium-text', 'hover:bg-gray-50');
            
            // Auto-scroll tab into view
            btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }

        filterStatusInput.value = status;
        await fetchOrders();
    }

    async function fetchOrders(page = 1) {
        tableLoader.classList.remove('hidden');
        
        const search = document.getElementById('searchInput').value;
        const status = filterStatusInput.value;
        
        const params = new URLSearchParams({
            page: page,
            search: search,
            status: status
        });

        // Update URL without reload
        const newUrl = `${window.location.pathname}?${params.toString()}`;
        window.history.pushState({ path: newUrl }, '', newUrl);

        try {
            const response = await fetch(newUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            
            orderTableBody.innerHTML = data.table;
            document.getElementById('orderCardsContainer').innerHTML = data.cards;
            paginationContainer.innerHTML = data.pagination;
            
            // Re-bind pagination clicks
            bindPagination();
            
        } catch (error) {
            console.error('Error fetching orders:', error);
        } finally {
            tableLoader.classList.add('hidden');
        }
    }

    function bindPagination() {
        paginationContainer.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = new URL(this.href);
                const page = url.searchParams.get('page');
                fetchOrders(page);
            });
        });
    }

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        fetchOrders(1);
    });

    // Initialize pagination binding on load
    document.addEventListener('DOMContentLoaded', () => {
        bindPagination();

        // Drag to scroll logic for tabs
        const scrollContainer = document.getElementById('tabsScroll');
        let isDown = false;
        let startX;
        let scrollLeft;

        scrollContainer.addEventListener('mousedown', (e) => {
            isDown = true;
            scrollContainer.classList.add('cursor-grabbing');
            startX = e.pageX - scrollContainer.offsetLeft;
            scrollLeft = scrollContainer.scrollLeft;
        });
        scrollContainer.addEventListener('mouseleave', () => {
            isDown = false;
            scrollContainer.classList.remove('cursor-grabbing');
        });
        scrollContainer.addEventListener('mouseup', () => {
            isDown = false;
            scrollContainer.classList.remove('cursor-grabbing');
        });
        scrollContainer.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - scrollContainer.offsetLeft;
            const walk = (x - startX) * 2;
            scrollContainer.scrollLeft = scrollLeft - walk;
        });
    });
</script>
@endsection

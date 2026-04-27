@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('styles')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endsection

@section('content')
<!-- Header -->
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-10">
    <div>
        <div class="flex items-center gap-3 mb-1">
            <span class="w-8 h-[2px] bg-premium-red"></span>
            <span class="text-[10px] font-bold text-premium-red uppercase tracking-[0.3em]">Hệ thống quản trị</span>
        </div>
        <h1 class="text-3xl lg:text-4xl font-serif font-bold text-premium-text">Dashboard</h1>
        <p class="text-gray-400 mt-1 italic">Chào mừng trở lại, <span class="text-premium-red font-bold font-mono">{{ auth()->user()->username }}</span>. Hôm nay bạn có một vài cập nhật mới.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" target="_blank"
            class="px-6 py-3 bg-white border border-premium-border text-premium-text rounded-xl font-bold hover:shadow-lg transition-all flex items-center justify-center gap-2 uppercase text-[10px] tracking-widest">
            <i class="fas fa-external-link-alt text-premium-gold"></i>Xem website
        </a>
    </div>
</header>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-users text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-indigo-500 bg-indigo-50 px-2 py-1 rounded-lg">Users</span>
        </div>
        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Tổng thành viên</p>
        <p class="text-3xl font-bold text-premium-text mt-1">{{ number_format($totalUsers) }}</p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <i class="fas fa-shopping-bag text-xl"></i>
            </div>
            @if($pendingOrdersCount > 0)
                <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg animate-pulse">{{ $pendingOrdersCount }} Chờ duyệt</span>
            @endif
        </div>
        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Đơn hàng mới</p>
        <p class="text-3xl font-bold text-premium-text mt-1">{{ number_format($totalOrders) }}</p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <i class="fas fa-gem text-xl"></i>
            </div>
            @if($lowStockCount > 0)
                <span class="text-[10px] font-bold text-red-500 bg-red-50 px-2 py-1 rounded-lg">Sắp hết hàng: {{ $lowStockCount }}</span>
            @endif
        </div>
        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Trung bình/Đơn</p>
        <p class="text-3xl font-bold text-premium-text mt-1">{{ number_format($avgOrderValue) }}đ</p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                <i class="fas fa-vault text-xl"></i>
            </div>
            <div class="flex flex-col items-end">
                 <span class="text-[10px] font-bold {{ $revenueChange >= 0 ? 'text-green-500 bg-green-50' : 'text-red-500 bg-red-50' }} px-2 py-1 rounded-lg">
                    {{ $revenueChange >= 0 ? '+' : '' }}{{ round($revenueChange, 1) }}%
                </span>
            </div>
        </div>
        <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Doanh thu tháng này</p>
        <p class="text-3xl font-bold text-premium-red mt-1">{{ number_format($currentMonthRevenue) }}đ</p>
    </div>
</div>

<!-- Overview Charts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    <div class="lg:col-span-2 space-y-6">
        <!-- Main Revenue Chart -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-serif font-bold text-premium-text uppercase tracking-tight">Doanh thu 15 ngày qua</h3>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] mt-1">Biến động doanh thu hàng ngày</p>
                </div>
                <div class="px-4 py-1.5 bg-rose-50 text-rose-600 rounded-full text-[10px] font-bold uppercase tracking-widest border border-rose-100">
                    Daily Trend
                </div>
            </div>
            <div id="revenueChart" class="min-h-[300px]"></div>
        </div>

        <!-- Monthly Revenue Comparison -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-serif font-bold text-premium-text uppercase tracking-tight">Doanh thu theo tháng</h3>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] mt-1">So sánh hiệu quả kinh doanh 6 tháng</p>
                </div>
                <i class="fas fa-chart-bar text-premium-gold"></i>
            </div>
            <div id="monthlyChart" class="min-h-[250px]"></div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Order Status Distribution -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
            <div class="mb-6">
                <h3 class="text-lg font-serif font-bold text-premium-text uppercase tracking-tight">Trạng thái đơn hàng</h3>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] mt-1">Phân bổ theo quy trình</p>
            </div>
            <div id="statusChart" class="flex items-center justify-center"></div>
        </div>

        <!-- Payment Method Distribution -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border">
            <div class="mb-6">
                <h3 class="text-lg font-serif font-bold text-premium-text uppercase tracking-tight">Phương thức thanh toán</h3>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] mt-1">Phân bổ hình thức thanh toán</p>
            </div>
            <div id="paymentChart" class="flex items-center justify-center"></div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-3xl p-6 shadow-sm border border-premium-border mb-10 overflow-hidden relative group">
    <div class="absolute top-0 right-0 w-32 h-32 bg-premium-gold/5 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-150 duration-700"></div>
    <h3 class="text-lg font-serif font-bold text-premium-text mb-6 relative uppercase tracking-tight">Lối tắt quản lý</h3>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 relative">
        <a href="{{ route('admin.products.create') }}"
            class="flex flex-col items-center gap-3 p-5 rounded-2xl bg-premium-cream/50 hover:bg-premium-red hover:text-white transition-all duration-300 transform hover:-translate-y-1 group">
            <div class="w-12 h-12 rounded-xl bg-premium-red/10 flex items-center justify-center text-premium-red group-hover:bg-white/20 group-hover:text-white transition-colors">
                <i class="fas fa-plus"></i>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest">Thêm SP</span>
        </a>
        <a href="{{ route('admin.categories.index') }}"
            class="flex flex-col items-center gap-3 p-5 rounded-2xl bg-premium-cream/50 hover:bg-premium-gold hover:text-white transition-all duration-300 transform hover:-translate-y-1 group">
            <div class="w-12 h-12 rounded-xl bg-premium-gold/20 flex items-center justify-center text-premium-gold group-hover:bg-white/20 group-hover:text-white transition-colors">
                <i class="fas fa-folder-tree"></i>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest">Danh mục</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
            class="flex flex-col items-center gap-3 p-5 rounded-2xl bg-premium-cream/50 hover:bg-amber-500 hover:text-white transition-all duration-300 transform hover:-translate-y-1 group">
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                <i class="fas fa-spinner"></i>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest">Đơn chờ</span>
        </a>
        <a href="{{ route('admin.users.index') }}"
            class="flex flex-col items-center gap-3 p-5 rounded-2xl bg-premium-cream/50 hover:bg-indigo-500 hover:text-white transition-all duration-300 transform hover:-translate-y-1 group">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                <i class="fas fa-user-plus"></i>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest">User mới</span>
        </a>
        <a href="{{ route('admin.settings.index') }}"
            class="flex flex-col items-center gap-3 p-5 rounded-2xl bg-premium-cream/50 hover:bg-slate-700 hover:text-white transition-all duration-300 transform hover:-translate-y-1 group">
            <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                <i class="fas fa-cogs"></i>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest">Cài đặt</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-sm border border-premium-border overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-premium-border">
            <h3 class="text-lg font-serif font-bold text-premium-text">Đơn hàng gần đây</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-premium-red hover:underline text-sm font-bold uppercase tracking-widest">Xem tất cả →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse border-separate border-spacing-0">
                <thead class="bg-premium-cream">
                    <tr class="text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Mã đơn</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Khách hàng</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Tổng tiền</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($recentOrders as $order)
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-blue-100 text-blue-800',
                                'processing' => 'bg-indigo-100 text-indigo-800',
                                'shipping' => 'bg-purple-100 text-purple-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];
                            $statusLabels = [
                                'pending' => 'Chờ xử lý',
                                'paid' => 'Đã thanh toán',
                                'processing' => 'Đang xử lý',
                                'shipping' => 'Đang giao',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy',
                            ];
                            $status = $order->status ?? 'pending';
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors group relative">
                            <td class="px-6 py-4">
                                <span class="font-bold text-premium-red">{{ $order->order_code ?? '#' . $order->id }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $order->fullname }}
                            </td>
                            <td class="px-6 py-4 font-bold text-premium-text">
                                {{ number_format($order->total) }}đ
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $statusColors[$status] ?? $statusColors['pending'] }}">
                                    {{ $statusLabels[$status] ?? 'Chờ xử lý' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-400">Chưa có đơn hàng nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Users & Best Sellers -->
    <div class="space-y-6">
        <!-- Best Sellers -->
        <div class="bg-white rounded-2xl shadow-sm border border-premium-border overflow-hidden">
            <div class="p-6 border-b border-premium-border">
                <h3 class="text-lg font-serif font-bold text-premium-text uppercase tracking-tight">Sản phẩm bán chạy</h3>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($bestSellers as $id => $item)
                    <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 overflow-hidden flex-shrink-0">
                                <img src="{{ $item['image'] ?? 'https://placehold.co/100' }}" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-premium-text truncate text-xs uppercase tracking-tighter">{{ $item['name'] }}</p>
                                <p class="text-[10px] text-gray-400 mt-1">Đã bán: <span class="font-bold text-premium-red">{{ number_format($item['qty']) }}</span></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-premium-text">{{ number_format($item['total']) }}đ</p>
                            <div class="w-24 h-1.5 bg-gray-100 rounded-full mt-2 overflow-hidden">
                                @php $maxQty = count($bestSellers) > 0 ? max(array_column($bestSellers, 'qty')) : 1; @endphp
                                <div class="h-full bg-premium-gold" style="width: {{ ($item['qty'] / $maxQty) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">Chưa có dữ liệu bán hàng</div>
                @endforelse
            </div>
        </div>

        <!-- Top Customers -->
        <div class="bg-white rounded-2xl shadow-sm border border-premium-border overflow-hidden">
            <div class="p-6 border-b border-premium-border">
                <h3 class="text-lg font-serif font-bold text-premium-text uppercase tracking-tight">Khách hàng tiêu biểu</h3>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($topCustomers as $customer)
                    <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr($customer->user->username ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-premium-text">{{ $customer->user->username ?? 'Unknown' }}</p>
                                <p class="text-[9px] text-gray-400 italic">{{ $customer->order_count }} đơn hàng</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold text-premium-red">{{ number_format($customer->total_spend) }}đ</p>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">Chưa có dữ liệu khách hàng</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Revenue Chart
    const revenueOptions = {
        series: [{
            name: 'Doanh thu',
            data: @json($revenueData)
        }],
        chart: {
            height: 300,
            type: 'area',
            toolbar: { show: false },
            zoom: { enabled: false },
            fontFamily: 'Inter, sans-serif'
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3, colors: ['#4a0e12'] },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [20, 100],
                colorStops: [
                    { offset: 0, color: '#4a0e12', opacity: 0.4 },
                    { offset: 100, color: '#4a0e12', opacity: 0 }
                ]
            }
        },
        xaxis: {
            categories: @json($revenueLabels),
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: '#9ca3af', fontSize: '10px', fontWeight: 600 } }
        },
        yaxis: {
            labels: { 
                formatter: function (val) { return val.toLocaleString() + 'đ' },
                style: { colors: '#9ca3af', fontSize: '10px', fontWeight: 600 }
            }
        },
        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
        tooltip: {
            theme: 'light',
            y: { formatter: function (val) { return val.toLocaleString() + 'đ' } }
        }
    };

    const revenueChart = new ApexCharts(document.querySelector("#revenueChart"), revenueOptions);
    revenueChart.render();

    // Status Chart
    const statusData = @json($statusCounts);
    const statusLabels = {
        'pending': 'Chờ xác nhận',
        'paid': 'Đã thanh toán',
        'processing': 'Đang xử lý',
        'shipping': 'Đang giao',
        'completed': 'Hoàn thành',
        'cancelled': 'Đã hủy'
    };

    const statusOptions = {
        series: Object.values(statusData),
        labels: Object.keys(statusData).map(k => statusLabels[k] || k),
        chart: { type: 'donut', height: 250, fontFamily: 'Inter, sans-serif' },
        colors: ['#f59e0b', '#3b82f6', '#6366f1', '#a855f7', '#10b981', '#ef4444'],
        legend: { position: 'bottom', fontSize: '10px', fontWeight: 600 },
        dataLabels: { enabled: false },
        plotOptions: { pie: { donut: { size: '75%', labels: { show: true, total: { show: true, label: 'ĐƠN HÀNG', fontSize: '10px', fontWeight: 600, color: '#9ca3af' } } } } }
    };
    new ApexCharts(document.querySelector("#statusChart"), statusOptions).render();

    // Payment Chart
    const paymentData = @json($paymentMethodCounts);
    const paymentLabels = {
        'cod': 'COD',
        'wallet': 'Số dư',
        'bank_transfer': 'Chuyển khoản'
    };
    const paymentOptions = {
        series: Object.values(paymentData),
        labels: Object.keys(paymentData).map(k => paymentLabels[k] || k),
        chart: { type: 'donut', height: 250, fontFamily: 'Inter, sans-serif' },
        colors: ['#14b8a6', '#6366f1', '#ec4899'],
        legend: { position: 'bottom', fontSize: '10px', fontWeight: 600 },
        dataLabels: { enabled: false },
        plotOptions: { pie: { donut: { size: '75%', labels: { show: true, total: { show: true, label: 'THANH TOÁN', fontSize: '10px', fontWeight: 600, color: '#9ca3af' } } } } }
    };
    new ApexCharts(document.querySelector("#paymentChart"), paymentOptions).render();

    // Monthly Chart
    const monthlyOptions = {
        series: [{
            name: 'Doanh thu',
            data: @json($monthlyRevenueData)
        }],
        chart: {
            height: 250,
            type: 'bar',
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif'
        },
        plotOptions: {
            bar: { borderRadius: 10, columnWidth: '50%', distributed: true }
        },
        colors: ['#4a0e12', '#d4af37', '#4a0e12', '#d4af37', '#4a0e12', '#d4af37'],
        dataLabels: { enabled: false },
        xaxis: {
            categories: @json($monthlyRevenueLabels),
            labels: { style: { fontSize: '10px', fontWeight: 600 } }
        },
        yaxis: {
            labels: { formatter: function (val) { return val.toLocaleString() + 'đ' }, style: { fontSize: '10px' } }
        },
        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 }
    };
    new ApexCharts(document.querySelector("#monthlyChart"), monthlyOptions).render();
</script>
@endsection

@extends('layouts.app')

@section('title', request('q') ? 'Kết quả tìm kiếm: ' . request('q') : 'Tìm kiếm sản phẩm')

@section('content')
<main class="flex-1 py-8 md:py-12">
    <div class="container mx-auto px-4 md:px-6">

        <!-- Search Header -->
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-serif font-bold text-premium-text mb-2">
                @if(request('q'))
                    Kết quả tìm kiếm cho "<span class="text-premium-red">
                        {{ request('q') }}
                    </span>"
                @else
                    Tìm kiếm & Lọc sản phẩm
                @endif
            </h1>
            <p class="text-gray-500">Tìm thấy <strong>
                    {{ number_format($products->total()) }}
                </strong> sản phẩm</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-72 flex-shrink-0">
                <form action="{{ route('search') }}" method="GET"
                    class="bg-white rounded-2xl shadow-sm border border-premium-border p-6 space-y-6 sticky top-24">
                    <h3 class="font-serif font-bold text-lg text-premium-text border-b border-gray-100 pb-3">
                        <i class="fas fa-filter text-premium-gold mr-2"></i>Bộ lọc
                    </h3>

                    <!-- Search Input -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Từ khóa</label>
                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}"
                                placeholder="Nhập tên sản phẩm..."
                                class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:border-premium-gold focus:ring-1 focus:ring-premium-gold transition-all">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Danh mục</label>
                        <select name="category"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-premium-gold cursor-pointer bg-white">
                            <option value="0">Tất cả danh mục</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Khoảng giá (VNĐ)</label>
                        <div class="flex gap-2">
                            <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Từ"
                                class="w-1/2 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-premium-gold text-sm">
                            <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Đến"
                                class="w-1/2 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-premium-gold text-sm">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Sắp xếp</label>
                        <select name="sort"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-premium-gold cursor-pointer bg-white">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp → cao
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao → thấp
                            </option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full py-3 bg-premium-red text-premium-gold rounded-xl font-bold hover:bg-premium-redLight shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                        <i class="fas fa-search mr-2"></i>Tìm kiếm
                    </button>

                    @if (request('q') || request('category') || request('price_min') || request('price_max'))
                        <a href="{{ route('search') }}"
                            class="block text-center text-sm text-gray-500 hover:text-premium-red transition-colors">
                            <i class="fas fa-undo mr-1"></i>Xóa bộ lọc
                        </a>
                    @endif
                </form>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                @if ($products->isEmpty())
                    <div class="bg-white rounded-2xl shadow-sm border border-premium-border p-12 text-center">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-search text-gray-300 text-3xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-700 mb-2">Không tìm thấy sản phẩm</h3>
                        <p class="text-gray-500 text-sm">Hãy thử thay đổi từ khóa hoặc bộ lọc khác</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                        @foreach ($products as $p)
                            <x-product-card :product="$p" />
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</main>
@endsection

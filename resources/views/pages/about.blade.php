@extends('layouts.app')

@section('title', 'Về chúng tôi - ' . ($settings->site_name ?? 'TOTA'))

@section('content')
<main class="bg-premium-cream min-h-screen">
    <!-- Hero Section -->
    <div class="relative py-20 lg:py-32 overflow-hidden">
        <div class="absolute inset-0 bg-premium-red">
            <div class="absolute inset-0 bg-[url('/assets/pattern.png')] opacity-10 mix-blend-overlay"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-premium-gold rounded-full blur-[150px] opacity-30"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-premium-gold rounded-full blur-[150px] opacity-30"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="text-premium-gold font-sans uppercase tracking-[0.3em] text-sm md:text-base mb-4 block">Về Chúng Tôi</span>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-serif font-bold text-premium-gold mb-8">
                Tinh Hoa Quà Tết <br class="hidden md:block" />
                <span class="text-white">Việt Nam</span>
            </h1>
            <p class="text-white/80 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed font-light">
                TOTA Gifts Collection là nơi lưu giữ và lan tỏa nét đẹp văn hóa truyền thống thông qua những hộp quà Tết tinh tế, sang trọng và đầy ý nghĩa.
            </p>
        </div>
    </div>

    <!-- Our Story -->
    <section class="py-16 lg:py-24">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="relative group">
                    <div class="absolute inset-0 bg-premium-gold/20 transform translate-x-4 translate-y-4 rounded-2xl transition-transform group-hover:translate-x-6 group-hover:translate-y-6 duration-500"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl aspect-[4/3] bg-gray-100">
                        <img src="https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/2024_2_1_638423931160150633_tet-nguyen-tieu-la-gi.jpg?q=80&w=1000&auto=format&fit=crop" alt="Câu chuyện TOTA" class="w-full h-full object-cover transform scale-100 group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="relative">
                        <h2 class="text-3xl lg:text-5xl font-serif font-bold text-premium-text mb-4">Câu Chuyện <br><span class="text-premium-red">Khởi Nguồn</span></h2>
                        <div class="w-20 h-1 bg-premium-gold rounded-full"></div>
                    </div>

                    <div class="space-y-6 text-gray-600 leading-loose text-justify">
                        <p>
                            Khởi nguồn từ niềm đam mê sâu sắc với văn hóa Tết cổ truyền, TOTA được thành lập với sứ mệnh nâng tầm quà Tết Việt. Chúng tôi tin rằng, mỗi món quà trao đi không chỉ là vật phẩm, mà còn là tâm ý, là lời chúc bình an và thịnh vượng gửi đến người nhận.
                        </p>
                        <p>
                            Tại TOTA, chúng tôi tỉ mỉ trong từng khâu lựa chọn nguyên liệu, từ những hạt điều, hạt sen thơm ngon nhất cho đến những chai rượu vang thượng hạng. Tất cả được gói ghém cẩn thận trong những chiếc hộp thiết kế độc quyền, kết hợp hài hòa giữa họa tiết truyền thống và phong cách hiện đại.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-6 pt-4 border-t border-premium-gold/10">
                        <div class="text-center">
                            <span class="block text-3xl lg:text-4xl font-serif font-bold text-premium-gold mb-1">5+</span>
                            <span class="text-xs uppercase tracking-wider text-gray-500">Năm Kinh Nghiệm</span>
                        </div>
                        <div class="text-center">
                            <span class="block text-3xl lg:text-4xl font-serif font-bold text-premium-gold mb-1">10k+</span>
                            <span class="text-xs uppercase tracking-wider text-gray-500">Khách Hàng</span>
                        </div>
                        <div class="text-center">
                            <span class="block text-3xl lg:text-4xl font-serif font-bold text-premium-gold mb-1">100%</span>
                            <span class="text-xs uppercase tracking-wider text-gray-500">Hài Lòng</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-16 lg:py-24 bg-white relative">
        <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-premium-gold/30 to-transparent"></div>
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-premium-red font-bold text-sm uppercase tracking-widest mb-3 block">Giá Trị Cốt Lõi</span>
                <h2 class="text-3xl lg:text-4xl font-serif font-bold text-premium-text mb-6">Tại Sao Chọn TOTA?</h2>
                <p class="text-gray-500">Chúng tôi cam kết mang đến những sản phẩm chất lượng nhất với dịch vụ tận tâm nhất.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group p-8 rounded-2xl bg-premium-cream/30 hover:bg-white border border-transparent hover:border-premium-gold/20 transition-all duration-300 hover:shadow-xl text-center">
                    <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-full flex items-center justify-center shadow-md group-hover:scale-110 transition-transform text-premium-gold">
                        <i class="fa-solid fa-circle-check text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-premium-text mb-4">Chất Lượng Thượng Hạng</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Nguồn nguyên liệu được tuyển chọn khắt khe, đảm bảo vệ sinh an toàn thực phẩm và hương vị tuyệt hảo nhất.</p>
                </div>

                <div class="group p-8 rounded-2xl bg-premium-cream/30 hover:bg-white border border-transparent hover:border-premium-gold/20 transition-all duration-300 hover:shadow-xl text-center">
                    <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-full flex items-center justify-center shadow-md group-hover:scale-110 transition-transform text-premium-gold">
                        <i class="fa-solid fa-pen-nib text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-premium-text mb-4">Thiết Kế Độc Bản</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Mẫu mã bao bì sang trọng, tinh tế, mang đậm dấu ấn nghệ thuật và văn hóa Á Đông.</p>
                </div>

                <div class="group p-8 rounded-2xl bg-premium-cream/30 hover:bg-white border border-transparent hover:border-premium-gold/20 transition-all duration-300 hover:shadow-xl text-center">
                    <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-full flex items-center justify-center shadow-md group-hover:scale-110 transition-transform text-premium-gold">
                        <i class="fa-solid fa-hand-holding-heart text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-premium-text mb-4">Dịch Vụ Tận Tâm</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Đội ngũ tư vấn chuyên nghiệp, hỗ trợ in logo doanh nghiệp và giao hàng nhanh chóng trên toàn quốc.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Founders Quote -->
    <section class="py-20 bg-premium-red text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <i class="fa-solid fa-quote-left text-4xl text-premium-gold mb-6 opacity-80"></i>
            <blockquote class="text-2xl md:text-3xl font-serif leading-relaxed max-w-4xl mx-auto italic mb-8">
                "Món quà không chỉ nằm ở giá trị vật chất, mà còn là sứ giả kết nối những tâm hồn, là lời triân sâu sắc nhất gửi đến gia đình, đối tác và bằng hữu."
            </blockquote>
            <cite class="not-italic font-bold text-premium-gold tracking-widest text-sm uppercase">- CEO TOTA Gifts -</cite>
        </div>
    </section>
</main>
@endsection

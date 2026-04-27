@extends('layouts.app')

@section('title', 'Dịch vụ doanh nghiệp - ' . ($settings->site_name ?? 'TOTA'))

@section('styles')
<style>
    .font-serif-art { font-family: 'Playfair Display', serif; }
    .reveal-text {
        background-size: 200% auto;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 5s linear infinite;
        background-image: linear-gradient(to right, #D4AF37, #F4E1C1, #D4AF37);
    }
    @keyframes shine { to { background-position: 200% center; } }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
</style>
@endsection

@section('content')
<main class="bg-[#FCFAF8] min-h-screen overflow-x-hidden">
    <!-- SECTION 1: HERO -->
    <section class="relative min-h-[90vh] flex flex-col justify-center overflow-hidden bg-[#2C0A0D]">
        <div class="absolute inset-0 z-0">
             <img src="https://images.unsplash.com/photo-1616035889772-50604c783e74?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover opacity-30 mix-blend-overlay filter blur-sm scale-110" alt="Tet Texture">
             <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-[#2C0A0D]"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 text-center lg:text-left pt-20 lg:pt-0">
                <div class="inline-flex items-center gap-4 mb-6">
                    <span class="h-[1px] w-12 bg-[#D4AF37]"></span>
                    <span class="text-[#D4AF37] uppercase tracking-[0.3em] text-xs font-medium">Doanh Nghiệp & Đối Tác</span>
                </div>
                
                <h1 class="font-serif text-5xl md:text-7xl xl:text-8xl text-white leading-[1.1] mb-8">
                    Nghệ Thuật <br>
                    <span class="italic reveal-text">Trao Gửi Tâm Giao</span>
                </h1>
                
                <p class="text-white/80 font-light text-lg md:text-xl max-w-xl leading-relaxed mb-10 mx-auto lg:mx-0">
                    Bộ sưu tập quà Tết 2025 kết tinh từ di sản văn hóa Việt và ngôn ngữ thiết kế đương đại, nâng tầm vị thế doanh nghiệp.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center lg:justify-start">
                    <a href="#collection" class="group relative px-8 py-4 bg-premium-red overflow-hidden rounded-sm transition-all shadow-[0_10px_30px_rgba(139,35,35,0.3)] text-white font-bold uppercase tracking-wider text-sm flex items-center gap-3">
                        Xem Bộ Sưu Tập <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            
            <div class="hidden lg:block lg:col-span-5 relative">
                <div class="relative w-full aspect-[3/4] rounded-t-[200px] overflow-hidden border border-white/10 shadow-2xl animate-float">
                     <img src="https://nhatdangphamvi.com/wwwroot/resources/img/product/9-2025/Ng%C5%A9%20h%C3%A0nh%204.jpg?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover backdrop-sepia" alt="Hero Gift">
                     <div class="absolute bottom-8 right-8 bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-lg max-w-[200px]">
                         <p class="font-serif text-[#D4AF37] text-2xl italic">"Tinh tế"</p>
                         <p class="text-white/80 text-xs mt-2">Trong từng đường nét thiết kế.</p>
                     </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: INTRO -->
    <section class="py-24 bg-[#FCFAF8] relative">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="relative order-2 md:order-1">
                    <div class="grid grid-cols-2 gap-4">
                        <img src="https://images.unsplash.com/photo-1512909006721-3d6018887383?q=80&w=800&auto=format&fit=crop" class="w-full h-64 object-cover rounded-tl-[80px] shadow-lg mt-12">
                        <img src="https://images.unsplash.com/photo-1607083206968-13611e3d76db?q=80&w=800&auto=format&fit=crop" class="w-full h-64 object-cover rounded-br-[80px] shadow-lg">
                    </div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 border border-premium-red rounded-full flex items-center justify-center bg-[#FCFAF8] z-10 shadow-xl">
                        <div class="text-center">
                            <span class="block text-4xl font-serif font-bold text-premium-red">10+</span>
                            <span class="text-xs uppercase tracking-widest text-gray-500">Năm Kinh Nghiệm</span>
                        </div>
                    </div>
                </div>
                
                <div class="order-1 md:order-2">
                    <h2 class="font-serif text-4xl md:text-5xl text-premium-text mb-6 leading-tight">
                        Không Chỉ Là Quà Tặng <br>
                        <span class="text-premium-red italic">Là Thương Hiệu</span>
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6 font-light">
                        Chúng tôi hiểu rằng, mỗi món quà doanh nghiệp gửi đi là một đại sứ thương hiệu. Quy trình sáng tạo bắt đầu từ việc thấu hiểu câu chuyện của bạn.
                    </p>
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-premium-gold"></i> Thiết kế bao bì độc quyền theo nhận diện thương hiệu.</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-premium-gold"></i> Khắc logo kim loại sang trọng, nâng tầm đẳng cấp.</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-premium-gold"></i> Sản phẩm tuyển chọn: Rượu vang, Yến sào, Hạt dinh dưỡng.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

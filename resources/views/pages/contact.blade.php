@extends('layouts.app')

@section('title', 'Liên hệ - ' . ($settings->site_name ?? 'TOTA'))

@section('styles')
<style>
    .font-playfair { font-family: 'Playfair Display', serif; }
    .text-stroke-gold { -webkit-text-stroke: 1px rgba(212, 175, 55, 0.3); color: transparent; }
    .bg-pattern { background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23d4af37' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
    .map-gold { filter: sepia(50%) contrast(110%) brightness(90%); }
</style>
@endsection

@section('content')
<main class="bg-premium-red min-h-screen font-sans overflow-hidden">
    <!-- SECTION 1: HERO -->
    <section class="relative min-h-[500px] flex items-center justify-center py-20">
        <div class="absolute inset-0 bg-pattern opacity-50"></div>
        <div class="absolute w-[500px] h-[500px] rounded-full bg-premium-gold filter blur-[150px] opacity-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></div>

        <div class="relative z-10 text-center">
            <span class="block text-premium-gold text-sm md:text-base tracking-[0.5em] uppercase mb-4">Contact Us</span>
            <h1 class="font-playfair text-6xl md:text-8xl lg:text-9xl font-bold text-white mb-6 relative">
                <span class="relative z-10">Liên Hệ</span>
                <span class="absolute top-1 left-1 md:top-2 md:left-2 text-stroke-gold z-0 select-none opacity-50">Liên Hệ</span>
            </h1>
            <p class="text-white/60 font-light max-w-xl mx-auto leading-relaxed text-sm md:text-lg">
                Nơi tôn vinh giá trị quà tặng Việt. Chúng tôi lắng nghe để thấu hiểu và phục vụ bạn tốt hơn mỗi ngày.
            </p>
        </div>

        <div class="absolute bottom-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-premium-gold/30 to-transparent"></div>
    </section>

    <!-- SECTION 2: FORM & INFO -->
    <section class="relative z-20 pb-24 px-4">
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-0 lg:gap-8">
                <!-- LEFT: CONTACT CARDS -->
                <div class="lg:w-1/3 space-y-4 lg:space-y-8 mb-8 lg:mb-0">
                    <div class="group relative bg-[#3C1216] border border-premium-gold/20 p-8 hover:border-premium-gold transition-all duration-500 overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-premium-gold/5 text-9xl font-playfair leading-none select-none">01</div>
                        <h3 class="font-playfair text-2xl text-white mb-2">Showroom</h3>
                        <p class="text-premium-gold text-xs uppercase tracking-wider mb-6">Trải nghiệm sản phẩm</p>
                        <p class="text-white/70 font-light leading-relaxed">{{ $settings->site_address ?? '' }}</p>
                        <div class="mt-6 w-8 h-px bg-premium-gold group-hover:w-full transition-all duration-700"></div>
                    </div>

                    <div class="group relative bg-[#3C1216] border border-premium-gold/20 p-8 hover:border-premium-gold transition-all duration-500 overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-premium-gold/5 text-9xl font-playfair leading-none select-none">02</div>
                        <h3 class="font-playfair text-2xl text-white mb-2">Private Line</h3>
                        <p class="text-premium-gold text-xs uppercase tracking-wider mb-6">Tư vấn 24/7</p>
                        <p class="text-white lg:text-3xl text-2xl font-light">{{ $settings->site_phone ?? '' }}</p>
                        <div class="mt-6 w-8 h-px bg-premium-gold group-hover:w-full transition-all duration-700"></div>
                    </div>

                    <div class="group relative bg-[#3C1216] border border-premium-gold/20 p-8 hover:border-premium-gold transition-all duration-500 overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-premium-gold/5 text-9xl font-playfair leading-none select-none">03</div>
                        <h3 class="font-playfair text-2xl text-white mb-2">Email</h3>
                        <p class="text-premium-gold text-xs uppercase tracking-wider mb-6">Liên hệ hợp tác</p>
                        <a href="mailto:{{ $settings->site_email_contact ?? '' }}" class="text-white/70 hover:text-white transition-colors">{{ $settings->site_email_contact ?? '' }}</a>
                        <div class="mt-6 w-8 h-px bg-premium-gold group-hover:w-full transition-all duration-700"></div>
                    </div>
                </div>

                <!-- RIGHT: THE FORM -->
                <div class="lg:w-2/3 relative">
                    <div class="absolute -inset-1 border border-premium-gold opacity-30"></div>
                    <div class="relative bg-white h-full p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                        <div class="mb-10">
                            <h2 class="font-playfair text-4xl text-premium-text mb-4">Gửi Lời Nhắn</h2>
                            <p class="text-gray-500 font-light">Hãy để lại thông tin, chuyên viên của chúng tôi sẽ liên hệ lại trong thời gian sớm nhất.</p>
                        </div>

                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-8">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="relative group">
                                    <input type="text" name="name" required class="w-full border-b border-gray-300 py-3 text-premium-text text-lg focus:outline-none focus:border-premium-red transition-colors bg-transparent placeholder-transparent peer" id="name" placeholder="Name">
                                    <label for="name" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-xs peer-focus:text-premium-red">Họ tên quý khách</label>
                                </div>
                                <div class="relative group">
                                    <input type="tel" name="phone" required class="w-full border-b border-gray-300 py-3 text-premium-text text-lg focus:outline-none focus:border-premium-red transition-colors bg-transparent placeholder-transparent peer" id="phone" placeholder="Phone">
                                    <label for="phone" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-xs peer-focus:text-premium-red">Số điện thoại</label>
                                </div>
                            </div>

                            <div class="relative group">
                                <input type="email" name="email" required class="w-full border-b border-gray-300 py-3 text-premium-text text-lg focus:outline-none focus:border-premium-red transition-colors bg-transparent placeholder-transparent peer" id="email" placeholder="Email">
                                <label for="email" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-xs peer-focus:text-premium-red">Email liên hệ</label>
                            </div>

                            <div class="relative group">
                                <textarea name="message" rows="3" class="w-full border-b border-gray-300 py-3 text-premium-text text-lg focus:outline-none focus:border-premium-red transition-colors bg-transparent placeholder-transparent peer resize-none" id="message" placeholder="Message"></textarea>
                                <label for="message" class="absolute left-0 -top-3.5 text-xs text-gray-400 transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3 peer-focus:-top-3.5 peer-focus:text-xs peer-focus:text-premium-red">Nội dung cần hỗ trợ</label>
                            </div>

                            @if($settings->turnstile_enabled)
                                <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                            @endif

                            <div class="flex items-center justify-between pt-6">
                                <span class="text-xs text-gray-400 italic font-serif hidden md:block">"Trao thành ý, gặt thành công"</span>
                                <button type="submit" class="px-10 py-4 bg-premium-red text-premium-gold font-bold uppercase tracking-widest hover:opacity-90 transition-all shadow-[5px_5px_0px_0px_#d4af37]">
                                    Gửi Yêu Cầu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: MAP -->
    <section class="h-[400px] w-full relative overflow-hidden border-t border-premium-gold/30">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3834.1214070741835!2d108.24093447389232!3d16.059188484618844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3142177ed575157d%3A0xa54585cda5d67ac7!2zOTkgVMO0IEhp4bq_biBUaMOgbmgsIEFuIEjhuqNpLCBTxqFuIFRyw6AsIMSQw6AgTuG6tW5nIDU1MDAwMCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1767280114356!5m2!1svi!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" class="w-full h-full map-gold"></iframe>
    </section>
</main>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelector('form[action="{{ route('contact.submit') }}"]').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const btn = form.querySelector('button[type="submit"]');
        const originalText = btn.innerText;
        
        btn.disabled = true;
        btn.innerText = 'Đang gửi...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: 'Gửi lời nhắn thành công! Chúng tôi sẽ liên hệ lại sớm nhất.',
                    timer: 3000,
                    showConfirmButton: false
                });
                form.reset();
                if (typeof turnstile !== 'undefined') {
                    turnstile.reset();
                }
            } else {
                let errorMsg = data.message || 'Có lỗi xảy ra, vui lòng thử lại.';
                if (data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('<br>');
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    html: errorMsg
                });
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không thể gửi tin nhắn lúc này. Vui lòng thử lại sau.'
            });
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerText = originalText;
        });
    });
</script>
@endsection

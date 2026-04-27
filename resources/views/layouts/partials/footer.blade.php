<footer class="bg-premium-red text-premium-cream border-t border-premium-gold/10 relative overflow-hidden">
    <div class="absolute -left-20 -bottom-20 w-96 h-96 bg-premium-redLight rounded-full blur-[100px] opacity-20 pointer-events-none"></div>
    <div class="container mx-auto px-4 md:px-6 py-10 lg:py-16 relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 text-left">
            <div class="col-span-2 lg:col-span-1 space-y-6 flex flex-col items-start">
                <a href="{{ route('home') }}" class="group">
                    @if(!empty($settings->site_logo))
                        <img src="{{ str_starts_with($settings->site_logo, 'http') ? $settings->site_logo : asset($settings->site_logo) }}" alt="{{ $settings->site_brand ?? 'TOTA' }}" class="h-12 w-auto object-contain opacity-90 group-hover:opacity-100 transition-all">
                    @else
                        <span class="text-3xl lg:text-4xl font-serif font-bold text-premium-gold tracking-wider">{{ $settings->site_brand ?? 'TOTA' }}</span>
                    @endif
                </a>
                <p class="text-sm leading-relaxed text-premium-cream/70 max-w-sm">{{ $settings->site_des ?? '' }}</p>
                <div class="flex space-x-4">
                    @if(!empty($settings->site_facebook))
                        <a href="{{ $settings->site_facebook }}" target="_blank" class="w-10 h-10 rounded-full border border-premium-gold/30 flex items-center justify-center text-premium-gold hover:bg-premium-gold hover:text-premium-red transition-all" title="Facebook">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                    @endif
                    @if(!empty($settings->site_instagram))
                        <a href="{{ $settings->site_instagram }}" target="_blank" class="w-10 h-10 rounded-full border border-premium-gold/30 flex items-center justify-center text-premium-gold hover:bg-premium-gold hover:text-premium-red transition-all" title="Instagram">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                    @endif
                    @if(!empty($settings->site_zalo))
                        <a href="{{ $settings->site_zalo }}" target="_blank" class="w-10 h-10 rounded-full border border-premium-gold/30 flex items-center justify-center text-premium-gold hover:bg-premium-gold hover:text-premium-red transition-all" title="Zalo">
                            <span class="text-[10px] font-bold">Zalo</span>
                        </a>
                    @endif
                </div>
            </div>
            <div>
                <h4 class="font-serif font-bold text-lg mb-6 text-premium-gold">Thông Tin</h4>
                <ul class="space-y-3 text-sm text-premium-cream/70 font-sans tracking-wide">
                    <li><a href="{{ route('about') }}" class="hover:text-premium-gold transition-all">Về TOTA</a></li>
                    <li><a href="{{ route('business') }}" class="hover:text-premium-gold transition-all">Doanh Nghiệp</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-premium-gold transition-all">Tin Tức & Blog</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-premium-gold transition-all">Liên Hệ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-serif font-bold text-lg mb-6 text-premium-gold">Liên Hệ</h4>
                <ul class="space-y-4 text-sm text-premium-cream/70 font-sans">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-phone text-premium-gold mt-1"></i>
                        <span>Hotline: <strong class="text-white block">{{ $settings->site_phone ?? '' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-envelope text-premium-gold mt-1"></i>
                        <span>Email: <strong class="text-white block">{{ $settings->site_email_contact ?? '' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-premium-gold mt-1"></i>
                        <span>{{ $settings->site_address ?? '' }}</span>
                    </li>
                </ul>
            </div>
            <div class="col-span-2 lg:col-span-1 flex flex-col items-start pt-4 lg:pt-0 border-t lg:border-none border-premium-gold/10 mt-4 lg:mt-0">
                <h4 class="font-serif font-bold text-lg mb-6 text-premium-gold pt-4 lg:pt-0">Fanpage Facebook</h4>
                <div class="w-full overflow-hidden rounded-lg bg-white/5 p-1 border border-premium-gold/10">
                    <div id="fb-root"></div>
                    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v18.0"></script>
                    <div class="fb-page" 
                        data-href="https://www.facebook.com/facebook" 
                        data-tabs="" 
                        data-width="500" 
                        data-height="250" 
                        data-small-header="false" 
                        data-adapt-container-width="true" 
                        data-hide-cover="false" 
                        data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/facebook" class="fb-xfbml-parse-ignore">
                            <a href="https://www.facebook.com/facebook">Facebook</a>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-premium-gold/10 mt-16 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-premium-cream/50">
            <p>&copy; {{ date('Y') }} {{ $settings->site_copyright ?? ($settings->site_brand ?? 'TOTA') . '. All rights reserved.' }}</p>
            <div class="flex gap-4 mt-4 md:mt-0 font-sans uppercase tracking-widest">
                <a href="#" class="hover:text-white transition-colors">Điều Khoản</a>
                <a href="#" class="hover:text-white transition-colors">Chính Sách</a>
            </div>
        </div>
    </div>
</footer>

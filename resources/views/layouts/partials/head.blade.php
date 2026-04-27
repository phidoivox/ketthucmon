<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', $settings->site_name ?? 'TOTA')</title>
<meta name="description" content="{{ $settings->site_des ?? '' }}">
<meta name="keywords" content="{{ $settings->site_key ?? '' }}">
<meta name="author" content="{{ $settings->site_author ?? '' }}">
<link rel="shortcut icon" href="{{ $settings->site_favicon ?? asset('assets/favicon.ico') }}" type="image/x-icon">

<!-- SEO & Social Media -->
<meta property="og:title" content="{{ $settings->site_name ?? 'TOTA' }}">
<meta property="og:description" content="{{ $settings->site_des ?? '' }}">
<meta property="og:image" content="{{ $settings->site_image ?? '' }}">
<meta property="og:url" content="{{ url('/') }}">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">

@if(!empty($settings->google_analytics))
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings->google_analytics }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', '{{ $settings->google_analytics }}');
    </script>
@endif

<!-- Custom Header Script -->
{!! $settings->header_script ?? '' !!}

<script src="https://cdn.tailwindcss.com" data-cfasync="false"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<!-- Fancybox -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

@if(($settings->turnstile_enabled ?? false))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    premium: {
                        red: '#4a0e12',
                        redLight: '#7a1d25',
                        gold: '#d4af37',
                        goldLight: '#f3e5ab',
                        goldDark: '#b4945a',
                        cream: '#fdfbf7',
                        text: '#3e2723',
                        border: '#e6ccb2'
                    }
                },
                fontFamily: {
                    serif: ['"AdminNumbers"', '"Playfair Display"', 'serif'],
                    sans: ['"Inter"', 'sans-serif'],
                },
                backgroundImage: {
                    'velvet': "linear-gradient(to bottom, #4a0e12, #38080b)",
                },
                animation: {
                    'fade-in-up': 'fadeInUp 1s ease-out forwards',
                    'bounce-slow': 'bounce 3s infinite',
                },
                keyframes: {
                    fadeInUp: {
                        '0%': { opacity: '0', transform: 'translateY(20px)' },
                        '100%': { opacity: '1', transform: 'translateY(0)' },
                    }
                }
            }
        }
    }
</script>
<style>
    /* Force numbers to use a clean sans-serif font across the site */
    @font-face {
        font-family: 'AdminNumbers';
        src: local('Inter'), local('Segoe UI'), local('Arial'), sans-serif;
        unicode-range: U+0030-0039, U+002C, U+002E, U+0025, U+20AB; /* 0-9, comma, dot, %, ₫ */
    }

    body { font-family: 'Inter', sans-serif; background-color: #F9F9F9; }
    h1, h2, h3, h4, h5, h6 { font-family: 'AdminNumbers', 'Playfair Display', serif; }
    .perspective-1000 { perspective: 1000px; }
    .mask-gradient-bottom { mask-image: linear-gradient(to bottom, black 80%, transparent 100%); -webkit-mask-image: linear-gradient(to bottom, black 80%, transparent 100%); }
    .text-gold-gradient { background: linear-gradient(to right, #d4af37, #f3e5ab); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@yield('styles')

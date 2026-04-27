<script>
    function toggleWishlist(event, productId) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        fetch("{{ route('wishlist.toggle') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'unauthenticated') {
                Swal.fire({
                    title: 'Thông báo',
                    text: data.message,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Đăng nhập ngay',
                    cancelButtonText: 'Đóng',
                    confirmButtonColor: '#4a0e12'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('login') }}";
                    }
                });
            } else if (data.status === 'added') {
                document.querySelectorAll(`.wishlist-btn-${productId}`).forEach(btn => {
                    btn.classList.add('text-red-500');
                });
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
            } else if (data.status === 'removed') {
                document.querySelectorAll(`.wishlist-btn-${productId}`).forEach(btn => {
                    btn.classList.remove('text-red-500');
                });
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
                
                // Nếu đang ở trang wishlist thì reload
                if (window.location.pathname.includes('/wishlist')) {
                    setTimeout(() => window.location.reload(), 500);
                }
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Lỗi', 'Đã có lỗi xảy ra, vui lòng thử lại sau!', 'error');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const menuBtn = document.getElementById('mobile-menu-button');
        const closeBtn = document.getElementById('close-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        const overlay = document.getElementById('mobile-menu-overlay');
        function toggleMenu() { mobileMenu.classList.toggle('hidden'); document.body.classList.toggle('overflow-hidden'); }
        if(menuBtn) menuBtn.addEventListener('click', toggleMenu);
        if(closeBtn) closeBtn.addEventListener('click', toggleMenu);
        if(overlay) overlay.addEventListener('click', toggleMenu);
    });
</script>
@yield('scripts')

<!-- Custom Footer Script -->
{!! $settings->footer_script ?? '' !!}

<!-- Personal Messenger Bubble -->
<style>
    .messenger-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        background-color: #0084ff;
        color: white;
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 132, 255, 0.4);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
    }
    .messenger-float:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 132, 255, 0.6);
        color: white;
    }
    .messenger-float i {
        font-size: 32px;
    }
    .messenger-float::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background-color: #0084ff;
        border-radius: 50%;
        z-index: -1;
        animation: pulse-messenger 2s infinite;
    }
    @keyframes pulse-messenger {
        0% { transform: scale(1); opacity: 0.8; }
        100% { transform: scale(1.5); opacity: 0; }
    }
</style>

@php
    $fbUrl = $settings->site_facebook ?? '';
    $fbUsername = '';
    if (!empty($fbUrl)) {
        // Cố gắng lấy username từ link facebook
        $path = parse_url($fbUrl, PHP_URL_PATH);
        $fbUsername = trim($path, '/');
    }
@endphp

<a href="https://m.me/{{ !empty($fbUsername) ? $fbUsername : 'your_username' }}" target="_blank" class="messenger-float" title="Chat với tôi qua Messenger">
    <i class="fa-brands fa-facebook-messenger"></i>
</a>

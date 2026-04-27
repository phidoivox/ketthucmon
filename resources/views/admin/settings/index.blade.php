@extends('layouts.admin')

@section('title', 'Cấu hình hệ thống')

@section('content')
<div class="space-y-6">
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-premium-text">Cấu hình hệ thống</h1>
            <p class="text-gray-500 mt-1">Quản lý thông tin chung và thiết lập website</p>
        </div>
        <button type="button" onclick="document.getElementById('settingsForm').submit()"
            class="hidden sm:block px-6 py-3 bg-premium-red text-premium-gold rounded-xl font-bold hover:bg-premium-redLight shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0">
            <i class="fas fa-save mr-2"></i>Lưu thay đổi
        </button>
    </header>

    @if(session('success'))
        <script>Swal.fire({ icon: 'success', title: '{{ session('success') }}', timer: 1500, showConfirmButton: false })</script>
    @endif

    <form id="settingsForm" action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6 max-w-5xl mx-auto">
        @csrf
        <!-- Tabs Navigation -->
        <div class="mb-8">
            <!-- Tabs Container -->
            <div id="tabsContainer" 
                style="background: transparent !important; mask-image: none !important; -webkit-mask-image: none !important;"
                class="flex flex-nowrap overflow-x-auto custom-scrollbar-hide gap-3 pb-2 cursor-grab active:cursor-grabbing select-none">
                <button type="button" onclick="switchTab('general')"
                    class="tab-btn active px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="general">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-globe text-sm"></i>
                    </div>
                    <span>Cấu hình chung</span>
                </button>
                <button type="button" onclick="switchTab('images')"
                    class="tab-btn px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="images">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-image text-sm"></i>
                    </div>
                    <span>Hình ảnh</span>
                </button>
                <button type="button" onclick="switchTab('seo')"
                    class="tab-btn px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="seo">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fab fa-google text-sm"></i>
                    </div>
                    <span>SEO & Analytics</span>
                </button>
                <button type="button" onclick="switchTab('smtp')"
                    class="tab-btn px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="smtp">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-envelope-open-text text-sm"></i>
                    </div>
                    <span>SMTP Mail</span>
                </button>
                <button type="button" onclick="switchTab('payment')"
                    class="tab-btn px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="payment">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-university text-sm"></i>
                    </div>
                    <span>Thanh toán</span>
                </button>
                <button type="button" onclick="switchTab('shipping')"
                    class="tab-btn px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="shipping">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-truck-loading text-sm"></i>
                    </div>
                    <span>Vận chuyển</span>
                </button>
                <button type="button" onclick="switchTab('security')"
                    class="tab-btn px-8 py-4 bg-white rounded-2xl font-bold text-gray-400 hover:text-premium-red border border-premium-border/50 transition-all flex items-center gap-3 whitespace-nowrap shadow-sm"
                    data-tab="security">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-user-shield text-sm"></i>
                    </div>
                    <span>Bảo mật</span>
                </button>
            </div>
        </div>

        <!-- Tab Contents -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-premium-border p-8 min-h-[500px]">

            <!-- General Tab -->
            <div id="tab-general" class="tab-content block space-y-8">
                <div>
                    <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2 flex items-center gap-2">
                        <i class="fas fa-info-circle text-premium-gold"></i> Thông tin cơ bản
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tên Website (SEO Title)</label>
                            <input type="text" name="site_name"
                                value="{{ $settings->site_name }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all"
                                placeholder="VD: Quà Tết 2024">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tên Thương hiệu (Logo Text)</label>
                            <input type="text" name="site_brand"
                                value="{{ $settings->site_brand }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all"
                                placeholder="VD: TOTA">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2 flex items-center gap-2">
                        <i class="fas fa-headset text-premium-gold"></i> Thông tin liên hệ
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Hotline / Số điện thoại</label>
                            <input type="text" name="site_phone"
                                value="{{ $settings->site_phone }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all"
                                placeholder="0321... hoặc 1900...">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email hiển thị</label>
                            <input type="email" name="site_email_contact"
                                value="{{ $settings->site_email_contact }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all"
                                placeholder="contact@example.com">
                        </div>
                        <div class="md:col-span-2 lg:col-span-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Địa chỉ văn phòng</label>
                            <input type="text" name="site_address"
                                value="{{ $settings->site_address }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all"
                                placeholder="Số 123, Đường...">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2 flex items-center gap-2">
                            <i class="fas fa-share-alt text-premium-gold"></i> Mạng xã hội
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 flex items-center justify-center bg-blue-600 text-white rounded-lg"><i class="fab fa-facebook-f"></i></span>
                                <input type="url" name="site_facebook"
                                    value="{{ $settings->site_facebook }}"
                                    class="flex-1 border border-gray-200 rounded-lg px-4 py-2.5 focus:border-blue-600 outline-none"
                                    placeholder="Link Fanpage">
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 flex items-center justify-center bg-cyan-500 text-white rounded-lg font-bold italic">Z</span>
                                <input type="text" name="site_zalo"
                                    value="{{ $settings->site_zalo }}"
                                    class="flex-1 border border-gray-200 rounded-lg px-4 py-2.5 focus:border-cyan-500 outline-none"
                                    placeholder="Link Zalo hoặc Số liên hệ">
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 flex items-center justify-center bg-pink-600 text-white rounded-lg"><i class="fab fa-instagram"></i></span>
                                <input type="url" name="site_instagram"
                                    value="{{ $settings->site_instagram }}"
                                    class="flex-1 border border-gray-200 rounded-lg px-4 py-2.5 focus:border-pink-600 outline-none"
                                    placeholder="Link Instagram">
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2 flex items-center gap-2">
                            <i class="fas fa-copyright text-premium-gold"></i> Khác
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tên tác giả / Công ty</label>
                                <input type="text" name="site_author"
                                    value="{{ $settings->site_author }}"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nội dung bản quyền (Sau năm)</label>
                                <input type="text" name="site_copyright"
                                    value="{{ $settings->site_copyright }}"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-premium-gold transition-all"
                                    placeholder="Qua Tet. All rights reserved.">
                                <p class="text-xs text-gray-400 mt-1 italic">* Năm ({{ date('Y') }}) được tự động hiển thị trước nội dung này.</p>
                            </div>
                            <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-100 flex items-center justify-between mt-2">
                                <div class="flex items-center gap-3">
                                    <div class="relative flex items-center">
                                        <input type="checkbox" name="baotri" value="1" {{ $settings->baotri ? 'checked' : '' }} class="peer sr-only" id="baotriToggle">
                                        <label for="baotriToggle" class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-yellow-400 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all cursor-pointer">
                                        </label>
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-700 block">Bảo trì website</span>
                                        <span class="text-xs text-yellow-600 leading-tight">Khi bật, chỉ Admin mới truy cập được trang web.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Images Tab -->
            <div id="tab-images" class="tab-content hidden space-y-6">
                <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2">Hình ảnh & Logo</h3>
                <div class="space-y-4 max-w-2xl">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Link Logo</label>
                        <div class="flex gap-4 items-center">
                            <input type="url" name="site_logo" id="inputLogo"
                                value="{{ $settings->site_logo }}"
                                class="flex-1 w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                            @if($settings->site_logo)
                                <img src="{{ $settings->site_logo }}"
                                    class="w-12 h-12 rounded object-contain border border-gray-200 p-1 bg-white shadow-sm"
                                    title="Logo hiện tại">
                            @endif
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Link Favicon</label>
                        <input type="url" name="site_favicon"
                            value="{{ $settings->site_favicon }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Link Icon Mobile (App)</label>
                        <input type="url" name="site_icon"
                            value="{{ $settings->site_icon }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                    </div>
                </div>
            </div>

            <!-- SEO Tab -->
            <div id="tab-seo" class="tab-content hidden space-y-6">
                <div class="flex items-center justify-between mb-4 border-b pb-2">
                    <h3 class="font-bold text-gray-800 text-lg">Cấu hình SEO & Tracking</h3>
                    <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-semibold">Tối ưu tìm kiếm</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tiêu đề SEO (Mặc định)</label>
                            <input type="text" name="site_name"
                                value="{{ $settings->site_name }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                                placeholder="Tên hiển thị trên tab trình duyệt">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Mô tả SEO (Meta Description)</label>
                            <textarea name="site_des" rows="4"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold resize-none transition-all"
                                placeholder="Mô tả ngắn gọn về website hiển thị trên Google...">{{ $settings->site_des }}</textarea>
                            <p class="text-xs text-gray-400 mt-1">Khuyên dùng: 150 - 160 ký tự.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Từ khóa (Meta Keywords)</label>
                            <input type="text" name="site_key"
                                value="{{ $settings->site_key }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                                placeholder="quà tết, hộp quà, giỏ quà tết...">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Ảnh chia sẻ (OG Image)</label>
                            <div class="flex gap-4 items-start">
                                <div class="flex-1">
                                    <input type="url" name="site_image" id="inputSEOImage"
                                        value="{{ $settings->site_image }}"
                                        class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                                        placeholder="Link ảnh (1200x630px)">
                                    <p class="text-xs text-gray-400 mt-1">Hiển thị khi chia sẻ link lên FB, Zalo...</p>
                                </div>
                                @if($settings->site_image)
                                    <img src="{{ $settings->site_image }}"
                                        class="w-24 h-16 rounded object-cover border border-gray-200 shadow-sm bg-gray-50">
                                @endif
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Google Analytics ID</label>
                                <input type="text" name="google_analytics"
                                    value="{{ $settings->google_analytics }}"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                                    placeholder="G-XXXXXXXXXX">
                            </div>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <h4 class="text-sm font-bold text-blue-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Mẹo SEO</h4>
                            <ul class="text-xs text-blue-700 space-y-1 list-disc ml-4">
                                <li>Đảm bảo Meta Description chứa từ khóa chính.</li>
                                <li>Ảnh OG Image nên có kích thước 1200x630 pixels.</li>
                                <li>Sử dụng Google Search Console để index bài viết nhanh hơn.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 my-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Chèn mã Header (Thẻ &lt;head&gt;)</label>
                        <textarea name="header_script" rows="5"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 font-mono text-xs bg-gray-50 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="<!-- Chèn mã CSS hoặc Script vào đây -->">{{ $settings->header_script }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Chèn mã Footer (Trước &lt;/body&gt;)</label>
                        <textarea name="footer_script" rows="5"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 font-mono text-xs bg-gray-50 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="<!-- Chèn mã Chatbot, Script tracking... -->">{{ $settings->footer_script }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SMTP Tab -->
            <div id="tab-smtp" class="tab-content hidden space-y-6">
                <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2">Cấu hình Gửi Mail (SMTP)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">SMTP Host</label>
                        <input type="text" name="smtp_host"
                            value="{{ $settings->smtp_host }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="smtp.gmail.com">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">SMTP Port</label>
                        <input type="number" name="smtp_port"
                            value="{{ $settings->smtp_port }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="587 hoặc 465">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Giao thức bảo mật (Secure)</label>
                        <select name="smtp_secure"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                            <option value="tls" {{ $settings->smtp_secure === 'tls' ? 'selected' : '' }}>TLS (Khuyên dùng - Port 587)</option>
                            <option value="ssl" {{ $settings->smtp_secure === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                            <option value="" {{ empty($settings->smtp_secure) ? 'selected' : '' }}>Không sử dụng</option>
                        </select>
                    </div>
                </div>
                <hr class="border-gray-100 my-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Địa chỉ Email gửi (Username)</label>
                        <input type="email" name="site_gmail"
                            value="{{ $settings->site_gmail }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="notification@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mật khẩu ứng dụng (Password)</label>
                        <div class="relative">
                            <input type="password" name="site_pass" id="inputPass"
                                value="{{ $settings->site_pass }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                            <button type="button" onclick="togglePass()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Tab -->
            <div id="tab-payment" class="tab-content hidden space-y-6">
                <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2">Cấu hình SePay & Ngân hàng</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">SePay API Key</label>
                        <input type="text" name="sepay_api_key"
                            value="{{ $settings->sepay_api_key }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="Lấy từ my.sepay.vn">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Môi trường</label>
                        <select name="sepay_env"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                            <option value="sandbox" {{ $settings->sepay_env === 'sandbox' ? 'selected' : '' }}>Sandbox (Thử nghiệm)</option>
                            <option value="production" {{ $settings->sepay_env === 'production' ? 'selected' : '' }}>Production (Thực tế)</option>
                        </select>
                    </div>
                </div>

                <hr class="border-gray-100 my-6">
                <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase text-gray-500">Thông tin tài khoản nhận tiền</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tên ngân hàng</label>
                        <input type="text" name="bank_name"
                            value="{{ $settings->bank_name }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="VD: MB Bank">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mã ngân hàng (Bank Code)</label>
                        <input type="text" name="bank_code"
                            value="{{ $settings->bank_code }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="VD: MB, VCB, ACB...">
                        <p class="text-xs text-gray-400 mt-1">Mã dùng để tạo QR code (Tra cứu trên VietQR)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Số tài khoản</label>
                        <input type="text" name="bank_number"
                            value="{{ $settings->bank_number }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all"
                            placeholder="VD: 0123456789">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Chủ tài khoản</label>
                        <input type="text" name="bank_owner"
                            value="{{ $settings->bank_owner }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all uppercase"
                            placeholder="VD: NGUYEN VAN A">
                    </div>
                </div>

                <hr class="border-gray-100 my-6">
                <h4 class="font-bold text-gray-700 mb-4 text-sm uppercase text-gray-500">Cấu hình nạp tiền</h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cú pháp nạp (Prefix)</label>
                        <input type="text" name="payment_prefix"
                            value="{{ $settings->payment_prefix }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all uppercase"
                            placeholder="VD: NAP">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nạp tối thiểu (Min)</label>
                        <input type="number" name="min_deposit"
                            value="{{ $settings->min_deposit }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nạp tối đa (Max)</label>
                        <input type="number" name="max_deposit"
                            value="{{ $settings->max_deposit }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-premium-gold transition-all">
                    </div>
                </div>
            </div>

            <!-- Shipping Tab -->
            <div id="tab-shipping" class="tab-content hidden space-y-6">
                <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2 flex items-center gap-2">
                    <i class="fas fa-truck text-premium-gold"></i> Cấu hình Vận chuyển
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Phí vận chuyển mặc định (đ)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">₫</span>
                                <input type="number" name="shipping_fee"
                                    value="{{ $settings->shipping_fee }}"
                                    class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-3 focus:border-premium-gold outline-none transition-all font-bold text-premium-red"
                                    placeholder="30000">
                            </div>
                            <p class="text-[10px] text-gray-400 mt-2 italic">* Phí này sẽ áp dụng cho mọi đơn hàng không đủ điều kiện miễn phí ship.</p>
                        </div>

                        <div class="bg-premium-cream/50 p-6 rounded-2xl border border-premium-gold/10">
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Định mức Miễn phí vận chuyển (đ)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">₫</span>
                                <input type="number" name="min_free_shipping"
                                    value="{{ $settings->min_free_shipping }}"
                                    class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-3 focus:border-premium-gold outline-none transition-all font-bold text-green-600"
                                    placeholder="500000">
                            </div>
                            <p class="text-[10px] text-gray-400 mt-2 italic">* Đơn hàng có tổng tiền (chưa ship) lớn hơn hoặc bằng mức này sẽ được miễn phí vận chuyển.</p>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center bg-white p-8 rounded-2xl border border-dashed border-premium-gold/20">
                        <div class="w-16 h-16 bg-premium-red/5 rounded-full flex items-center justify-center text-premium-red mb-4">
                            <i class="fas fa-info-circle text-2xl"></i>
                        </div>
                        <h4 class="font-bold text-premium-text mb-2 uppercase tracking-tighter">Lưu ý cấu hình</h4>
                        <ul class="text-xs text-gray-500 space-y-2 list-disc ml-4 leading-relaxed">
                            <li>Phí vận chuyển được tính dựa trên **Tổng giá trị sản phẩm** trong giỏ hàng.</li>
                            <li>Nếu bạn muốn áp dụng **Đồng giá ship** (Flat Rate), hãy để định mức miễn phí ship thật cao (ví dụ: 99.999.999đ).</li>
                            <li>Nếu bạn muốn **Miễn phí ship toàn sàn**, hãy để phí vận chuyển là 0đ.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div id="tab-security" class="tab-content hidden space-y-6">
                <div class="flex items-center justify-between mb-4 border-b pb-2">
                    <h3 class="font-bold text-gray-800 text-lg">Cloudflare Turnstile</h3>
                    <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank"
                        class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full font-semibold hover:bg-orange-200 transition-colors">
                        <i class="fas fa-external-link-alt mr-1"></i>Lấy API Key
                    </a>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="relative flex items-center">
                                <input type="checkbox" name="turnstile_enabled" value="1"
                                    {{ $settings->turnstile_enabled ? 'checked' : '' }}
                                    class="peer sr-only" id="turnstileToggle">
                                <label for="turnstileToggle"
                                    class="w-14 h-7 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-green-500 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all cursor-pointer"></label>
                            </div>
                            <div>
                                <span class="font-bold text-gray-800 block">Kích hoạt Turnstile</span>
                                <span class="text-xs text-gray-500">Bật để bảo vệ các form trên website</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Site Key</label>
                            <input type="text" name="turnstile_site_key"
                                value="{{ $settings->turnstile_site_key }}"
                                class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-400 transition-all font-mono text-sm"
                                placeholder="0x4AAAAAAA...">
                            <p class="text-xs text-gray-400 mt-1">Mã công khai, hiển thị trên frontend</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Secret Key</label>
                            <div class="relative">
                                <input type="password" name="turnstile_secret_key" id="turnstileSecretKey"
                                    value="{{ $settings->turnstile_secret_key }}"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:border-orange-400 transition-all font-mono text-sm"
                                    placeholder="0x4AAAAAAA...">
                                <button type="button" onclick="toggleSecretKey()"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-eye" id="secretKeyIcon"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Mã bí mật, dùng xác thực phía server</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Save Button -->
        <div class="block sm:hidden fixed bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-50">
            <button type="submit"
                class="w-full py-3.5 bg-premium-red text-premium-gold rounded-xl font-bold shadow-lg">
                <i class="fas fa-save mr-2"></i>Lưu cấu hình
            </button>
        </div>
        <div class="h-16 sm:h-0"></div> <!-- Spacer for mobile button -->
    </form>
</div>
@endsection

@section('scripts')
<script>
    function togglePass() {
        const input = document.getElementById('inputPass');
        const icon = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function toggleSecretKey() {
        const input = document.getElementById('turnstileSecretKey');
        const icon = document.getElementById('secretKeyIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Enhanced Tab Interaction (Drag to Scroll)
    const container = document.getElementById('tabsContainer');

    let isDown = false;
    let startX;
    let scrollLeft;

    container.addEventListener('mousedown', (e) => {
        isDown = true;
        container.classList.remove('scroll-smooth');
        startX = e.pageX - container.offsetLeft;
        scrollLeft = container.scrollLeft;
    });

    container.addEventListener('mouseleave', () => {
        isDown = false;
    });

    container.addEventListener('mouseup', () => {
        isDown = false;
        container.classList.add('scroll-smooth');
    });

    container.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - container.offsetLeft;
        const walk = (x - startX) * 2; // scroll-fast
        container.scrollLeft = scrollLeft - walk;
    });

    function switchTab(tabId) {
        // Update Tab Buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            const iconContainer = btn.querySelector('div');
            if (btn.dataset.tab === tabId) {
                btn.classList.add('active', 'text-premium-red', 'border-premium-red/50', 'bg-premium-cream/20', 'shadow-md');
                btn.classList.remove('text-gray-400', 'bg-white', 'shadow-sm');
                if (iconContainer) {
                    iconContainer.classList.add('bg-premium-red/10', 'text-premium-red');
                    iconContainer.classList.remove('bg-gray-50', 'text-gray-400');
                }
                
                // Auto-center active tab
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                btn.classList.remove('active', 'text-premium-red', 'border-premium-red/50', 'bg-premium-cream/20', 'shadow-md');
                btn.classList.add('text-gray-400', 'bg-white', 'shadow-sm');
                if (iconContainer) {
                    iconContainer.classList.remove('bg-premium-red/10', 'text-premium-red');
                    iconContainer.classList.add('bg-gray-50', 'text-gray-400');
                }
            }
        });

        // Show Content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        const target = document.getElementById('tab-' + tabId);
        target.classList.remove('hidden');
        target.classList.add('animate-fade-in-up');
    }

    document.addEventListener('DOMContentLoaded', () => {
        switchTab('general');
    });
</script>
@endsection

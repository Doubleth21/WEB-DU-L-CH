<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Travel') }} - Khám phá hành trình</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link href="https://unpkg.com/tailwindcss@^3/dist/tailwind.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
            <style>
                :root{
                    --brand: #e11d48; /* warm red accent inspired by travel promos */
                    --muted: #64748b;
                    --bg: #f8fafc;
                    --card: #ffffff;
                }
                html,body{height:100%;}
                body{font-family: 'Poppins', Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; background:var(--bg); color:#0f172a}
                .btn-primary{background:var(--brand); color:#fff}
                .muted{color:var(--muted)}
                .hero-bg{background-image:url('https://travel.com.vn/_next/static/media/home_search_bg.02a90b41.webp'); background-size:cover; background-position:center}
            </style>
        @endif
    </head>

    <body>
        <header class="bg-white shadow">
            <div class="max-w-6xl mx-auto px-4 py-4 flex items-center">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-slate-900">{{ config('app.name', 'Travel') }}</a>
                </div>

                <nav class="ml-auto space-x-6 text-sm hidden sm:flex">
                    <a href="#deals" class="text-slate-700 hover:text-slate-900">Ưu đãi</a>
                    <a href="#tours" class="text-slate-700 hover:text-slate-900">Tours</a>
                    <a href="#destinations" class="text-slate-700 hover:text-slate-900">Điểm đến</a>
                    <a href="#contact" class="text-slate-700 hover:text-slate-900">Liên hệ</a>
                    <a href="/register" class="text-slate-700 hover:text-slate-900 font-medium">Đăng ký</a>
                </nav>

                <!-- Mobile menu placeholder -->
                <button class="sm:hidden ml-4 text-slate-700" aria-label="Mở menu">☰</button>
            </div>
        </header>

        <main>
            <!-- Hero / Search -->
            <section class="hero-bg">
                <div class="bg-black/30">
                    <div class="max-w-6xl mx-auto px-4 py-20 text-white">
                        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Khám phá thế giới cùng chúng tôi</h1>
                        <p class="mb-6 text-lg text-white/90">Ưu đãi mùa hè, tour trọn gói, combo vé & khách sạn — đặt ngay để nhận giá tốt.</p>

                        <form action="/tours/search" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 bg-white/90 p-4 rounded-lg shadow-md text-slate-900 max-w-4xl">
                            <input name="q" placeholder="Bạn muốn đi đâu?" class="p-3 border rounded-md w-full" />
                            <input name="date" type="date" class="p-3 border rounded-md" />
                            <select name="budget" class="p-3 border rounded-md">
                                <option value="">Ngân sách</option>
                                <option value="0-2000000">Dưới 2.000.000</option>
                                <option value="2000000-7000000">2.000.000 - 7.000.000</option>
                                <option value=">7000000">Trên 7.000.000</option>
                            </select>
                            <button class="btn-primary rounded-md px-4 py-3">Tìm kiếm</button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Last-minute deals -->
            <section id="deals" class="max-w-6xl mx-auto px-4 py-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold">Ưu đãi giờ chót</h2>
                    <a href="#" class="text-sm text-slate-700">Xem tất cả →</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <article class="bg-card rounded-lg shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" class="w-full h-36 object-cover">
                        <div class="p-3">
                            <h3 class="font-semibold text-base">Phú Quốc: Thiên đường biển</h3>
                            <p class="text-sm muted">3N2Đ · Khởi hành: TP. HCM · Còn 4 chỗ</p>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-lg font-bold text-rose-600">7.090.000 ₫</span>
                                <a href="#" class="text-sm text-slate-600">Đặt ngay</a>
                            </div>
                        </div>
                    </article>

                    <article class="bg-card rounded-lg shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1526772662000-3f88f10405ff?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" class="w-full h-36 object-cover">
                        <div class="p-3">
                            <h3 class="font-semibold text-base">Đà Nẵng - Hội An</h3>
                            <p class="text-sm muted">4N3Đ · Khởi hành: Hà Nội</p>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-lg font-bold text-rose-600">8.490.000 ₫</span>
                                <a href="#" class="text-sm text-slate-600">Đặt ngay</a>
                            </div>
                        </div>
                    </article>

                    <article class="bg-card rounded-lg shadow overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" class="w-full h-36 object-cover">
                        <div class="p-3">
                            <h3 class="font-semibold text-base">City break: Hà Nội trong ngày</h3>
                            <p class="text-sm muted">1N · Trải nghiệm ẩm thực & văn hoá</p>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-lg font-bold text-rose-600">1.390.000 ₫</span>
                                <a href="#" class="text-sm text-slate-600">Đặt ngay</a>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Destinations -->
            <section id="destinations" class="max-w-6xl mx-auto px-4 py-8">
                <h2 class="text-2xl font-bold mb-4">Điểm đến yêu thích</h2>
                <div class="flex flex-wrap gap-3">
                    <a href="#" class="px-4 py-2 bg-white shadow rounded text-sm">Miền Bắc</a>
                    <a href="#" class="px-4 py-2 bg-white shadow rounded text-sm">Miền Trung</a>
                    <a href="#" class="px-4 py-2 bg-white shadow rounded text-sm">Miền Nam</a>
                    <a href="#" class="px-4 py-2 bg-white shadow rounded text-sm">Châu Á</a>
                    <a href="#" class="px-4 py-2 bg-white shadow rounded text-sm">Châu Âu</a>
                </div>
            </section>

            <!-- Combo & Footer -->
            <section class="max-w-6xl mx-auto px-4 py-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-card p-4 rounded-lg shadow">
                        <h3 class="font-semibold">Combo giá tốt</h3>
                        <p class="text-sm muted">Vé máy bay + khách sạn với ưu đãi lớn.</p>
                        <a href="#" class="mt-3 inline-block text-rose-600">Xem chi tiết →</a>
                    </div>

                    <div class="bg-card p-4 rounded-lg shadow">
                        <h3 class="font-semibold">Tour theo chủ đề</h3>
                        <p class="text-sm muted">Hành hương, gia đình, honeymoon, sự kiện.</p>
                    </div>

                    <div class="bg-card p-4 rounded-lg shadow">
                        <h3 class="font-semibold">Hỗ trợ 24/7</h3>
                        <p class="text-sm muted">Hotline: 1800 646 888</p>
                    </div>
                </div>
            </section>

            <footer id="contact" class="bg-slate-900 text-white mt-8">
                <div class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h4 class="font-bold">{{ config('app.name', 'Travel') }}</h4>
                        <p class="text-sm muted">190 Pasteur, TP. Hồ Chí Minh</p>
                        <p class="text-sm muted">info@example.com · 1800 646 888</p>
                    </div>
                    <div>
                        <h4 class="font-semibold">Liên kết</h4>
                        <ul class="text-sm muted space-y-1">
                            <li><a href="#">Tours</a></li>
                            <li><a href="#">Ưu đãi</a></li>
                            <li><a href="#">Combo</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold">Thanh toán</h4>
                        <p class="text-sm muted">Visa, MasterCard, VNPay, Momo</p>
                    </div>
                </div>
                <div class="text-center text-sm bg-slate-800 py-3">© {{ date('Y') }} {{ config('app.name', 'Travel') }}. All rights reserved.</div>
            </footer>
        </main>
    </body>
</html>

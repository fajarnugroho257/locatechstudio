@include('website.header')
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-10 text-xs md:text-sm " aria-label="Breadcrumb">
    <ol class="list-none p-0 inline-flex">
        <li class="flex items-center">
            <a href="#" class="text-gray-500 hover:text-cyan-600">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('service') }}" class="text-gray-500 hover:text-cyan-600">Service</a>
            <span class="mx-2 text-gray-400">/</span>
        </li>
        <li class="text-cyan-600 font-medium" aria-current="page">E-Commerce</li>
    </ol>
</nav>

<section class="bg-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-6">
        <!-- HERO SECTION -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-24">

            <div>
                <span class="inline-flex items-center gap-2 text-sm font-bold tracking-widest text-cyan-500 uppercase">
                    <span class="w-8 h-[2px] bg-cyan-500"></span>
                    E-Commerce Development
                </span>

                <h1 class="text-4xl md:text-5xl font-bold text-gray-950 mt-6 leading-tight">
                    Take Your Business Online with
                    <span class="text-cyan-500">E-Commerce Solutions.</span>
                </h1>

                <p class="text-gray-500 text-lg leading-relaxed mt-6">
                    Bangun toko online profesional untuk menjual produk,
                    mengelola pesanan, memantau transaksi, dan mengembangkan
                    bisnis Anda melalui platform digital yang terintegrasi.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#pricing"
                        class="bg-slate-950 text-white px-7 py-4 rounded-xl font-semibold hover:bg-cyan-500 transition">
                        Explore Packages ↗
                    </a>

                    <a href="#contact"
                        class="border border-gray-200 px-7 py-4 rounded-xl font-semibold hover:border-cyan-500 hover:text-cyan-600 transition">
                        Konsultasi Gratis
                    </a>
                </div>

                <div class="flex flex-wrap gap-8 mt-10 pt-8 border-t border-gray-100">
                    <div>
                        <p class="text-2xl font-bold text-gray-950">14–45</p>
                        <p class="text-sm text-gray-400 mt-1">Hari pengerjaan</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-950">24/7</p>
                        <p class="text-sm text-gray-400 mt-1">Online Store</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-950">30 Hari</p>
                        <p class="text-sm text-gray-400 mt-1">Garansi bug</p>
                    </div>
                </div>
            </div>

            <!-- PRICE CARD -->
            <div class="relative">
                <div class="absolute -inset-4 bg-cyan-100/60 blur-3xl rounded-full"></div>

                <div class="relative bg-slate-950 rounded-3xl p-8 md:p-10 text-white overflow-hidden">
                    <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full border border-white/10"></div>
                    <div class="absolute -right-8 -top-8 w-48 h-48 rounded-full border border-white/10"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400 text-sm">Starting Investment</span>
                            <span class="bg-cyan-500/20 text-cyan-400 text-xs font-bold px-3 py-2 rounded-full">
                                ONLINE STORE
                            </span>
                        </div>

                        <h2 class="text-4xl md:text-5xl font-bold mt-5">
                            Rp6.000.000
                        </h2>

                        <p class="text-gray-400 mt-3">
                            Harga awal pengembangan toko online.
                        </p>

                        <div class="border-t border-white/10 my-8"></div>

                        <h3 class="font-semibold mb-5">What's Included</h3>

                        <div class="space-y-4 text-sm text-gray-300">
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Online Storefront
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Product Catalog Management
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Shopping Cart & Checkout
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Order Management
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Admin Dashboard
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Responsive Design
                            </div>
                        </div>

                        <a href="#pricing"
                            class="block text-center bg-cyan-500 hover:bg-cyan-400 transition text-white font-semibold py-4 rounded-xl mt-9">
                            View Pricing Plans ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- SOLUTIONS -->
        <div class="mb-24">
            <div class="max-w-2xl mb-10">
                <span class="text-cyan-500 text-sm font-bold tracking-widest">
                    E-COMMERCE SOLUTIONS
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-3">
                    Everything You Need to Sell Online.
                </h2>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Kami membangun platform e-commerce yang membantu bisnis
                    mengelola produk, melayani pelanggan, dan memproses
                    transaksi dengan lebih mudah.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▣</div>
                    <h3 class="font-bold text-lg text-gray-950">Online Store</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Toko online profesional dengan tampilan menarik
                        untuk menampilkan dan menjual produk.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ◇</div>
                    <h3 class="font-bold text-lg text-gray-950">Product Management</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Pengelolaan katalog, kategori, variasi produk,
                        harga, foto, dan stok barang.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        🛒</div>
                    <h3 class="font-bold text-lg text-gray-950">Shopping & Checkout</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Keranjang belanja dan proses checkout yang
                        sederhana untuk pelanggan.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▤</div>
                    <h3 class="font-bold text-lg text-gray-950">Order Management</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Mengelola pesanan, status pembayaran,
                        pengiriman, dan riwayat transaksi.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▥</div>
                    <h3 class="font-bold text-lg text-gray-950">Sales Analytics</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Dashboard penjualan untuk memantau transaksi,
                        produk terlaris, dan performa bisnis.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ↗</div>
                    <h3 class="font-bold text-lg text-gray-950">Business Integration</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Integrasi WhatsApp, payment gateway,
                        layanan pengiriman, dan sistem eksternal.
                    </p>
                </div>

            </div>
        </div>
        <!-- FEATURES -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-24">

            <div>
                <span class="text-cyan-500 text-sm font-bold tracking-widest">
                    CORE FEATURES
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    A Complete Platform to Grow Your Online Business.
                </h2>

                <p class="text-gray-500 leading-relaxed mt-5">
                    Mulai dari pelanggan memilih produk hingga pesanan
                    selesai diproses. Semua aktivitas dapat dikelola
                    melalui satu platform.
                </p>

                <div class="space-y-6 mt-9">

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓</div>
                        <div>
                            <h3 class="font-bold text-gray-950">Product & Stock Management</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Kelola produk, variasi, harga, kategori, dan ketersediaan stok.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓</div>
                        <div>
                            <h3 class="font-bold text-gray-950">Shopping Cart & Checkout</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pengalaman belanja yang mudah dan praktis untuk pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓</div>
                        <div>
                            <h3 class="font-bold text-gray-950">Payment Management</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pencatatan pembayaran dan integrasi payment gateway sesuai paket.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓</div>
                        <div>
                            <h3 class="font-bold text-gray-950">Shipping & Order Tracking</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Kelola status pesanan, pengiriman, dan informasi pelacakan.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓</div>
                        <div>
                            <h3 class="font-bold text-gray-950">Sales & Business Reports</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pantau performa penjualan dan laporan transaksi.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- E-COMMERCE PREVIEW -->
            <div class="bg-slate-950 rounded-3xl p-5 md:p-8">
                <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">

                    <!-- Store Header -->
                    <div class="flex justify-between items-center border-b border-gray-100 px-5 py-4">
                        <div class="font-bold text-gray-900">
                            <span class="text-cyan-500">STORE</span> FRONT
                        </div>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span>Shop</span>
                            <span>♡</span>
                            <span>🛒</span>
                        </div>
                    </div>

                    <!-- Banner -->
                    <div class="bg-cyan-50 p-6 md:p-8">
                        <span class="text-xs font-bold tracking-widest text-cyan-600">NEW COLLECTION</span>
                        <h3 class="text-2xl font-bold text-gray-900 mt-3">
                            Discover Your<br />Favorite Products.
                        </h3>
                        <p class="text-xs text-gray-500 mt-2">
                            Shop the latest collection today.
                        </p>
                        <span class="inline-block bg-slate-950 text-white px-4 py-2 rounded-lg text-xs mt-5">
                            Shop Now ↗
                        </span>
                    </div>

                    <!-- Products -->
                    <div class="p-5">
                        <div class="flex justify-between items-center mb-5">
                            <h3 class="font-bold text-gray-900">Featured Products</h3>
                            <span class="text-xs text-cyan-600">View All ↗</span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">

                            <div>
                                <div
                                    class="aspect-square rounded-xl bg-gray-100 flex items-center justify-center text-4xl">
                                    👟
                                </div>
                                <p class="text-xs font-semibold mt-3 text-gray-800">Casual Sneakers</p>
                                <p class="text-sm font-bold mt-1 text-gray-900">Rp350.000</p>
                            </div>

                            <div>
                                <div
                                    class="aspect-square rounded-xl bg-orange-50 flex items-center justify-center text-4xl">
                                    🎒
                                </div>
                                <p class="text-xs font-semibold mt-3 text-gray-800">Daily Backpack</p>
                                <p class="text-sm font-bold mt-1 text-gray-900">Rp225.000</p>
                            </div>

                        </div>
                    </div>

                    <!-- Admin Summary -->
                    <div class="bg-gray-50 border-t border-gray-100 p-5">
                        <p class="text-xs font-bold text-gray-800 mb-4">STORE OVERVIEW</p>

                        <div class="grid grid-cols-3 gap-2">
                            <div class="bg-white p-3 rounded-lg">
                                <p class="text-[10px] text-gray-400">Orders</p>
                                <p class="text-lg font-bold text-gray-900 mt-1">128</p>
                            </div>
                            <div class="bg-white p-3 rounded-lg">
                                <p class="text-[10px] text-gray-400">Products</p>
                                <p class="text-lg font-bold text-gray-900 mt-1">256</p>
                            </div>
                            <div class="bg-white p-3 rounded-lg">
                                <p class="text-[10px] text-gray-400">Sales</p>
                                <p class="text-lg font-bold text-gray-900 mt-1">86M</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- PRICING -->
        <div id="pricing" class="mb-24">

            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-cyan-500 text-sm font-bold tracking-widest">
                    INVESTMENT & PRICING
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    Choose the Right E-Commerce Package.
                </h2>

                <p class="text-gray-500 mt-4">
                    Pilih solusi toko online berdasarkan kebutuhan
                    dan skala bisnis Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 items-stretch">

                <!-- BASIC -->
                <div class="border border-gray-200 rounded-2xl p-8">
                    <span class="text-sm font-bold text-gray-400 tracking-widest">BASIC</span>

                    <h3 class="text-2xl font-bold mt-3">Basic Store</h3>

                    <p class="text-gray-500 text-sm mt-3">
                        Solusi toko online sederhana untuk memulai penjualan digital.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold text-gray-950">Rp6 Jt</span>
                        <p class="text-gray-400 text-sm mt-2">14–21 Hari Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3.5 mt-8 font-semibold hover:border-cyan-500 hover:text-cyan-600 transition">
                        Choose Basic
                    </a>

                    <div class="border-t border-gray-100 my-8"></div>

                    <p class="font-bold text-sm mb-5">What's Included</p>

                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>✓ Online Storefront</li>
                        <li>✓ Responsive Design</li>
                        <li>✓ Product Catalog</li>
                        <li>✓ Product Categories</li>
                        <li>✓ Shopping Cart</li>
                        <li>✓ Order Management</li>
                        <li>✓ Manual Payment Confirmation</li>
                        <li>✓ WhatsApp Integration</li>
                        <li>✓ Basic Admin Dashboard</li>
                    </ul>
                </div>

                <!-- BUSINESS -->
                <div class="relative bg-slate-950 text-white rounded-2xl p-8 shadow-xl shadow-slate-900/10">
                    <span class="absolute -top-3 right-7 bg-cyan-500 text-xs font-bold px-4 py-2 rounded-full">
                        MOST POPULAR
                    </span>

                    <span class="text-sm font-bold text-cyan-400 tracking-widest">BUSINESS</span>

                    <h3 class="text-2xl font-bold mt-3">Business Store</h3>

                    <p class="text-gray-400 text-sm mt-3">
                        Toko online dengan pengelolaan transaksi dan stok lebih lengkap.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold">Rp10 Jt</span>
                        <p class="text-gray-400 text-sm mt-2">21–30 Hari Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center bg-cyan-500 hover:bg-cyan-400 text-white rounded-xl py-3.5 mt-8 font-semibold transition">
                        Choose Business
                    </a>

                    <div class="border-t border-white/10 my-8"></div>

                    <p class="font-bold text-sm mb-5">Everything in Basic, plus:</p>

                    <ul class="space-y-4 text-sm text-gray-300">
                        <li>✓ Advanced Product Management</li>
                        <li>✓ Product Variations</li>
                        <li>✓ Stock Management</li>
                        <li>✓ Customer Management</li>
                        <li>✓ Discount & Voucher</li>
                        <li>✓ Payment Gateway Integration</li>
                        <li>✓ Sales Reports</li>
                        <li>✓ Excel / PDF Export</li>
                        <li>✓ Shipping Cost Integration (Basic)</li>
                        <li>✓ Order Status Tracking</li>
                    </ul>
                </div>

                <!-- ADVANCED -->
                <div class="border border-gray-200 rounded-2xl p-8">
                    <span class="text-sm font-bold text-gray-400 tracking-widest">ADVANCED</span>

                    <h3 class="text-2xl font-bold mt-3">Advanced Commerce</h3>

                    <p class="text-gray-500 text-sm mt-3">
                        Platform e-commerce dengan kebutuhan bisnis yang lebih kompleks.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold text-gray-950">Rp15 Jt+</span>
                        <p class="text-gray-400 text-sm mt-2">30–45 Hari+ Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3.5 mt-8 font-semibold hover:border-cyan-500 hover:text-cyan-600 transition">
                        Contact Us
                    </a>

                    <div class="border-t border-gray-100 my-8"></div>

                    <p class="font-bold text-sm mb-5">Everything in Business, plus:</p>

                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>✓ Advanced Analytics</li>
                        <li>✓ Multi-Warehouse Management</li>
                        <li>✓ Advanced Inventory</li>
                        <li>✓ Automated Shipping Integration</li>
                        <li>✓ Advanced Payment Integration</li>
                        <li>✓ Customer Loyalty System</li>
                        <li>✓ Affiliate / Referral System</li>
                        <li>✓ API Integration</li>
                        <li>✓ Multi-Admin Access</li>
                        <li>✓ Custom Business Workflow</li>
                    </ul>
                </div>

            </div>

            <p class="text-center text-xs text-gray-400 mt-8">
                *Harga merupakan estimasi awal. Biaya payment gateway,
                biaya transaksi, layanan ekspedisi, domain, dan hosting
                tidak termasuk kecuali dinyatakan dalam penawaran.
            </p>
        </div>
        <!-- DEVELOPMENT PROCESS -->
        <div class="mb-24">

            <div class="max-w-2xl mb-12">
                <span class="text-cyan-500 text-sm font-bold tracking-widest">
                    HOW WE WORK
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    From Store Concept to Online Business.
                </h2>

                <p class="text-gray-500 mt-4">
                    Kami memastikan setiap tahapan pengembangan berjalan
                    terstruktur agar toko online siap digunakan.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="border-t-2 border-cyan-500 pt-6">
                    <span class="text-4xl font-bold text-gray-200">01</span>
                    <h3 class="font-bold text-lg mt-5">Discovery</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Memahami model bisnis, produk, alur transaksi,
                        dan kebutuhan toko online.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">Business Analysis</p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">02</span>
                    <h3 class="font-bold text-lg mt-5">Design & Planning</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Mendesain pengalaman belanja, halaman produk,
                        checkout, dan dashboard.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">UI/UX Design</p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">03</span>
                    <h3 class="font-bold text-lg mt-5">Development</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Membangun katalog, transaksi, pembayaran,
                        dan manajemen pesanan.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">Build & Integration</p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">04</span>
                    <h3 class="font-bold text-lg mt-5">Testing & Launch</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Pengujian proses belanja, transaksi,
                        dan peluncuran toko online.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">Quality Assurance</p>
                </div>

            </div>
        </div>
        <!-- FAQ -->
        <div class="grid lg:grid-cols-2 gap-12 mb-24">

            <div>
                <span class="text-cyan-500 text-sm font-bold tracking-widest">
                    FAQ
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    Frequently Asked Questions.
                </h2>

                <p class="text-gray-500 mt-5 leading-relaxed">
                    Beberapa pertanyaan yang sering diajukan sebelum
                    memulai pengembangan toko online.
                </p>
            </div>

            <div class="space-y-5">

                <details class="group border-b border-gray-200 pb-5" open>
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah saya bisa mengelola produk sendiri?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Ya. Tersedia dashboard admin untuk mengelola produk,
                        kategori, harga, stok, foto, dan informasi produk.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah bisa menerima pembayaran online?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Bisa. Payment gateway dapat diintegrasikan sesuai
                        kebutuhan dan paket yang dipilih. Pendaftaran akun
                        serta biaya transaksi mengikuti ketentuan penyedia.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah bisa terintegrasi dengan ekspedisi?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Bisa. Integrasi layanan pengiriman dapat disesuaikan
                        dengan ekspedisi dan penyedia API yang digunakan.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah website toko online bisa dibuka di HP?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Ya. Tampilan toko online dibuat responsive agar
                        pelanggan dapat berbelanja melalui smartphone,
                        tablet, maupun desktop.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah domain dan hosting sudah termasuk?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Domain dan hosting dihitung terpisah sesuai kebutuhan
                        kapasitas dan spesifikasi toko online.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah tersedia maintenance?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Kami menyediakan garansi perbaikan bug selama 30 hari
                        setelah serah terima. Maintenance lanjutan tersedia
                        sebagai layanan tambahan.
                    </p>
                </details>

            </div>
        </div>
        <!-- CTA -->
        <div id="contact" class="relative overflow-hidden bg-slate-950 rounded-3xl p-10 md:p-16 text-center">

            <div class="absolute -top-32 -right-20 w-96 h-96 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-40 -left-20 w-96 h-96 rounded-full border border-white/10"></div>

            <div class="relative max-w-2xl mx-auto">
                <span class="text-cyan-400 text-sm font-bold tracking-widest">
                    START SELLING ONLINE
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-white mt-5">
                    Ready to Launch Your Online Store?
                </h2>

                <p class="text-gray-400 mt-5 leading-relaxed">
                    Wujudkan toko online profesional bersama LokaTech.
                    Ceritakan kebutuhan bisnis Anda dan kami akan membantu
                    membangun solusi e-commerce yang tepat.
                </p>

                <a href="https://api.whatsapp.com/send?phone=+{{ $no_wa->pref_value }}&text=Halo LokaTech Studio, Bisa meminta informasi lebih lanjut?"
                    target="blank"
                    class="inline-flex items-center gap-3 bg-cyan-500 hover:bg-cyan-400 text-white px-8 py-4 rounded-xl mt-9 font-semibold transition">
                    Start Your Project
                    <span>↗</span>
                </a>
            </div>
        </div>
    </div>
</section>


@include('website.footer')

@include('website.header')
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-10 text-xs md:text-sm " aria-label="Breadcrumb">
    <ol class="list-none p-0 inline-flex">
        <li class="flex items-center">
            <a href="#" class="text-gray-500 hover:text-cyan-600">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('service') }}" class="text-gray-500 hover:text-cyan-600">Service</a>
            <span class="mx-2 text-gray-400">/</span>
        </li>
        <li class="text-cyan-600 font-medium" aria-current="page">PWA & Business System</li>
    </ol>
</nav>


<section id="katalog" class="py-5 md:pb-16 bg-white" data-aos="fade-left" data-aos-duration="1500">
    <div class="max-w-7xl mx-auto px-6">

        <!-- HERO SECTION -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-24">

            <div>
                <span class="inline-flex items-center gap-2 text-sm font-bold tracking-widest text-cyan-600 uppercase">
                    <span class="w-8 h-[2px] bg-cyan-500"></span>
                    PWA & Business System
                </span>

                <h1 class="text-4xl md:text-5xl font-bold text-slate-950 mt-6 leading-tight">
                    Smart Business Solutions,
                    <span class="text-cyan-500">Anytime Anywhere.</span>
                </h1>

                <p class="text-gray-500 text-lg leading-relaxed mt-6">
                    Transform your business operations with modern web-based
                    applications. Nikmati kemudahan akses melalui smartphone
                    maupun desktop, dengan fitur instalasi aplikasi dan
                    dukungan offline sesuai kebutuhan bisnis.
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
                        <p class="text-2xl font-bold text-slate-950">21–45</p>
                        <p class="text-sm text-gray-400 mt-1">Hari pengerjaan</p>
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-slate-950">PWA</p>
                        <p class="text-sm text-gray-400 mt-1">Installable App</p>
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-slate-950">30 Hari</p>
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
                                SMART BUSINESS
                            </span>
                        </div>

                        <h2 class="text-4xl md:text-5xl font-bold mt-5">
                            Rp8.000.000
                        </h2>

                        <p class="text-gray-400 mt-3">
                            Harga awal pengembangan PWA & Business System.
                        </p>

                        <div class="border-t border-white/10 my-8"></div>

                        <h3 class="font-semibold mb-5">What's Included</h3>

                        <div class="space-y-4 text-sm text-gray-300">
                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Progressive Web Application
                            </div>

                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Installable on Mobile & Desktop
                            </div>

                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Responsive Interface
                            </div>

                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Business Management Dashboard
                            </div>

                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Offline Capability (Selected Features)
                            </div>

                            <div class="flex gap-3">
                                <span class="text-cyan-400">✓</span>
                                Data Synchronization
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
                <span class="text-cyan-600 text-sm font-bold tracking-widest">
                    BUSINESS SOLUTIONS
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-slate-950 mt-3">
                    One Platform to Manage Your Business.
                </h2>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Kami membangun aplikasi bisnis yang dapat disesuaikan
                    dengan kebutuhan operasional, mulai dari transaksi,
                    pengelolaan stok, hingga administrasi perusahaan.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▣
                    </div>
                    <h3 class="font-bold text-lg text-slate-950">POS & Cashier System</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Sistem kasir digital untuk transaksi penjualan,
                        manajemen produk, stok, dan laporan bisnis.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ◈
                    </div>
                    <h3 class="font-bold text-lg text-slate-950">Inventory Management</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Pengelolaan stok, barang masuk, barang keluar,
                        supplier, dan persediaan secara terintegrasi.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▤
                    </div>
                    <h3 class="font-bold text-lg text-slate-950">Business Management</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Aplikasi untuk mengelola aktivitas operasional
                        dan administrasi bisnis dalam satu sistem.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ◷
                    </div>
                    <h3 class="font-bold text-lg text-slate-950">Booking & Reservation</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Sistem reservasi, jadwal layanan, pemesanan,
                        dan pengelolaan pelanggan.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▦
                    </div>
                    <h3 class="font-bold text-lg text-slate-950">Field Operation System</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Aplikasi untuk pencatatan aktivitas lapangan,
                        monitoring pekerjaan, dan pelaporan operasional.
                    </p>
                </div>

                <div
                    class="border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ⌘
                    </div>
                    <h3 class="font-bold text-lg text-slate-950">Custom Business PWA</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Aplikasi PWA khusus yang dikembangkan mengikuti
                        kebutuhan dan alur kerja bisnis Anda.
                    </p>
                </div>

            </div>
        </div>


        <!-- PWA ADVANTAGES -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-24">

            <div>
                <span class="text-cyan-600 text-sm font-bold tracking-widest">
                    WHY PROGRESSIVE WEB APP
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-slate-950 mt-4">
                    The Power of Web, The Experience of an App.
                </h2>

                <p class="text-gray-500 leading-relaxed mt-5">
                    PWA menggabungkan kemudahan website dengan pengalaman
                    penggunaan aplikasi. Pengguna dapat memasang aplikasi
                    pada perangkat tanpa harus melalui app store.
                </p>

                <div class="space-y-6 mt-9">

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-950">Installable Application</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Aplikasi dapat dipasang di perangkat yang mendukung
                                instalasi PWA dan diakses melalui home screen.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-950">Offline Capabilities</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Fitur tertentu tetap dapat digunakan ketika
                                koneksi internet terputus, sesuai rancangan aplikasi.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-950">Automatic Synchronization</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Data yang tersimpan secara lokal dapat disinkronkan
                                kembali ketika koneksi tersedia.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-950">Cross-Platform Access</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Dapat digunakan melalui browser di berbagai
                                perangkat yang kompatibel.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-950">Centralized Management</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Kelola data, pengguna, transaksi, dan operasional
                                melalui satu dashboard.
                            </p>
                        </div>
                    </div>

                </div>
            </div>


            <!-- PWA PREVIEW -->
            <div class="bg-slate-950 rounded-3xl p-5 md:p-8">

                <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">

                    <!-- Header -->
                    <div class="flex justify-between items-center border-b border-gray-100 px-5 py-4">
                        <div>
                            <p class="font-bold text-gray-900">Business App</p>
                            <p class="text-xs text-gray-400 mt-1">Management Dashboard</p>
                        </div>

                        <div class="w-9 h-9 rounded-full bg-cyan-50 text-cyan-600 flex items-center justify-center">
                            ◈
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="p-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xs text-gray-400">Welcome back!</p>
                                <h3 class="text-xl font-bold text-slate-950 mt-1">
                                    Business Overview
                                </h3>
                            </div>

                            <span class="text-xs bg-cyan-50 text-cyan-600 px-3 py-2 rounded-full font-semibold">
                                ● Online
                            </span>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-3 mt-6">

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-xs text-gray-400">Total Sales</p>
                                <p class="text-2xl font-bold mt-2 text-slate-950">Rp12,5M</p>
                                <p class="text-xs text-cyan-600 mt-2">+12.5%</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-xs text-gray-400">Transactions</p>
                                <p class="text-2xl font-bold mt-2 text-slate-950">256</p>
                                <p class="text-xs text-cyan-600 mt-2">+8.2%</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-xs text-gray-400">Products</p>
                                <p class="text-2xl font-bold mt-2 text-slate-950">1,284</p>
                                <p class="text-xs text-gray-400 mt-2">Total Items</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-xs text-gray-400">Customers</p>
                                <p class="text-2xl font-bold mt-2 text-slate-950">856</p>
                                <p class="text-xs text-gray-400 mt-2">Registered Users</p>
                            </div>

                        </div>

                        <!-- Activities -->
                        <div class="mt-7">
                            <div class="flex justify-between items-center">
                                <p class="font-bold text-sm text-gray-900">Recent Activities</p>
                                <span class="text-xs text-cyan-600">View All ↗</span>
                            </div>

                            <div class="space-y-4 mt-5">

                                <div class="flex justify-between items-center">
                                    <div class="flex gap-3 items-center">
                                        <div
                                            class="w-9 h-9 bg-cyan-50 rounded-lg flex items-center justify-center text-cyan-600">
                                            ✓
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-800">New Transaction</p>
                                            <p class="text-[10px] text-gray-400">Today, 10:30 AM</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-800">+Rp250K</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <div class="flex gap-3 items-center">
                                        <div
                                            class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500">
                                            ◈
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-800">Stock Updated</p>
                                            <p class="text-[10px] text-gray-400">Today, 09:45 AM</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-400">Updated</span>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- App Status -->
                    <div class="border-t border-gray-100 bg-cyan-50 p-4 flex items-center gap-3">
                        <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center text-cyan-600">
                            ↓
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-950">Install Business App</p>
                            <p class="text-[10px] text-gray-500 mt-1">Access directly from your device.</p>
                        </div>
                        <span class="ml-auto text-xs font-bold text-cyan-600">Install ↗</span>
                    </div>

                </div>
            </div>
        </div>


        <!-- PRICING -->
        <div id="pricing" class="mb-24">

            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-cyan-600 text-sm font-bold tracking-widest">
                    INVESTMENT & PRICING
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-slate-950 mt-4">
                    Find the Right Business Solution.
                </h2>

                <p class="text-gray-500 mt-4">
                    Pilih paket pengembangan aplikasi sesuai kebutuhan
                    operasional dan skala bisnis Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 items-stretch">

                <!-- STARTER -->
                <div class="border border-gray-200 rounded-2xl p-8">

                    <span class="text-sm font-bold text-gray-400 tracking-widest">
                        STARTER
                    </span>

                    <h3 class="text-2xl font-bold mt-3">PWA Starter</h3>

                    <p class="text-gray-500 text-sm mt-3">
                        Aplikasi bisnis sederhana untuk memulai digitalisasi.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold text-slate-950">Rp8 Jt</span>
                        <p class="text-gray-400 text-sm mt-2">21 Hari Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3.5 mt-8 font-semibold hover:border-cyan-500 hover:text-cyan-600 transition">
                        Choose Starter
                    </a>

                    <div class="border-t border-gray-100 my-8"></div>

                    <p class="font-bold text-sm mb-5">What's Included</p>

                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>✓ Progressive Web App</li>
                        <li>✓ Responsive Interface</li>
                        <li>✓ Installable Application</li>
                        <li>✓ Basic Admin Dashboard</li>
                        <li>✓ Login & Authentication</li>
                        <li>✓ Basic Data Management</li>
                        <li>✓ Single User Role</li>
                        <li>✓ Basic Offline Access</li>
                        <li>✓ Basic Reporting</li>
                    </ul>
                </div>


                <!-- BUSINESS -->
                <div class="relative bg-slate-950 text-white rounded-2xl p-8 shadow-xl shadow-slate-900/10">

                    <span class="absolute -top-3 right-7 bg-cyan-500 text-xs font-bold px-4 py-2 rounded-full">
                        MOST POPULAR
                    </span>

                    <span class="text-sm font-bold text-cyan-400 tracking-widest">
                        BUSINESS
                    </span>

                    <h3 class="text-2xl font-bold mt-3">Business System</h3>

                    <p class="text-gray-400 text-sm mt-3">
                        Aplikasi operasional bisnis dengan fitur yang lebih lengkap.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold">Rp12 Jt</span>
                        <p class="text-gray-400 text-sm mt-2">30–45 Hari Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center bg-cyan-500 hover:bg-cyan-400 text-white rounded-xl py-3.5 mt-8 font-semibold transition">
                        Choose Business
                    </a>

                    <div class="border-t border-white/10 my-8"></div>

                    <p class="font-bold text-sm mb-5">Everything in Starter, plus:</p>

                    <ul class="space-y-4 text-sm text-gray-300">
                        <li>✓ Multiple User Roles</li>
                        <li>✓ Advanced Dashboard</li>
                        <li>✓ Business Data Management</li>
                        <li>✓ Offline Data Storage</li>
                        <li>✓ Automatic Data Synchronization</li>
                        <li>✓ Transaction Management</li>
                        <li>✓ Inventory Management</li>
                        <li>✓ Advanced Reporting</li>
                        <li>✓ Excel / PDF Export</li>
                        <li>✓ Activity Logs</li>
                    </ul>
                </div>


                <!-- ADVANCED -->
                <div class="border border-gray-200 rounded-2xl p-8">

                    <span class="text-sm font-bold text-gray-400 tracking-widest">
                        ADVANCED
                    </span>

                    <h3 class="text-2xl font-bold mt-3">Advanced Business</h3>

                    <p class="text-gray-500 text-sm mt-3">
                        Sistem bisnis terintegrasi dengan kebutuhan operasional kompleks.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold text-slate-950">Rp20 Jt+</span>
                        <p class="text-gray-400 text-sm mt-2">45–60 Hari+ Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3.5 mt-8 font-semibold hover:border-cyan-500 hover:text-cyan-600 transition">
                        Contact Us
                    </a>

                    <div class="border-t border-gray-100 my-8"></div>

                    <p class="font-bold text-sm mb-5">Everything in Business, plus:</p>

                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>✓ Advanced Offline Capabilities</li>
                        <li>✓ Complex Data Synchronization</li>
                        <li>✓ Multi-Branch Management</li>
                        <li>✓ Advanced Business Workflow</li>
                        <li>✓ API Integration</li>
                        <li>✓ Advanced Access Control</li>
                        <li>✓ Custom Analytics & Reports</li>
                        <li>✓ Multi-Device Support</li>
                        <li>✓ Performance Optimization</li>
                        <li>✓ Custom Business Features</li>
                    </ul>
                </div>

            </div>

            <p class="text-center text-xs text-gray-400 mt-8">
                *Harga merupakan estimasi awal. Biaya hosting, domain,
                layanan pihak ketiga, dan perangkat tambahan tidak termasuk
                kecuali dinyatakan dalam penawaran.
            </p>
        </div>


        <!-- DEVELOPMENT PROCESS -->
        <div class="mb-24">

            <div class="max-w-2xl mb-12">
                <span class="text-cyan-600 text-sm font-bold tracking-widest">
                    HOW WE WORK
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-slate-950 mt-4">
                    From Business Needs to Smart Solutions.
                </h2>

                <p class="text-gray-500 mt-4">
                    Proses pengembangan dilakukan secara terstruktur
                    untuk memastikan aplikasi sesuai dengan kebutuhan bisnis.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="border-t-2 border-cyan-500 pt-6">
                    <span class="text-4xl font-bold text-gray-200">01</span>
                    <h3 class="font-bold text-lg mt-5">Discovery</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Memahami kebutuhan bisnis, aktivitas operasional,
                        dan fitur aplikasi.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">
                        Business Analysis
                    </p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">02</span>
                    <h3 class="font-bold text-lg mt-5">Design & Planning</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Merancang UI/UX, struktur database,
                        dan arsitektur aplikasi.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">
                        UI/UX & Architecture
                    </p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">03</span>
                    <h3 class="font-bold text-lg mt-5">Development</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Membangun aplikasi, fitur bisnis,
                        offline storage, dan sinkronisasi data.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">
                        Build & Integration
                    </p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">04</span>
                    <h3 class="font-bold text-lg mt-5">Testing & Launch</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Pengujian aplikasi, sinkronisasi,
                        deployment, dan serah terima.
                    </p>
                    <p class="text-xs text-cyan-600 font-semibold mt-5">
                        Quality Assurance
                    </p>
                </div>

            </div>
        </div>


        <!-- FAQ -->
        <div class="grid lg:grid-cols-2 gap-12 mb-24">

            <div>
                <span class="text-cyan-600 text-sm font-bold tracking-widest">
                    FAQ
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-slate-950 mt-4">
                    Frequently Asked Questions.
                </h2>

                <p class="text-gray-500 mt-5 leading-relaxed">
                    Temukan jawaban atas pertanyaan umum mengenai
                    Progressive Web Application dan Business System.
                </p>
            </div>

            <div class="space-y-5">

                <details class="group border-b border-gray-200 pb-5" open>
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apa itu Progressive Web App (PWA)?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        PWA adalah aplikasi berbasis web yang dapat dipasang
                        pada perangkat dan memberikan pengalaman penggunaan
                        seperti aplikasi mobile melalui browser yang mendukung.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah aplikasi bisa digunakan tanpa internet?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Bisa untuk fitur yang dirancang mendukung mode offline.
                        Data dapat disimpan secara lokal dan disinkronkan kembali
                        ketika koneksi internet tersedia.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah PWA harus di-download dari Play Store?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Tidak. PWA dapat dipasang langsung dari browser
                        yang mendukung fitur instalasi tanpa harus melalui
                        Play Store atau App Store.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah data bisa digunakan di beberapa perangkat?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Bisa. Data dapat disinkronkan melalui server sehingga
                        pengguna dapat mengakses data yang sama dari beberapa
                        perangkat sesuai hak aksesnya.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah aplikasi bisa dikembangkan sesuai kebutuhan?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Ya. Aplikasi dapat dikembangkan secara custom
                        mengikuti alur kerja, kebutuhan fitur, dan proses
                        operasional bisnis.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah tersedia maintenance?
                        <span class="text-cyan-500 group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Tersedia garansi perbaikan bug selama 30 hari
                        setelah serah terima. Maintenance dan pengembangan
                        fitur tambahan tersedia sebagai layanan terpisah.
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
                    BUILD YOUR SMART BUSINESS
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-white mt-5">
                    Ready to Make Your Business Smarter?
                </h2>

                <p class="text-gray-400 mt-5 leading-relaxed">
                    Tingkatkan efisiensi bisnis melalui aplikasi digital
                    yang dirancang sesuai kebutuhan Anda.
                    Mari bangun solusi bisnis bersama LokaTech.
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

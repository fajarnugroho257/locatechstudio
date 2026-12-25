@include('website.header')
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-10 text-xs md:text-sm " aria-label="Breadcrumb">
    <ol class="list-none p-0 inline-flex">
        <li class="flex items-center">
            <a href="#" class="text-gray-500 hover:text-cyan-600">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('service') }}" class="text-gray-500 hover:text-cyan-600">Service</a>
            <span class="mx-2 text-gray-400">/</span>
        </li>
        <li class="text-cyan-600 font-medium" aria-current="page">Web Application</li>
    </ol>
</nav>

<section class="bg-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-6">

        <!-- HERO SECTION -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-24">

            <div>
                <span class="inline-flex items-center gap-2 text-sm font-bold tracking-widest text-cyan uppercase">
                    <span class="w-8 h-[2px] bg-cyan"></span>
                    Web Application Development
                </span>

                <h1 class="text-4xl md:text-5xl font-bold text-gray-950 mt-6 leading-tight">
                    Powerful Web Applications for
                    <span class="text-cyan">Smarter Business.</span>
                </h1>

                <p class="text-gray-500 text-lg leading-relaxed mt-6">
                    Tingkatkan efisiensi operasional bisnis dengan aplikasi web
                    yang dirancang sesuai kebutuhan. Dari pengelolaan data,
                    otomatisasi proses, hingga sistem manajemen bisnis yang
                    terintegrasi.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#pricing"
                        class="bg-slate-950 text-white px-7 py-4 rounded-xl font-semibold hover:bg-cyan transition">
                        Explore Packages ↗
                    </a>

                    <a href="#contact"
                        class="border border-gray-200 px-7 py-4 rounded-xl font-semibold hover:border-cyan-500 hover:text-cyan transition">
                        Konsultasi Gratis
                    </a>
                </div>

                <div class="flex flex-wrap gap-8 mt-10 pt-8 border-t border-gray-100">
                    <div>
                        <p class="text-2xl font-bold text-gray-950">21–45</p>
                        <p class="text-sm text-gray-400 mt-1">Hari pengerjaan</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-950">100%</p>
                        <p class="text-sm text-gray-400 mt-1">Custom Development</p>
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
                            <span class="bg-cyan/20 text-cyan text-xs font-bold px-3 py-2 rounded-full">
                                CUSTOM SOLUTION
                            </span>
                        </div>

                        <h2 class="text-4xl md:text-5xl font-bold mt-5">
                            Rp8.000.000
                        </h2>

                        <p class="text-gray-400 mt-3">
                            Harga awal pengembangan aplikasi web.
                        </p>

                        <div class="border-t border-white/10 my-8"></div>

                        <h3 class="font-semibold mb-5">What's Included</h3>

                        <div class="space-y-4 text-sm text-gray-300">
                            <div class="flex gap-3">
                                <span class="text-cyan">✓</span>
                                Custom Application Development
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan">✓</span>
                                Database Design & Management
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan">✓</span>
                                Admin Dashboard
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan">✓</span>
                                User Authentication & Access Control
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan">✓</span>
                                Responsive Interface
                            </div>
                            <div class="flex gap-3">
                                <span class="text-cyan">✓</span>
                                Testing & Deployment
                            </div>
                        </div>

                        <a href="#pricing"
                            class="block text-center bg-cyan hover:bg-cyan-400 transition text-white font-semibold py-4 rounded-xl mt-9">
                            View Pricing Plans ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>


        <!-- SOLUTION SECTION -->
        <div class="mb-24">
            <div class="max-w-2xl mb-10">
                <span class="text-cyan text-sm font-bold tracking-widest">
                    WHAT WE BUILD
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-3">
                    Digital Solutions for Every Business Need.
                </h2>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Kami mengembangkan berbagai aplikasi web untuk membantu
                    bisnis mengelola proses kerja secara lebih cepat, terstruktur,
                    dan efisien.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div
                    class="group border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ◈
                    </div>
                    <h3 class="font-bold text-lg text-gray-950">Management System</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Sistem untuk mengelola operasional, administrasi,
                        dan aktivitas bisnis dalam satu platform.
                    </p>
                </div>

                <div
                    class="group border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▦
                    </div>
                    <h3 class="font-bold text-lg text-gray-950">Inventory System</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Pengelolaan stok, barang masuk, barang keluar,
                        supplier, dan laporan persediaan.
                    </p>
                </div>

                <div
                    class="group border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ▤
                    </div>
                    <h3 class="font-bold text-lg text-gray-950">HR Management</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Sistem manajemen karyawan, absensi, cuti,
                        penggajian, dan administrasi SDM.
                    </p>
                </div>

                <div
                    class="group border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ◫
                    </div>
                    <h3 class="font-bold text-lg text-gray-950">Information System</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Aplikasi pengelolaan informasi, data, dokumen,
                        dan proses administrasi.
                    </p>
                </div>

                <div
                    class="group border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ◷
                    </div>
                    <h3 class="font-bold text-lg text-gray-950">Booking & Reservation</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Sistem reservasi, penjadwalan, pemesanan,
                        dan manajemen pelanggan.
                    </p>
                </div>

                <div
                    class="group border border-gray-200 rounded-2xl p-7 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/5 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center text-2xl mb-6">
                        ⌘
                    </div>
                    <h3 class="font-bold text-lg text-gray-950">Custom Business App</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-3">
                        Aplikasi khusus yang dirancang mengikuti alur
                        dan kebutuhan operasional bisnis Anda.
                    </p>
                </div>

            </div>
        </div>


        <!-- FEATURES -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-24">

            <div>
                <span class="text-cyan text-sm font-bold tracking-widest">
                    CORE FEATURES
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    Everything You Need to Manage Your Business.
                </h2>

                <p class="text-gray-500 leading-relaxed mt-5">
                    Setiap aplikasi dikembangkan dengan memperhatikan kebutuhan
                    pengguna, keamanan data, kemudahan penggunaan, dan skalabilitas.
                </p>

                <div class="space-y-6 mt-9">

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-950">User & Role Management</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pengaturan pengguna dan hak akses berdasarkan peran.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-950">Dashboard & Reporting</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Visualisasi data, statistik, dan laporan bisnis.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-950">Database Management</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Struktur database yang terorganisir dan efisien.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-950">API Integration</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Integrasi dengan layanan dan sistem pihak ketiga.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div
                            class="w-10 h-10 shrink-0 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan">
                            ✓
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-950">Security & Data Protection</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Validasi, autentikasi, dan perlindungan data aplikasi.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Dashboard Preview -->
            <div class="bg-slate-950 rounded-3xl p-5 md:p-8">
                <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">

                    <div class="flex items-center justify-between border-b border-gray-100 p-5">
                        <div>
                            <p class="font-bold text-gray-900">Business Dashboard</p>
                            <p class="text-xs text-gray-400 mt-1">Overview & Analytics</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-cyan-50 text-cyan flex items-center justify-center">
                            ◈
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 p-4">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-400">Total Users</p>
                            <p class="text-2xl font-bold mt-2 text-gray-900">1,284</p>
                            <p class="text-xs text-cyan mt-2">+12.5%</p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-400">Transactions</p>
                            <p class="text-2xl font-bold mt-2 text-gray-900">856</p>
                            <p class="text-xs text-cyan mt-2">+8.2%</p>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-5">
                            <p class="text-sm font-bold text-gray-800">Performance Overview</p>
                            <span class="text-xs text-gray-400">This Year</span>
                        </div>

                        <div class="h-36 flex items-end gap-3 border-b border-gray-100 pb-2">
                            <div class="flex-1 bg-cyan-100 rounded-t-md h-[35%]"></div>
                            <div class="flex-1 bg-cyan-200 rounded-t-md h-[50%]"></div>
                            <div class="flex-1 bg-cyan-300 rounded-t-md h-[42%]"></div>
                            <div class="flex-1 bg-cyan-400 rounded-t-md h-[70%]"></div>
                            <div class="flex-1 bg-cyan rounded-t-md h-[60%]"></div>
                            <div class="flex-1 bg-cyan-600 rounded-t-md h-[90%]"></div>
                            <div class="flex-1 bg-cyan rounded-t-md h-[78%]"></div>
                        </div>

                        <div class="flex justify-between text-[10px] text-gray-400 mt-3">
                            <span>Jan</span>
                            <span>Feb</span>
                            <span>Mar</span>
                            <span>Apr</span>
                            <span>May</span>
                            <span>Jun</span>
                            <span>Jul</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 p-4">
                        <div class="flex justify-between text-xs">
                            <span class="font-semibold text-gray-800">Recent Activities</span>
                            <span class="text-cyan">View All ↗</span>
                        </div>
                        <div class="flex items-center justify-between mt-4 text-xs">
                            <span class="text-gray-500">New user registered</span>
                            <span class="text-gray-400">Today</span>
                        </div>
                        <div class="flex items-center justify-between mt-3 text-xs">
                            <span class="text-gray-500">Transaction completed</span>
                            <span class="text-gray-400">Today</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <!-- PRICING -->
        <div id="pricing" class="mb-24">

            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-cyan text-sm font-bold tracking-widest">
                    INVESTMENT & PRICING
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    Find the Right Solution for Your Business.
                </h2>

                <p class="text-gray-500 mt-4">
                    Pilih paket pengembangan sesuai kebutuhan sistem dan
                    kompleksitas operasional bisnis Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 items-stretch">

                <!-- STARTER -->
                <div class="border border-gray-200 rounded-2xl p-8">
                    <span class="text-sm font-bold text-gray-400 tracking-widest">
                        STARTER
                    </span>

                    <h3 class="text-2xl font-bold mt-3">Starter Application</h3>

                    <p class="text-gray-500 text-sm mt-3">
                        Solusi aplikasi dasar untuk memulai digitalisasi bisnis.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold text-gray-950">Rp8 Jt</span>
                        <p class="text-gray-400 text-sm mt-2">21 Hari Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3.5 mt-8 font-semibold hover:border-cyan-500 hover:text-cyan transition">
                        Choose Starter
                    </a>

                    <div class="border-t border-gray-100 my-8"></div>

                    <p class="font-bold text-sm mb-5">What's Included</p>

                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>✓ Custom Web Application</li>
                        <li>✓ Login & Authentication</li>
                        <li>✓ Admin Dashboard</li>
                        <li>✓ Basic CRUD Management</li>
                        <li>✓ Single User Role</li>
                        <li>✓ Database Integration</li>
                        <li>✓ Responsive Interface</li>
                        <li>✓ Basic Reporting</li>
                    </ul>
                </div>

                <!-- BUSINESS -->
                <div class="relative bg-slate-950 text-white rounded-2xl p-8 shadow-xl shadow-slate-900/10">
                    <span class="absolute -top-3 right-7 bg-cyan text-xs font-bold px-4 py-2 rounded-full">
                        MOST POPULAR
                    </span>

                    <span class="text-sm font-bold text-cyan tracking-widest">
                        BUSINESS
                    </span>

                    <h3 class="text-2xl font-bold mt-3">Business Application</h3>

                    <p class="text-gray-400 text-sm mt-3">
                        Sistem terintegrasi untuk mendukung operasional bisnis.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold">Rp15 Jt</span>
                        <p class="text-gray-400 text-sm mt-2">30–45 Hari Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center bg-cyan hover:bg-cyan-400 text-white rounded-xl py-3.5 mt-8 font-semibold transition">
                        Choose Business
                    </a>

                    <div class="border-t border-white/10 my-8"></div>

                    <p class="font-bold text-sm mb-5">Everything in Starter, plus:</p>

                    <ul class="space-y-4 text-sm text-gray-300">
                        <li>✓ Multiple User Roles</li>
                        <li>✓ Advanced Dashboard</li>
                        <li>✓ Advanced Data Management</li>
                        <li>✓ Advanced Reporting</li>
                        <li>✓ Excel / PDF Export</li>
                        <li>✓ Workflow Management</li>
                        <li>✓ API Integration (Basic)</li>
                        <li>✓ Activity Logs</li>
                        <li>✓ Advanced Search & Filter</li>
                    </ul>
                </div>

                <!-- ENTERPRISE -->
                <div class="border border-gray-200 rounded-2xl p-8">
                    <span class="text-sm font-bold text-gray-400 tracking-widest">
                        ENTERPRISE
                    </span>

                    <h3 class="text-2xl font-bold mt-3">Custom Enterprise</h3>

                    <p class="text-gray-500 text-sm mt-3">
                        Sistem kompleks dengan kebutuhan khusus dan integrasi.
                    </p>

                    <div class="mt-7">
                        <span class="text-3xl font-bold text-gray-950">Rp25 Jt+</span>
                        <p class="text-gray-400 text-sm mt-2">45–60 Hari+ Pengerjaan</p>
                    </div>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3.5 mt-8 font-semibold hover:border-cyan-500 hover:text-cyan transition">
                        Contact Us
                    </a>

                    <div class="border-t border-gray-100 my-8"></div>

                    <p class="font-bold text-sm mb-5">Everything in Business, plus:</p>

                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>✓ Advanced Business Workflow</li>
                        <li>✓ Complex Business Logic</li>
                        <li>✓ Multi-Branch Management</li>
                        <li>✓ Third-Party API Integration</li>
                        <li>✓ Advanced Access Control</li>
                        <li>✓ Custom Reports & Analytics</li>
                        <li>✓ Data Migration</li>
                        <li>✓ Performance Optimization</li>
                        <li>✓ Dedicated Technical Support</li>
                    </ul>
                </div>

            </div>

            <p class="text-center text-xs text-gray-400 mt-8">
                *Harga merupakan estimasi awal. Penawaran akhir disesuaikan
                dengan kebutuhan, jumlah modul, dan kompleksitas sistem.
            </p>
        </div>


        <!-- DEVELOPMENT PROCESS -->
        <div class="mb-24">

            <div class="max-w-2xl mb-12">
                <span class="text-cyan text-sm font-bold tracking-widest">
                    HOW WE WORK
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    From Idea to Application.
                </h2>

                <p class="text-gray-500 mt-4">
                    Proses pengembangan terstruktur untuk memastikan aplikasi
                    sesuai kebutuhan bisnis Anda.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="border-t-2 border-cyan-500 pt-6">
                    <span class="text-4xl font-bold text-gray-200">01</span>
                    <h3 class="font-bold text-lg mt-5">Discovery</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Memahami kebutuhan bisnis, alur kerja, dan fitur
                        yang diperlukan.
                    </p>
                    <p class="text-xs text-cyan font-semibold mt-5">
                        Requirement Analysis
                    </p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">02</span>
                    <h3 class="font-bold text-lg mt-5">Design & Planning</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Menyusun struktur database, UI/UX, dan arsitektur
                        aplikasi.
                    </p>
                    <p class="text-xs text-cyan font-semibold mt-5">
                        UI/UX & Architecture
                    </p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">03</span>
                    <h3 class="font-bold text-lg mt-5">Development</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Proses coding, implementasi fitur, dan integrasi
                        sistem.
                    </p>
                    <p class="text-xs text-cyan font-semibold mt-5">
                        Build & Integration
                    </p>
                </div>

                <div class="border-t-2 border-gray-200 pt-6">
                    <span class="text-4xl font-bold text-gray-200">04</span>
                    <h3 class="font-bold text-lg mt-5">Testing & Launch</h3>
                    <p class="text-gray-500 text-sm mt-3 leading-relaxed">
                        Pengujian, perbaikan, deployment, dan serah terima
                        aplikasi.
                    </p>
                    <p class="text-xs text-cyan font-semibold mt-5">
                        Quality Assurance
                    </p>
                </div>

            </div>
        </div>


        <!-- FAQ -->
        <div class="grid lg:grid-cols-2 gap-12 mb-24">

            <div>
                <span class="text-cyan text-sm font-bold tracking-widest">
                    FAQ
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-gray-950 mt-4">
                    Frequently Asked Questions.
                </h2>

                <p class="text-gray-500 mt-5 leading-relaxed">
                    Masih memiliki pertanyaan sebelum memulai proyek?
                    Berikut beberapa hal yang sering ditanyakan klien kami.
                </p>
            </div>

            <div class="space-y-5">

                <details class="group border-b border-gray-200 pb-5" open>
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Berapa lama proses pengembangan aplikasi?
                        <span class="text-cyan group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Estimasi pengerjaan mulai dari 21 hingga 60 hari kerja,
                        tergantung jumlah fitur, modul, dan kompleksitas aplikasi.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah aplikasi bisa dibuat sesuai kebutuhan?
                        <span class="text-cyan group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Ya. Setiap aplikasi dikembangkan berdasarkan kebutuhan,
                        alur kerja, dan proses bisnis klien.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah bisa diakses melalui smartphone?
                        <span class="text-cyan group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Ya. Aplikasi dirancang responsive agar dapat digunakan
                        melalui desktop, tablet, maupun smartphone.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah tersedia maintenance setelah aplikasi selesai?
                        <span class="text-cyan group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Kami menyediakan garansi perbaikan bug selama 30 hari.
                        Maintenance dan pengembangan fitur lanjutan dapat
                        menggunakan layanan terpisah.
                    </p>
                </details>

                <details class="group border-b border-gray-200 pb-5">
                    <summary class="flex justify-between gap-4 cursor-pointer font-semibold text-gray-900 list-none">
                        Apakah domain dan hosting sudah termasuk?
                        <span class="text-cyan group-open:rotate-45 transition text-xl">+</span>
                    </summary>
                    <p class="text-sm text-gray-500 leading-relaxed mt-4">
                        Domain, hosting, VPS, dan layanan pihak ketiga
                        dihitung terpisah sesuai kebutuhan infrastruktur aplikasi.
                    </p>
                </details>

            </div>
        </div>


        <!-- CTA -->
        <div id="contact" class="relative overflow-hidden bg-slate-950 rounded-3xl p-10 md:p-16 text-center">

            <div class="absolute -top-32 -right-20 w-96 h-96 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-40 -left-20 w-96 h-96 rounded-full border border-white/10"></div>

            <div class="relative max-w-2xl mx-auto">
                <span class="text-cyan text-sm font-bold tracking-widest">
                    LET'S BUILD YOUR SYSTEM
                </span>

                <h2 class="text-3xl md:text-4xl font-bold text-white mt-5">
                    Have a Business Idea?
                    Let's Make It Happen.
                </h2>

                <p class="text-gray-400 mt-5 leading-relaxed">
                    Ceritakan kebutuhan sistem bisnis Anda.
                    Kami siap membantu merancang dan mengembangkan
                    solusi digital yang tepat untuk bisnis Anda.
                </p>

                <a href="https://api.whatsapp.com/send?phone=+{{ $no_wa->pref_value }}&text=Halo LokaTech Studio, Bisa meminta informasi lebih lanjut?"
                    target="blank"
                    class="inline-flex items-center gap-3 bg-cyan hover:bg-cyan-400 text-white px-8 py-4 rounded-xl mt-9 font-semibold transition">
                    Start Your Project
                    <span>↗</span>
                </a>
            </div>
        </div>

    </div>
</section>


@include('website.footer')

@include('website.header')
{{-- <header class="">
    <div style="background-image: url('/images/hero-6.png')" class="bg-cover bg-center h-[250px] lg:h-[630px] pt-24 lg:pt-[350px]">
        <div class="bg-green-800/80 lg:bg-green-800/90 w-fit py-2 px-3 rounded-sm md:rounded-md lg:rounded-lg transparan text-white ml-2 md:ml-16 lg:ml-40">
            <h1 class="text-lg max-w-72 md:max-w-80 lg:max-w-[550px] md:text-xl lg:text-4xl font-serif leading-5 md:leading-6 lg:leading-tight">Cabai Segar Pilihan Petani Lokal. Kualitas Pedas Terbaik Siap Kirim ke Seluruh Jawa & Bali</h1>
            <p class="text-[9px] md:text-xs lg:text-sm mt-1">Jaminan Panen Hari Ini, Dikirim Hari Ini. Segar Sampai di Dapur Anda.</p>
        </div>
        <div class="my-1 bg-red-800/80 w-fit py-1 px-3 rounded-sm  transparan text-white ml-2 md:ml-16 lg:ml-40">
            <h1 class="text-[9px] md:text-xs lg:text-sm max-w-60 md:max-w-60 lg:max-w-[460px] leading-5 md:leading-6 lg:leading-tight">Cek Harga Hari Ini</h1>
        </div>
        <div class="ml-2 md:ml-16 lg:ml-40 text-white flex gap-1 text-[9px] md:text-xs lg:text-sm">
            <div>- Jaminan Kualitas</div>
            <div>- Pengiriman Cepat</div>
            <div>- Harga Terbaik</div>
        </div>
    </div>
</header> --}}
{{-- <header class="relative bg-white overflow-hidden">
    <div class="absolute top-0 right-0 -translate-y-12 translate-x-12 blur-3xl opacity-20 pointer-events-none">
        <div class="aspect-square w-[500px] bg-red-600 rounded-full"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8 lg:py-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12">

            <div class="lg:w-1/2 text-center lg:text-left">
                <span
                    class="inline-block px-4 py-1.5 mb-6 text-sm font-semibold tracking-wide text-red-600 uppercase bg-red-50 rounded-full"
                    data-aos="fade-left" data-aos-duration="1500">
                    Partner B2B Terpercaya
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6"
                    data-aos="fade-left" data-aos-duration="1500">
                    Suplai Cabai Segar Langsung dari <span class="text-red-600">Sumbernya.</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-600 leading-relaxed mb-8" data-aos="fade-right"
                    data-aos-duration="1500">
                    <strong class="text-gray-900">Putra Cabe</strong> adalah perusahaan yang bergerak di bidang
                    perdagangan dan distribusi cabai segar untuk kebutuhan pasar B2B seperti pedagang besar, restoran,
                    UMKM kuliner, dan industri makanan.
                </p>

                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="#cta"
                        class="px-8 py-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition duration-300 shadow-lg shadow-red-200 text-center">
                        Pesan Sekarang
                    </a>
                    <a href="{{ route('katalog') }}"
                        class="px-8 py-4 bg-white border-2 border-gray-200 hover:border-red-600 text-gray-700 hover:text-red-600 font-bold rounded-xl transition duration-300 text-center">
                        Katalog Produk
                    </a>
                </div>

                <div class="mt-10 pt-10 border-t border-gray-200 grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">100%</p>
                        <p class="text-sm text-gray-500">Cabai Segar</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">Kontinyu</p>
                        <p class="text-sm text-gray-500">Stok Aman</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">B2B</p>
                        <p class="text-sm text-gray-500">Harga Kompetitif</p>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl" data-aos="fade-left"
                    data-aos-duration="1500">
                    <div class="swiper mySwiperbanner">
                        <div class="swiper-wrapper">
                            @foreach ($rs_banner as $banner)
                                <div class="swiper-slide ">
                                    <img src="{{ asset($banner->banner_path) }}" alt="{{ $banner->banner_title }}"
                                        class="w-full h-[400px] lg:h-[550px] object-cover" loading="lazy" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="absolute inset-0 bg-linear-to-t from-black/40 to-transparent"></div>
                </div>
                <div
                    class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl hidden md:block max-w-[240px]">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Kualitas Terjamin</p>
                            <p class="text-xs text-gray-500">Lolos kontrol kualitas ketat</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header> --}}
<!-- NAVBAR -->
{{-- <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-slate-100">
    <nav class="max-w-7xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between">

        <a href="#" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-navy rounded-xl flex items-center justify-center">
                <span class="text-cyan font-heading font-extrabold text-2xl">L</span>
            </div>

            <div>
                <h1 class="font-heading text-xl font-extrabold tracking-tight">
                    Loka<span class="text-cyan">Tech.</span>
                </h1>
                <p class="text-[9px] tracking-[2px] text-slate-400 uppercase">
                    Digital Development Studio
                </p>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
            <a href="#home" class="hover:text-cyan transition">Home</a>
            <a href="#services" class="hover:text-cyan transition">Services</a>
            <a href="#portfolio" class="hover:text-cyan transition">Portfolio</a>
            <a href="#about" class="hover:text-cyan transition">About</a>
            <a href="#contact" class="hover:text-cyan transition">Contact</a>
        </div>

        <a href="#contact"
            class="hidden md:inline-flex items-center gap-2 bg-navy text-white px-5 py-3 rounded-lg text-sm font-semibold hover:bg-cyan transition">
            Let's Talk
            <span>↗</span>
        </a>

        <button id="menuButton" class="md:hidden text-navy text-2xl" aria-label="Buka menu" aria-expanded="false">
            ☰
        </button>
    </nav>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="hidden md:hidden px-6 pb-5 bg-white border-t border-slate-100">
        <div class="flex flex-col gap-4 text-sm font-medium">
            <a href="#home">Home</a>
            <a href="#services">Services</a>
            <a href="#portfolio">Portfolio</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
    </div>
</header> --}}


<!-- HERO -->
<section id="home" class="relative overflow-hidden bg-soft">

    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-cyan/10 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 lg:py-12 grid lg:grid-cols-2 gap-16 items-center relative">

        <div>
            <div
                class="inline-flex items-center gap-2 bg-white border border-slate-200 rounded-full px-4 py-2 text-xs font-semibold text-slate-600 mb-8">
                <span class="w-2 h-2 bg-cyan rounded-full"></span>
                DIGITAL DEVELOPMENT STUDIO
            </div>

            <h2 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                Technology That Moves Your
                <span class="text-cyan">Business Forward.</span>
            </h2>

            <p class="mt-7 text-slate-500 text-base lg:text-lg leading-relaxed max-w-xl">
                Kami membantu bisnis dan perusahaan berkembang melalui
                solusi digital yang modern, efektif, dan dirancang sesuai
                kebutuhan bisnis Anda.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="#contact"
                    class="bg-navy text-white px-7 py-4 rounded-xl font-semibold text-sm hover:bg-cyan transition">
                    Konsultasi Gratis <span class="ml-2">↗</span>
                </a>

                <a href="#portfolio"
                    class="bg-white border border-slate-200 text-navy px-7 py-4 rounded-xl font-semibold text-sm hover:border-cyan transition">
                    Lihat Portfolio
                </a>
            </div>

            <div class="mt-12 flex items-center gap-8">
                <div>
                    <h3 class="font-heading text-2xl font-extrabold">Digital</h3>
                    <p class="text-xs text-slate-400 mt-1">Business Solutions</p>
                </div>

                <div class="w-px h-10 bg-slate-200"></div>

                <div>
                    <h3 class="font-heading text-2xl font-extrabold">Modern</h3>
                    <p class="text-xs text-slate-400 mt-1">Technology Stack</p>
                </div>

                <div class="w-px h-10 bg-slate-200"></div>

                <div>
                    <h3 class="font-heading text-2xl font-extrabold">Growth</h3>
                    <p class="text-xs text-slate-400 mt-1">Business Focus</p>
                </div>
            </div>
        </div>


        <!-- HERO VISUAL -->
        <div class="relative">
            <div class="bg-navy rounded-3xl p-6 lg:p-8 shadow-2xl shadow-navy/20">

                <div class="flex items-center justify-between mb-8">
                    <div class="flex gap-2">
                        <span class="w-3 h-3 bg-red-400 rounded-full"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                        <span class="w-3 h-3 bg-green-400 rounded-full"></span>
                    </div>

                    <span class="text-slate-400 text-xs">lokatechstudio.my.id</span>
                </div>

                <div class="bg-white rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-8">
                        <div class="font-heading font-extrabold text-lg">
                            Dashboard<span class="text-cyan">.</span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-cyan/10 flex items-center justify-center">
                            <span class="text-cyan">✦</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div class="bg-soft p-4 rounded-xl">
                            <p class="text-xs text-slate-400">Total Revenue</p>
                            <h3 class="text-2xl font-bold mt-2">24.8M</h3>
                            <span class="text-xs text-green-500">↗ +12.5%</span>
                        </div>

                        <div class="bg-soft p-4 rounded-xl">
                            <p class="text-xs text-slate-400">Total Orders</p>
                            <h3 class="text-2xl font-bold mt-2">1,284</h3>
                            <span class="text-xs text-green-500">↗ +8.2%</span>
                        </div>
                    </div>

                    <div class="bg-soft rounded-xl p-5">
                        <div class="flex justify-between mb-6">
                            <p class="font-semibold text-sm">Business Growth</p>
                            <span class="text-xs text-slate-400">2026</span>
                        </div>

                        <div class="flex items-end gap-3 h-32">
                            <div class="flex-1 bg-cyan/20 rounded-t-md h-[35%]"></div>
                            <div class="flex-1 bg-cyan/30 rounded-t-md h-[55%]"></div>
                            <div class="flex-1 bg-cyan/40 rounded-t-md h-[45%]"></div>
                            <div class="flex-1 bg-cyan/60 rounded-t-md h-[75%]"></div>
                            <div class="flex-1 bg-cyan/80 rounded-t-md h-[65%]"></div>
                            <div class="flex-1 bg-cyan rounded-t-md h-[100%]"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between text-white">
                    <div>
                        <p class="text-xs text-slate-400">Building Digital Experiences</p>
                        <p class="font-heading font-bold mt-1">Ideas into Solutions.</p>
                    </div>
                    <div class="text-cyan text-3xl">✳</div>
                </div>
            </div>

            <div class="absolute -bottom-7 -left-7 bg-white shadow-xl rounded-2xl p-5 hidden sm:block">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-cyan/10 rounded-xl flex items-center justify-center text-cyan text-xl">
                        ✓
                    </div>
                    <div>
                        <p class="font-bold text-sm">Smart Solutions</p>
                        <p class="text-xs text-slate-400">Built for your business</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- SERVICES -->
<section id="services" class="py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="max-w-2xl mb-14">
            <p class="text-cyan font-bold text-sm tracking-widest uppercase">
                What We Do
            </p>

            <h2 class="font-heading text-3xl lg:text-4xl font-extrabold mt-4">
                Digital Solutions for Your Business.
            </h2>

            <p class="text-slate-500 mt-5 leading-relaxed">
                Dari website sederhana hingga sistem aplikasi kompleks,
                kami menyediakan solusi teknologi untuk mendukung
                operasional dan pertumbuhan bisnis Anda.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <div
                class="group border border-slate-200 rounded-2xl p-7 hover:border-cyan hover:shadow-xl hover:shadow-cyan/5 transition">
                <div class="w-14 h-14 bg-cyan/10 rounded-xl flex items-center justify-center text-2xl mb-7">
                    ◫
                </div>
                <h3 class="font-heading font-bold text-lg">Website & Landing Page</h3>
                <p class="text-sm text-slate-500 leading-relaxed mt-4">
                    Website profesional untuk meningkatkan kredibilitas dan menjangkau pelanggan.
                </p>
                <a href="{{ route('service_detail', 'website-landing-page') }}"
                    class="inline-block mt-7 text-cyan text-sm font-semibold">
                    Pelajari lebih lanjut ↗
                </a>
            </div>

            <div
                class="group border border-slate-200 rounded-2xl p-7 hover:border-cyan hover:shadow-xl hover:shadow-cyan/5 transition">
                <div class="w-14 h-14 bg-cyan/10 rounded-xl flex items-center justify-center text-2xl mb-7">
                    ⌘
                </div>
                <h3 class="font-heading font-bold text-lg">Web Application</h3>
                <p class="text-sm text-slate-500 leading-relaxed mt-4">
                    Sistem informasi, manajemen data, dashboard, dan aplikasi bisnis.
                </p>
                <a href="{{ route('service_detail', 'web-app') }}"
                    class="inline-block mt-7 text-cyan text-sm font-semibold">
                    Pelajari lebih lanjut ↗
                </a>
            </div>

            <div
                class="group border border-slate-200 rounded-2xl p-7 hover:border-cyan hover:shadow-xl hover:shadow-cyan/5 transition">
                <div class="w-14 h-14 bg-cyan/10 rounded-xl flex items-center justify-center text-2xl mb-7">
                    ◈
                </div>
                <h3 class="font-heading font-bold text-lg">E-Commerce</h3>
                <p class="text-sm text-slate-500 leading-relaxed mt-4">
                    Toko online dengan pengelolaan produk, transaksi, dan pesanan.
                </p>
                <a href="{{ route('service_detail', 'e-commerce') }}"
                    class="inline-block mt-7 text-cyan text-sm font-semibold">
                    Pelajari lebih lanjut ↗
                </a>
            </div>

            <div
                class="group border border-slate-200 rounded-2xl p-7 hover:border-cyan hover:shadow-xl hover:shadow-cyan/5 transition">
                <div class="w-14 h-14 bg-cyan/10 rounded-xl flex items-center justify-center text-2xl mb-7">
                    ⚡
                </div>
                <h3 class="font-heading font-bold text-lg">PWA & Business System</h3>
                <p class="text-sm text-slate-500 leading-relaxed mt-4">
                    Aplikasi bisnis modern dengan pengalaman seperti aplikasi mobile.
                </p>
                <a href="{{ route('service_detail', 'pwa-business-system') }}"
                    class="inline-block mt-7 text-cyan text-sm font-semibold">
                    Pelajari lebih lanjut ↗
                </a>
            </div>

        </div>
    </div>
</section>


<!-- ABOUT -->
<section id="about" class="bg-soft py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-16 items-center">

        <div class="bg-navy rounded-3xl p-10 lg:p-14 text-white relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full border-[35px] border-cyan/10"></div>

            <p class="text-cyan text-sm font-bold tracking-widest uppercase">
                About LokaTech
            </p>

            <h2 class="font-heading text-3xl lg:text-4xl font-extrabold mt-6 leading-tight">
                We Build Digital Solutions That Matter.
            </h2>

            <p class="text-slate-300 mt-6 leading-relaxed">
                LokaTech adalah digital development studio yang berfokus
                pada pengembangan website dan aplikasi untuk membantu
                bisnis bekerja lebih efektif dan berkembang di era digital.
            </p>

            <div class="mt-10 border-t border-white/10 pt-8">
                <p class="text-cyan font-heading text-xl font-bold">
                    Ideas. Technology. Growth.
                </p>
            </div>
        </div>

        <div>
            <p class="text-cyan font-bold text-sm tracking-widest uppercase">
                Why Choose Us
            </p>

            <h2 class="font-heading text-3xl font-extrabold mt-4">
                Technology Built Around Your Needs.
            </h2>

            <div class="mt-9 space-y-7">

                <div class="flex gap-5">
                    <div
                        class="w-11 h-11 shrink-0 bg-white rounded-xl flex items-center justify-center text-cyan font-bold shadow-sm">
                        01
                    </div>
                    <div>
                        <h3 class="font-bold">Custom Development</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Solusi dikembangkan berdasarkan kebutuhan dan alur bisnis Anda.
                        </p>
                    </div>
                </div>

                <div class="flex gap-5">
                    <div
                        class="w-11 h-11 shrink-0 bg-white rounded-xl flex items-center justify-center text-cyan font-bold shadow-sm">
                        02
                    </div>
                    <div>
                        <h3 class="font-bold">Modern Technology</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Menggunakan teknologi modern, scalable, dan mudah dikembangkan.
                        </p>
                    </div>
                </div>

                <div class="flex gap-5">
                    <div
                        class="w-11 h-11 shrink-0 bg-white rounded-xl flex items-center justify-center text-cyan font-bold shadow-sm">
                        03
                    </div>
                    <div>
                        <h3 class="font-bold">Reliable Support</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Pendampingan dan dukungan teknis setelah aplikasi diluncurkan.
                        </p>
                    </div>
                </div>

                <div class="flex gap-5">
                    <div
                        class="w-11 h-11 shrink-0 bg-white rounded-xl flex items-center justify-center text-cyan font-bold shadow-sm">
                        04
                    </div>
                    <div>
                        <h3 class="font-bold">Business-Oriented</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Fokus pada solusi yang memberikan manfaat nyata bagi bisnis.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- PORTFOLIO -->
<section id="portfolio" class="py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div>
                <p class="text-cyan font-bold text-sm tracking-widest uppercase">
                    Selected Works
                </p>
                <h2 class="font-heading text-3xl lg:text-4xl font-extrabold mt-4">
                    Featured Projects.
                </h2>
                <p class="text-slate-500 mt-4">
                    Beberapa contoh solusi digital yang kami kembangkan.
                </p>
            </div>

            <a href="#contact" class="text-cyan font-semibold text-sm">
                Start Your Project ↗
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($rs_produk as $produk)
                <!-- PROJECT 1 -->
                <div class="group">
                    <div class="bg-soft rounded-2xl aspect-[16/11]text-center h-72 relative">
                        <img class="w-full h-full px-8 pt-8 pb-14 rounded-xl"
                            src="{{ asset($produk->produk_path . '/' . $produk->produk_image) }}"
                            alt="{{ $produk->produk_nama }}" loading="lazy" />
                        <a href="{{ route('katalogDetail', $produk->slug) }}"
                            class="absolute bottom-2 left-1/2 -translate-x-1/2 text-white bg-cyan px-3 py-2 rounded text-sm">Selengkapnya
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="mt-5">
                        <p class="text-xs text-cyan font-bold uppercase tracking-widest">
                            {{ $produk->produk_short_desc }}</p>
                        <h3 class="font-heading font-bold text-xl mt-2">{{ $produk->produk_nama }}</h3>
                        <p class="text-sm text-slate-500 mt-2">{{ $produk->produk_desc }}</p>
                    </div>
                </div>
            @endforeach
            <!-- PROJECT 2 -->
            {{-- <div class="group">
                <div class="bg-soft rounded-2xl overflow-hidden aspect-[16/11] flex items-center justify-center p-8">
                    <div class="w-full bg-white rounded-xl shadow-xl p-5">
                        <div class="flex justify-between items-center mb-5">
                            <div class="h-3 w-24 bg-navy rounded"></div>
                            <div class="h-5 w-5 rounded-full bg-cyan"></div>
                        </div>
                        <div class="h-24 bg-green-50 rounded-lg mb-4 flex items-center justify-center">
                            <span class="text-3xl">🌶️</span>
                        </div>
                        <div class="h-3 w-2/3 bg-slate-100 rounded mb-3"></div>
                        <div class="h-3 w-1/2 bg-slate-100 rounded"></div>
                    </div>
                </div>
                <div class="mt-5">
                    <p class="text-xs text-cyan font-bold uppercase tracking-widest">Business Website</p>
                    <h3 class="font-heading font-bold text-xl mt-2">Putra Cabe</h3>
                    <p class="text-sm text-slate-500 mt-2">Website bisnis dan pemasaran produk cabai.</p>
                </div>
            </div> --}}

            <!-- PROJECT 3 -->
            {{-- <div class="group">
                <div class="bg-soft rounded-2xl overflow-hidden aspect-[16/11] flex items-center justify-center p-8">
                    <div class="w-full bg-white rounded-xl shadow-xl p-5">
                        <div class="flex justify-between mb-5">
                            <div class="h-3 w-24 bg-navy rounded"></div>
                            <div class="h-5 w-5 bg-cyan/20 rounded"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="bg-cyan/10 rounded-lg p-3">
                                <div class="text-xs text-slate-400">Sales</div>
                                <div class="font-bold text-lg">1,240</div>
                            </div>
                            <div class="bg-soft rounded-lg p-3">
                                <div class="text-xs text-slate-400">Products</div>
                                <div class="font-bold text-lg">850</div>
                            </div>
                        </div>
                        <div class="h-12 bg-soft rounded-lg"></div>
                    </div>
                </div>
                <div class="mt-5">
                    <p class="text-xs text-cyan font-bold uppercase tracking-widest">POS & PWA</p>
                    <h3 class="font-heading font-bold text-xl mt-2">Sameera Mart</h3>
                    <p class="text-sm text-slate-500 mt-2">Aplikasi kasir dan manajemen transaksi.</p>
                </div>
            </div> --}}
        </div>
    </div>
</section>


<!-- WORK PROCESS -->
<section class="bg-navy py-24 text-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto">
            <p class="text-cyan font-bold text-sm tracking-widest uppercase">
                How We Work
            </p>
            <h2 class="font-heading text-3xl lg:text-4xl font-extrabold mt-4">
                From Ideas to Reality.
            </h2>
            <p class="text-slate-400 mt-5">
                Proses kerja yang terstruktur untuk menghasilkan solusi digital berkualitas.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-8 mt-16">

            <div>
                <span class="text-cyan font-heading text-4xl font-extrabold">01</span>
                <h3 class="font-bold mt-5">Discovery</h3>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Memahami kebutuhan, tujuan, dan masalah bisnis.
                </p>
            </div>

            <div>
                <span class="text-cyan font-heading text-4xl font-extrabold">02</span>
                <h3 class="font-bold mt-5">Planning</h3>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Menyusun konsep, fitur, dan perencanaan proyek.
                </p>
            </div>

            <div>
                <span class="text-cyan font-heading text-4xl font-extrabold">03</span>
                <h3 class="font-bold mt-5">Development</h3>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Membangun website dan aplikasi sesuai kebutuhan.
                </p>
            </div>

            <div>
                <span class="text-cyan font-heading text-4xl font-extrabold">04</span>
                <h3 class="font-bold mt-5">Testing</h3>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Pengujian fitur, keamanan, dan performa aplikasi.
                </p>
            </div>

            <div>
                <span class="text-cyan font-heading text-4xl font-extrabold">05</span>
                <h3 class="font-bold mt-5">Deployment</h3>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Peluncuran dan dukungan teknis setelah rilis.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- CTA -->
<section id="contact" class="py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="bg-cyan rounded-3xl p-10 lg:p-16 relative overflow-hidden">

            <div class="absolute -right-20 -bottom-40 w-96 h-96 border-[50px] border-white/10 rounded-full"></div>

            <div class="relative z-10 max-w-3xl">
                <p class="text-white/80 text-sm font-bold tracking-widest uppercase">
                    Let's Build Something Great
                </p>

                <h2 class="font-heading text-3xl lg:text-5xl font-extrabold text-white mt-5 leading-tight">
                    Ready to Grow Your Business with Technology?
                </h2>

                <p class="text-white/80 mt-6 leading-relaxed">
                    Ceritakan kebutuhan bisnis Anda. Mari diskusikan solusi
                    digital yang tepat bersama LokaTech.
                </p>

                <!-- Ganti nomor WhatsApp sesuai nomor bisnis -->
                <a href="https://wa.me/{{ $no_wa->pref_value }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 mt-9 bg-navy text-white px-8 py-4 rounded-xl font-semibold text-sm hover:bg-white hover:text-navy transition">
                    Hubungi Kami via WhatsApp
                    <span>↗</span>
                </a>
            </div>

        </div>
    </div>
</section>
@section('javascriptWebsite')
    <script>
        var swiper = new Swiper(".mySwiperbanner", {
            navigation: {
                nextEl: ".prod-right",
                prevEl: ".prod-left",
            },
            autoplay: {
                delay: 3500,
            },
            slidesPerView: 1,
        });

        var swiper = new Swiper(".mySwiperProduk", {
            navigation: {
                nextEl: ".prod-right",
                prevEl: ".prod-left",
            },
            autoplay: {
                delay: 3500,
            },
            breakpoints: {
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 20
                },
                769: {
                    slidesPerView: 3,
                    spaceBetween: 20
                },
                415: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },
            }
        });

        var swiper = new Swiper(".mySwiperTesti", {
            navigation: {
                nextEl: ".prod-right",
                prevEl: ".prod-left",
            },
            autoplay: {
                delay: 3000,
            },
            breakpoints: {
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 20
                },
                769: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },
                415: {
                    slidesPerView: 1,
                    spaceBetween: 20
                },
            }
        });

        const swiperGalery = new Swiper('.mySwiperGalery', {
            // slidesPerView: 4,
            spaceBetween: 20,
            loop: true,
            speed: 6000,

            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            },

            breakpoints: {
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 20
                },
                769: {
                    slidesPerView: 3,
                    spaceBetween: 20
                },
                415: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },
            }
        });
    </script>
@endsection
@include('website.footer')

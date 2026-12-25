@include('website.header')
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-10 text-xs md:text-sm " aria-label="Breadcrumb">
    <ol class="list-none p-0 inline-flex">
        <li class="flex items-center">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-cyan-600">Home</a>
            <span class="mx-2 text-gray-400">/</span>
        </li>
        <li class="text-cyan-600 font-medium" aria-current="page">Service</li>
    </ol>
</nav>
<section id="katalog" class="py-5 md:pb-16 bg-white" data-aos="fade-right" data-aos-duration="1500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl md:text-4xl font-serif font-bold mb-4 md:mb-8 text-center">Layanan Kami</h2>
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
@include('website.footer')

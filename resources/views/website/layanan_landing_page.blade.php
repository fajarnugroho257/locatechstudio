@include('website.header')
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-10 text-xs md:text-sm " aria-label="Breadcrumb">
    <ol class="list-none p-0 inline-flex">
        <li class="flex items-center">
            <a href="#" class="text-gray-500 hover:text-cyan-600">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('service') }}" class="text-gray-500 hover:text-cyan-600">Service</a>
            <span class="mx-2 text-gray-400">/</span>
        </li>
        <li class="text-cyan-600 font-medium" aria-current="page">Website & Landing Page</li>
    </ol>
</nav>


<section id="katalog" class="py-5 md:pb-16 bg-white" data-aos="fade-left" data-aos-duration="1500">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Hero -->
        <div class="grid lg:grid-cols-2 gap-14 items-center mb-20">
            <div>
                <span class="text-sm font-bold tracking-widest text-teal-500 uppercase">
                    Our Services
                </span>

                <h1 class="text-4xl md:text-5xl font-bold text-gray-950 mt-5 leading-tight">
                    Website & Landing Page Development
                </h1>

                <p class="text-gray-500 text-lg leading-relaxed mt-6">
                    Bangun identitas digital bisnis Anda melalui website profesional,
                    modern, dan responsif untuk meningkatkan kredibilitas serta
                    menjangkau lebih banyak pelanggan.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#pricing"
                        class="bg-slate-900 text-white px-7 py-4 rounded-xl font-semibold hover:bg-teal-500 transition">
                        Lihat Paket Harga ↗
                    </a>
                    <a href="#contact"
                        class="border border-gray-200 px-7 py-4 rounded-xl font-semibold hover:border-teal-500 transition">
                        Konsultasi Gratis
                    </a>
                </div>
            </div>

            <!-- Price Card -->
            <div class="bg-slate-950 rounded-3xl p-9 text-white">
                <span class="text-gray-400 text-sm">Investment starts from</span>
                <div class="text-4xl font-bold mt-3">
                    Rp2.500.000
                </div>
                <p class="text-gray-400 mt-2">One-time development cost</p>

                <div class="border-t border-white/10 my-7"></div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-400 text-sm">Development</p>
                        <p class="font-semibold mt-2">7–14 Hari</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Garansi</p>
                        <p class="font-semibold mt-2">30 Hari</p>
                    </div>
                </div>

                <div class="mt-8 bg-white/10 rounded-xl p-4 text-sm text-gray-300">
                    ✓ Responsive Design<br />
                    ✓ SEO Friendly<br />
                    ✓ Free Consultation
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="mb-24">
            <div class="max-w-2xl mb-10">
                <span class="text-teal-500 text-sm font-bold tracking-widest">
                    WHAT YOU GET
                </span>
                <h2 class="text-3xl font-bold text-gray-950 mt-3">
                    Everything Your Business Needs
                </h2>
                <p class="text-gray-500 mt-3">
                    Fitur lengkap untuk membangun kehadiran digital yang profesional.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="border border-gray-200 rounded-2xl p-6">
                    <div class="text-2xl mb-4">✦</div>
                    <h3 class="font-bold text-lg">Modern UI Design</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Desain profesional yang nyaman digunakan dan sesuai identitas bisnis.
                    </p>
                </div>

                <div class="border border-gray-200 rounded-2xl p-6">
                    <div class="text-2xl mb-4">▣</div>
                    <h3 class="font-bold text-lg">Responsive Layout</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Tampilan optimal di smartphone, tablet, maupun desktop.
                    </p>
                </div>

                <div class="border border-gray-200 rounded-2xl p-6">
                    <div class="text-2xl mb-4">⌕</div>
                    <h3 class="font-bold text-lg">SEO Optimization</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Struktur website yang ramah mesin pencari.
                    </p>
                </div>

                <div class="border border-gray-200 rounded-2xl p-6">
                    <div class="text-2xl mb-4">↗</div>
                    <h3 class="font-bold text-lg">WhatsApp Integration</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Mempermudah pelanggan menghubungi bisnis Anda.
                    </p>
                </div>

                <div class="border border-gray-200 rounded-2xl p-6">
                    <div class="text-2xl mb-4">⚡</div>
                    <h3 class="font-bold text-lg">Performance</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Optimasi performa dan kecepatan akses website.
                    </p>
                </div>

                <div class="border border-gray-200 rounded-2xl p-6">
                    <div class="text-2xl mb-4">◈</div>
                    <h3 class="font-bold text-lg">Security & SSL</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Konfigurasi HTTPS dan praktik keamanan dasar.
                    </p>
                </div>
            </div>
        </div>

        <!-- Pricing -->
        <div id="pricing" class="mb-24">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-teal-500 text-sm font-bold tracking-widest">
                    PRICING PLAN
                </span>
                <h2 class="text-3xl font-bold mt-3">
                    Choose Your Package
                </h2>
                <p class="text-gray-500 mt-3">
                    Pilih paket yang sesuai dengan kebutuhan dan skala bisnis Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">

                <!-- Basic -->
                <div class="border border-gray-200 rounded-2xl p-8">
                    <h3 class="font-bold text-xl">Basic</h3>
                    <p class="text-gray-500 text-sm mt-2">Untuk kebutuhan awal bisnis.</p>
                    <div class="text-3xl font-bold mt-7">
                        Rp2,5 Jt
                    </div>
                    <p class="text-gray-400 text-sm mt-2">7 Hari Pengerjaan</p>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3 mt-7 font-semibold hover:border-teal-500 hover:text-teal-600">
                        Pilih Paket
                    </a>

                    <ul class="space-y-4 text-sm text-gray-600 mt-8">
                        <li>✓ 1 Landing Page</li>
                        <li>✓ Responsive Design</li>
                        <li>✓ WhatsApp Integration</li>
                        <li>✓ SEO Dasar</li>
                        <li>✓ Formulir Kontak</li>
                    </ul>
                </div>

                <!-- Business -->
                <div class="bg-slate-950 text-white rounded-2xl p-8 relative">
                    <span
                        class="absolute -top-3 right-6 bg-teal-500 text-white text-xs px-4 py-1.5 rounded-full font-bold">
                        POPULAR
                    </span>
                    <h3 class="font-bold text-xl">Business</h3>
                    <p class="text-gray-400 text-sm mt-2">Untuk bisnis yang berkembang.</p>
                    <div class="text-3xl font-bold mt-7">
                        Rp4 Jt
                    </div>
                    <p class="text-gray-400 text-sm mt-2">10–14 Hari Pengerjaan</p>

                    <a href="#contact"
                        class="block text-center bg-teal-500 rounded-xl py-3 mt-7 font-semibold hover:bg-teal-400">
                        Pilih Paket
                    </a>

                    <ul class="space-y-4 text-sm text-gray-300 mt-8">
                        <li>✓ Hingga 5 Halaman</li>
                        <li>✓ Custom UI Design</li>
                        <li>✓ Responsive Design</li>
                        <li>✓ SEO Optimization</li>
                        <li>✓ WhatsApp Integration</li>
                        <li>✓ Admin Konten Sederhana</li>
                    </ul>
                </div>

                <!-- Premium -->
                <div class="border border-gray-200 rounded-2xl p-8">
                    <h3 class="font-bold text-xl">Premium</h3>
                    <p class="text-gray-500 text-sm mt-2">Untuk kebutuhan perusahaan.</p>
                    <div class="text-3xl font-bold mt-7">
                        Rp6 Jt
                    </div>
                    <p class="text-gray-400 text-sm mt-2">14–18 Hari Pengerjaan</p>

                    <a href="#contact"
                        class="block text-center border border-gray-300 rounded-xl py-3 mt-7 font-semibold hover:border-teal-500 hover:text-teal-600">
                        Pilih Paket
                    </a>

                    <ul class="space-y-4 text-sm text-gray-600 mt-8">
                        <li>✓ Hingga 10 Halaman</li>
                        <li>✓ Premium Custom Design</li>
                        <li>✓ CMS / Admin Panel</li>
                        <li>✓ Advanced SEO</li>
                        <li>✓ Analytics Integration</li>
                        <li>✓ Priority Support</li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- CTA -->
        <div id="contact" class="bg-teal-50 rounded-3xl p-10 md:p-16 text-center">
            <h2 class="text-3xl font-bold text-slate-950">
                Ready to Build Your Website?
            </h2>
            <p class="text-gray-600 mt-4 max-w-xl mx-auto">
                Konsultasikan kebutuhan website bisnis Anda bersama tim LokaTech.
                Kami siap membantu mewujudkan ide digital Anda.
            </p>
            <a href="https://api.whatsapp.com/send?phone=+{{ $no_wa->pref_value }}&text=Halo LokaTech Studio, Bisa meminta informasi lebih lanjut?"
                target="blank"
                class="inline-block bg-slate-950 text-white px-8 py-4 rounded-xl mt-8 font-semibold hover:bg-teal-500 transition">
                Let's Talk With Us ↗
            </a>
        </div>

    </div>
</section>

@include('website.footer')

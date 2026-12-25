@include('website.header')

{{-- Breadcrumb --}}
<div class="max-w-7xl mx-auto px-4 pt-8 text-sm text-gray-500">
    <a href="{{ route('home') }}">Home</a>
    <span class="mx-2">/</span>
    <a href="{{ route('katalog') }}">Portfolio</a>
    <span class="mx-2">/</span>
    <span class="text-cyan font-medium">
        {{ $detail->produk_nama }}
    </span>
</div>

{{-- Hero Detail Aplikasi --}}
<section class="bg-white pt-10 pb-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <div>
                <span
                    class="inline-flex items-center gap-2
                    bg-cyan-50 text-cyan px-4 py-2
                    rounded-full text-xs font-bold tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-cyan"></span>
                    SOFTWARE SOLUTION
                </span>

                <h1 class="text-4xl md:text-5xl font-extrabold
                    text-gray-900 mt-6 leading-tight">
                    {{ $detail->produk_nama }}
                </h1>

                <div class="flex flex-wrap gap-3 mt-8">
                    <a href="#fitur"
                        class="bg-cyan hover:bg-cyan
                        text-white px-6 py-3 rounded-lg font-semibold
                        transition">
                        Jelajahi Fitur
                    </a>

                    <a href="#contact"
                        class="border border-gray-300 hover:border-cyan
                        text-gray-700 px-6 py-3 rounded-lg font-semibold
                        transition">
                        Konsultasi Aplikasi
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-12
                    border-t border-gray-100 pt-6">
                    <div>
                        <p class="text-sm text-gray-400">Kategori</p>
                        <p class="font-bold text-gray-800 mt-1">
                            {{ $detail->produk_short_desc }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400">Developer</p>
                        <p class="font-bold text-gray-800 mt-1">
                            LokaTech Studio
                        </p>
                    </div>
                </div>
            </div>

            {{-- Preview --}}
            <div class="relative">
                <div class="absolute inset-0 bg-orange-100
                    rounded-3xl rotate-3"></div>

                <div class="relative bg-white rounded-2xl
                    shadow-2xl border border-gray-100 p-3">
                    <img src="{{ asset($detail->produk_path . '/' . $detail->produk_image) }}"alt="{{ $detail->produk_nama }}"
                        class="h-72 w-full  rounded-xl object-cover">

                    <div class="flex items-center justify-between
                        px-3 py-3">
                        <span class="text-sm font-semibold text-gray-700">
                            Application Preview
                        </span>
                        <span class="text-xs text-green-600 font-medium">
                            ● Project Showcase
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Tentang Aplikasi --}}
<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="max-w-3xl">
            <span class="text-cyan font-bold text-sm">
                ABOUT APPLICATION
            </span>

            <h2 class="text-3xl font-extrabold text-gray-900 mt-3">
                Mengenal Lebih Dekat Aplikasi Ini
            </h2>

            <div class="text-gray-600 leading-8 mt-6">
                {!! nl2br(e($detail->produk_desc)) !!}
            </div>
        </div>
    </div>
</section>

{{-- Fitur Aplikasi --}}
<section id="fitur" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">

        <div class="text-center mb-12">
            <span class="text-cyan font-bold text-sm">
                KEY FEATURES
            </span>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-3">
                Fitur Unggulan Aplikasi
            </h2>
            <p class="text-gray-500 mt-3">
                Dirancang untuk memberikan pengalaman digital
                yang lebih efektif dan efisien.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rs_desc as $index => $desc)
                <div
                    class="p-7 rounded-2xl border border-gray-100
                    hover:border-orange-200 hover:shadow-xl
                    transition duration-300">

                    <div
                        class="w-12 h-12 rounded-xl bg-cyan-50
                        text-cyan flex items-center
                        justify-center font-bold text-lg">
                        {{ sprintf('%02d', $index + 1) }}
                    </div>

                    <h3 class="font-bold text-gray-900 text-lg mt-5">
                        {{ $desc->detail_desc }}
                    </h3>

                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Informasi Teknis --}}
<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12">

            <div>
                <span class="text-cyan font-bold text-sm">
                    TECHNICAL INFORMATION
                </span>
                <h2 class="text-3xl font-extrabold mt-3 text-gray-900">
                    Teknologi & Spesifikasi
                </h2>
                <p class="text-gray-500 mt-4 leading-relaxed">
                    Informasi teknis dan spesifikasi yang digunakan
                    dalam pengembangan aplikasi.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                @foreach ($rs_detail as $detail)
                    <div
                        class="flex justify-between gap-4 py-4
                        border-b border-gray-100 last:border-0">
                        <span class="text-gray-500">
                            {{ $detail->detail_title }}
                        </span>
                        <span class="font-semibold text-gray-900 text-right">
                            {{ $detail->detail_desc }}
                        </span>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>

{{-- Gallery --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="mb-10">
            <span class="text-cyan font-bold text-sm">
                APPLICATION GALLERY
            </span>
            <h2 class="text-3xl font-extrabold mt-3 text-gray-900">
                Tampilan Aplikasi
            </h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rs_image as $image)
                <a href="{{ asset($image->path . '/' . $image->image) }}" data-fancybox="{{ $detail->produk_nama }}"
                    class="group overflow-hidden rounded-xl border border-gray-100">
                    <img src="{{ asset($image->path . '/' . $image->image) }}" alt="{{ $detail->produk_nama }}"
                        class="w-full h-64 object-cover
                        group-hover:scale-105 transition duration-500">
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-4  max-w-7xl mx-auto px-4">
    <div id="contact" class="bg-teal-50 rounded-3xl p-10 md:p-16 text-center">
        <h2 class="text-3xl font-bold text-slate-950">
            Have a Business Idea? Let's Make It Happen.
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
</section>
@include('website.footer')

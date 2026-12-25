@include('website.header')
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-10 text-xs md:text-sm " aria-label="Breadcrumb">
    <ol class="list-none p-0 inline-flex">
        <li class="flex items-center">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-cyan">Home</a>
            <span class="mx-2 text-gray-400">/</span>
        </li>
        <li class="text-cyan font-medium" aria-current="page">Portfolio Kami</li>
    </ol>
</nav>
<section id="katalog" class="py-5 md:pb-16 bg-white" data-aos="fade-right" data-aos-duration="1500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl md:text-4xl font-serif font-bold mb-4 md:mb-8 text-center">Portfolio Kami</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5 lg:gap-6">
            @foreach ($rs_produk as $produk)
                <a href="{{ route('katalogDetail', $produk->slug) }}" class="group">
                    <div
                        class="bg-soft rounded-2xl overflow-hidden aspect-[16/11] flex items-center justify-center p-8">
                        <img class="w-full h-48 object-cover"
                            src="{{ asset($produk->produk_path . '/' . $produk->produk_image) }}"
                            alt="{{ $produk->produk_nama }}" loading="lazy" />
                    </div>
                    <div class="mt-5">
                        <p class="text-xs text-cyan font-bold uppercase tracking-widest">
                            {{ $produk->produk_short_desc }}</p>
                        <h3 class="font-heading font-bold text-xl mt-2">{{ $produk->produk_nama }}</h3>
                        <p class="text-sm text-slate-500 mt-2">{{ $produk->produk_desc }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@include('website.footer')

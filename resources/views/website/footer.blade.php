    {{-- <div class="px-5 p-5 md:pb-5 md:pt-14 bg-gray-800 text-white md:flex md:justify-between md:px-[175px] md:gap-7" style="background: #FFF,url(images/bg-footer.png); background-size: cover; background-attachment: fixed;background-position: center;background-repeat: no-repeat;" > --}}
    <footer class="bg-navy text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 pb-14">

                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                            <img class="p-2" src="{{ asset('/images/lokatechstudio.png') }}" alt="">
                        </div>
                        <div class="flex flex-col">
                            <h2 class="font-heading text-xl font-extrabold m-0">
                                Loka<span class="text-cyan">Tech.</span>
                            </h2>
                            <small class="m-0 text-[8px]">DIGITAL DEVELOPMENT STUDIO</small>
                        </div>
                    </div>

                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm mt-6">
                        Digital Development Studio. Building digital solutions
                        that help businesses grow and move forward.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-6">Quick Links</h3>
                    <div class="flex flex-col gap-4 text-sm text-slate-400">
                        <a href="{{ route('home') }}" class="hover:text-cyan">Home</a>
                        <a href="{{ route('katalog') }}" class="hover:text-cyan">Portfolio</a>
                        <a href="{{ route('service') }}" class="hover:text-cyan">Services</a>
                        <a href="{{ route('about') }}" class="hover:text-cyan">About</a>
                        <a href="{{ route('kontak') }}" class="hover:text-cyan">Contact</a>
                        <a href="{{ route('artikel') }}" class="hover:text-cyan">Artikel</a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold mb-6">Contact</h3>
                    <div class="flex flex-col gap-4 text-sm text-slate-400">
                        <a href="mailto:lokatechstudio@gmail.com" class="hover:text-cyan">
                            lokatechstudio@gmail.com
                        </a>
                        <a href="https://wa.me/{{ $no_wa->pref_value }}" target="_blank" class="hover:text-cyan">
                            WhatsApp
                        </a>
                        <p>Jawa Tengah, Indonesia</p>
                    </div>
                </div>

            </div>

            <div
                class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between gap-4 text-xs text-slate-500">
                <p>© 2027 LokaTechStudio. All rights reserved.</p>
                <p>Technology That Moves Your Business Forward.</p>
            </div>

        </div>
    </footer>
    {{-- aos --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    </body>

    </html>
    @yield('javascriptWebsite')
    <script>
        $(document).ready(function() {
            const $menuButton = $('#mobile-menu-button');
            const $mobileMenu = $('#mobile-menu-dropdown');
            const $iconOpen = $('#icon-open');
            const $iconClose = $('#icon-close');
            const $navItems = $('.mobile-nav-item');

            // Harus sesuai dengan duration-500 di class CSS
            const DURATION = 500;

            function toggleIcons(isOpen) {
                if (isOpen) {
                    $iconOpen.addClass('hidden').removeClass('block');
                    $iconClose.removeClass('hidden').addClass('block');
                    $menuButton.attr('aria-expanded', 'true');
                } else {
                    $iconOpen.removeClass('hidden').addClass('block');
                    $iconClose.addClass('hidden').removeClass('block');
                    $menuButton.attr('aria-expanded', 'false');
                }
            }

            // Event listener untuk tombol menu mobile
            $menuButton.on('click', function() {
                if ($mobileMenu.hasClass('hidden')) {
                    // --- BUKA MENU ---
                    $mobileMenu.removeClass('hidden');

                    // Memberi waktu browser untuk merender sebelum memulai transisi
                    setTimeout(() => {
                        $mobileMenu.removeClass('opacity-0 clip-path-initial')
                            .addClass('opacity-100 clip-path-final');
                        toggleIcons(true);
                    }, 10);

                } else {
                    // --- TUTUP MENU ---
                    $mobileMenu.removeClass('opacity-100 clip-path-final')
                        .addClass('opacity-0 clip-path-initial');

                    // Setelah transisi selesai (DURATION ms), sembunyikan div sepenuhnya
                    setTimeout(() => {
                        $mobileMenu.addClass('hidden');
                    }, DURATION);

                    toggleIcons(false);
                }
            });

            // Tutup menu saat link di menu mobile diklik
            $navItems.on('click', function() {
                // Pemicu transisi keluar
                $mobileMenu.removeClass('opacity-100 clip-path-final')
                    .addClass('opacity-0 clip-path-initial');

                // Setelah transisi selesai, sembunyikan div
                setTimeout(() => {
                    $mobileMenu.addClass('hidden');
                }, DURATION);

                // Pastikan ikon kembali ke hamburger
                toggleIcons(false);
            });

            // Fungsi untuk menampilkan atau menyembunyikan tombol saat scroll
            $(window).scroll(function() {
                if ($(this).scrollTop() > 40) {
                    $('#backToTopBtn').fadeIn(); // Tampilkan tombol
                } else {
                    $('#backToTopBtn').fadeOut(); // Sembunyikan tombol
                }
            });

            // Fungsi untuk menggulir kembali ke atas ketika tombol diklik
            $('#backToTopBtn').click(function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 'slow'); // Smooth scroll ke atas
                return false;
            });

        });
    </script>

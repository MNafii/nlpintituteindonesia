@extends('user.layouts.app')

@section('title', 'NLP Institute Indonesia - Home')

@section('content')
    <!-- Hero Section -->
    <section class="bg-themes-whiteblue pt-32 pb-12">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Badge -->
            <div class="flex justify-center mb-3 sm:mb-6">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium">
                    <i class="fa-solid fa-star"></i>Empowering the Next Generation
                </span>
            </div>

            <!-- Heading -->
            <div>
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    <span class="text-themes-gold">Parents </span> Program
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Memberdayakan orang tua untuk menjadi pelatih inspiratif bagi anak melalui strategi praktis berbasis
                    NLP, membangun fondasi keluarga yang kuat dan mental anak yang tangguh.
                </p>
            </div>

        </div>
    </section>

    {{-- Programs section --}}
    {{-- card 1 --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white pb-12">
        <article class="max-w-7xl mx-auto px-6">

            <!-- Photo Grid -->
            <section aria-label="Dokumentasi acara Rise &amp; Shine"
                class="grid sm:grid-cols-2 sm:grid-rows-2 gap-1 sm:gap-2 mb-6 sm:mb-8">

                <!-- Top Left -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-parents/001.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Top Right -->
                <figure class="col-span-1 max">
                    <img src="{{ asset('images/user/programs/program-parents/002.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover max-sm:hidden"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Bottom Left – highlighted with purple border -->
                <figure class="col-span-1 max ">
                    <img src="{{ asset('images/user/programs/program-parents/003.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover max-sm:hidden"
                        loading="lazy" width="600" height="400" />
                </figure>

                <!-- Bottom Right -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-parents/004.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->
                <aside class="relative w-8 flex justify-center">
                    <span
                        class="absolute top-1/6 md:top-2/5 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-3xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
                        <span class="text-black">NOVEMBER</span> 2025
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                Anak Hebat, Bahagia & Percaya Diri
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                Wisma Narada Sunter 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700 font-bold">
                            "Wujudkan masa depan gemilang dengan bekal karakter, bukan sekadar nilai."
                        </p>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Setiap anak punya potensi luar biasa. Kami di NLP Institute Indonesia membantu para orang tua
                            membimbing putra-putrinya melalui tiga pilar utama:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700 mb-4">
                            <li>
                                <strong class="font-bold text-gray-900">Anak Hebat:</strong>
                                Tumbuh menjadi pribadi yang mandiri, mampu mengambil keputusan dengan penuh tanggung jawab,
                                serta memiliki fokus yang jelas terhadap pencapaian prestasi.
                                Dari yang sebelumnya bergantung, kini berkembang menjadi individu yang proaktif dan
                                berorientasi tujuan.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Anak Bahagia:</strong>
                                Memiliki kecerdasan emosi yang matang dan kondisi mental yang sehat,
                                sehingga mampu mengelola perasaan, membangun relasi positif, dan menikmati proses kehidupan.
                                Bukan hanya sukses secara luar, tetapi juga seimbang secara batin.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Anak Percaya Diri:</strong>
                                Berani mengekspresikan diri secara autentik dan tidak takut menghadapi tantangan.
                                Dengan ketangguhan yang terbangun, anak mampu bangkit dari kegagalan
                                dan terus melangkah dengan keyakinan terhadap potensi dirinya.
                            </li>
                        </ul>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Dengan standar NLP University, Santa Cruz, kami memberikan strategi komunikasi praktis untuk
                            menciptakan bonding kuat dan transformasi nyata dalam keluarga.
                            Bantu anak Anda menjadi versi terbaik mereka hari ini.
                        </p>
                    </section>

                </article>
            </div>
        </article>
    </section>

    {{-- card 2 --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white pb-12">
        <article class="max-w-7xl mx-auto px-6">

            <!-- Photo Grid -->
            <section aria-label="Dokumentasi acara Rise &amp; Shine"
                class="grid sm:grid-cols-2 sm:grid-rows-2 gap-1 sm:gap-2 mb-6 sm:mb-8">

                <!-- Top Left -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-parents/005.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover max-sm:hidden"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Top Right -->
                <figure class="col-span-1 max">
                    <img src="{{ asset('images/user/programs/program-parents/006.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover max-sm:hidden"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Bottom Left – highlighted with purple border -->
                <figure class="col-span-1 max ">
                    <img src="{{ asset('images/user/programs/program-parents/007.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

                <!-- Bottom Right -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-parents/008.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->
                <aside class="relative w-8 flex justify-center">
                    <span
                        class="absolute top-1/6 md:top-2/5 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-5xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
                        <span class="text-black">JUNI</span> 2025
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                LCTW Teens Camp
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                The Bellezza Hotel 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Masa remaja (12-19 tahun) adalah kunci masa depan. Bersama NLP Institute Indonesia (sejak 2007 &
                            afiliasi Santa Cruz), kami telah mentransformasi 10.000+ alumni melalui:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700 mb-4">
                            <li>
                                <strong class="font-bold text-gray-900">Eksplorasi Jati Diri:</strong>
                                Membantu peserta menemukan potensi terbaik yang selama ini tersembunyi melalui pengalaman
                                nyata dan refleksi terarah.
                                Dari yang belum mengenal dirinya, menjadi pribadi yang lebih sadar akan kekuatan, minat, dan
                                arah hidupnya.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Fun Learning:</strong>
                                Proses pengembangan diri dikemas secara menyenangkan, interaktif, dan bebas tekanan,
                                sehingga peserta dapat belajar dengan lebih terbuka dan maksimal.
                                Belajar tidak lagi terasa membebani, tetapi menjadi pengalaman yang dinantikan.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Mentoring Ahli:</strong>
                                Didampingi oleh fasilitator berpengalaman dalam lingkungan yang suportif dan aman secara
                                psikologis.
                                Peserta mendapatkan arahan yang tepat, sekaligus ruang untuk bertumbuh secara percaya diri
                                dan autentik.
                            </li>
                        </ul>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Investasikan masa depan putra-putri Anda sekarang. Karena kebahagiaan orang tua adalah melihat
                            anaknya tumbuh percaya diri.
                        </p>
                    </section>

                </article>
            </div>
        </article>
    </section>

    {{-- card 3 --}}
    <section class="bg-themes-whiteblue py-12">
        <article class="max-w-7xl mx-auto px-6">

            <!-- Photo Grid -->
            <section aria-label="Dokumentasi acara Rise &amp; Shine"
                class="grid sm:grid-cols-1 sm:grid-rows-1 gap-1 sm:gap-2 mb-6 sm:mb-8">

                <!-- Top Left -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-parents/009.jpg') }}"
                        alt="Pembicara sedang mempresentasikan materi di hadapan peserta berbaju merah"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full max-sm:h-45 h-65 lg:h-100 object-cover"
                        loading="eager" width="600" height="400" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->
                <aside class="relative w-8 flex justify-center">
                    <span
                        class="absolute top-1/8 md:top-2/5 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-5xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
                        <span class="text-black">JULI</span> 2024
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                Next Level Parents Talk with NLP
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                PKP GPIB Kelapa Gading 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Menghadirkan strategi praktis berbasis NLP untuk membangun fondasi keluarga yang kuat:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700 mb-4">
                            <li>
                                <strong class="font-bold text-gray-900">Eksplorasi Jati Diri:</strong>
                                Membantu peserta menemukan potensi terbaik yang selama ini tersembunyi melalui pengalaman
                                nyata dan refleksi terarah.
                                Dari yang belum mengenal dirinya, menjadi pribadi yang lebih sadar akan kekuatan, minat, dan
                                arah hidupnya.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Fun Learning:</strong>
                                Proses pengembangan diri dikemas secara menyenangkan, interaktif, dan bebas tekanan,
                                sehingga peserta dapat belajar dengan lebih terbuka dan maksimal.
                                Belajar tidak lagi terasa membebani, tetapi menjadi pengalaman yang dinantikan.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Mentoring Ahli:</strong>
                                Didampingi oleh fasilitator berpengalaman dalam lingkungan yang suportif dan aman secara
                                psikologis.
                                Peserta mendapatkan arahan yang tepat, sekaligus ruang untuk bertumbuh secara percaya diri
                                dan autentik.
                            </li>
                        </ul>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Dari <em>@nlp.institute</em>, karena menjadi orang tua yang efektif dimulai dari pola pikir yang
                            tepat.
                        </p>
                    </section>

                </article>
            </div>
        </article>
    </section>

     {{-- card 4 --}}
    <section class="bg-themes-whiteblue py-12">
        <article class="max-w-7xl mx-auto px-6">

            <!-- Photo Grid -->
            <section aria-label="Dokumentasi acara Rise &amp; Shine"
                class="grid sm:grid-cols-1 sm:grid-rows-1 gap-1 sm:gap-2 mb-6 sm:mb-8">

                <!-- Top Left -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-parents/010.jpg') }}"
                        alt="Pembicara sedang mempresentasikan materi di hadapan peserta berbaju merah"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full max-sm:h-45 h-65 lg:h-100 object-cover"
                        loading="eager" width="600" height="400" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->


                <!-- Konten -->
                <article class="flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                Parents As A Coach
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                Strada School Jakarta 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Memberdayakan para Ibu untuk menjadi pelatih inspiratif bagi anak melalui strategi:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700 mb-4 max-w-5xl">
                            <li>
                                <strong class="font-bold text-gray-900">Mindset Understanding:</strong>
                                Membantu orang tua memahami dan membangun ketahanan mental anak sejak dini.
                                Dari yang mudah goyah, anak berkembang menjadi pribadi yang lebih tangguh, adaptif, dan siap
                                menghadapi tekanan.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Effective Dialogue:</strong>
                                Belajar berbicara dengan anak, bukan sekadar kepada anak.
                                Menciptakan komunikasi dua arah yang penuh empati, sehingga anak merasa didengar, dihargai,
                                dan lebih terbuka.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Deep Connection:</strong>
                                Membangun ikatan emosional yang aman dan suportif antara orang tua dan anak.
                                Hubungan yang kuat ini menjadi fondasi utama bagi tumbuhnya kepercayaan diri dan kesehatan
                                mental anak.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Problem Solving:</strong>
                                Mengarahkan orang tua untuk menjadi fasilitator, bukan pemberi jawaban instan.
                                Anak dilatih untuk berpikir mandiri, menemukan solusi sendiri, dan bertanggung jawab atas
                                pilihannya.
                            </li>
                        </ul>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Membentuk generasi mandiri dan percaya diri dimulai dari rumah.
                        </p>
                    </section>

                </article>
            </div>
        </article>
    </section>

    {{-- CTA --}}
    <section class="bg-themes-whiteblue py-12">
        <div class="max-w-7xl mx-auto px-6">
            {{-- CTA --}}
            <div
                class="rounded-2xl text-center p-4 sm:p-10 bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] ">
                <h2 class="text-xl sm:text-2xl font-bold mb-3">
                    Ready to Begin Your <span class="text-themes-darkbrown">Journey?</span>
                </h2>
                <p class="text-gray-600 mb-3 sm:mb-6 text-xs sm:text-sm max-w-md inline-block">
                    Every transformation starts with a single step. We're here to guide you through each phase with expert
                    support, proven tools, and a community that cares.
                </p>

                <hr class="mb-3 sm:mb-6 text-gray-400">

                <div class="flex flex-col justify-center gap-2 sm:gap-6">

                    <a href="#"
                        class="inline-block w-full bg-emerald-700 text-white rounded-full text-xs sm:text-sm text-center font-medium hover:bg-emerald-800 transition my-auto py-3 ">
                        <i class="fa-solid fa-comment"></i> WhatsApp
                    </a>

                    <a href="#"
                        class="inline-block w-full bg-slate-50 text rounded-full text-xs sm:text-sm text-center font-medium hover:bg-gray-300 transition my-auto py-3 ">
                        <i class="fa-solid fa-envelope"></i> Mail
                    </a>

                </div>
            </div>
        </div>
    </section>
@endsection

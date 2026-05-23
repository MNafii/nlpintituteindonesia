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
                    <i class="fa-solid fa-star"></i> Adolescent Growth & Guidanc
                </span>
            </div>

            <!-- Heading -->
            <div>
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    <span class="text-themes-gold">Lecture's </span> Program
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Melalui pendekatan coaching yang mendalam, program ini membuka jalan bagi pendidik untuk membimbing
                    remaja melewati transformasi mental menuju dunia perkuliahan.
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
                    <img src="{{ asset('images/user/programs/program-lectures/001.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover max-sm:hidden"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Top Right -->
                <figure class="col-span-1 max">
                    <img src="{{ asset('images/user/programs/program-lectures/002.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover max-sm:hidden"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Bottom Left – highlighted with purple border -->
                <figure class="col-span-1 max ">
                    <img src="{{ asset('images/user/programs/program-lectures/003.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

                <!-- Bottom Right -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-lectures/004.jpg') }}"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->
                <aside class="relative w-8 flex justify-center">
                    <span
                        class="absolute top-1/6 md:top-2/5 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-4xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
                        <span class="text-black">FEBRUARI</span> 2026
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                The Invisible Support
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                IDS Digital College 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Melalui pendekatan coaching yang mendalam, kami membuka jalan bagi para pendidik untuk
                            membimbing remaja melewati proses transformasi mental menuju gerbang dunia perlu;iahan. Kami
                            merangkum tiga pilar utama dalam program ini:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700">
                            <li>
                                <strong class="font-bold text-gray-900">Saving the Music <span
                                        class="font-normal">(Soul-Centered Guidance):</span></strong>
                                Fokus kami bukan sekadar memperbaiki performa akademik atau nilai yang tampak di permukaan,
                                tetapi membimbing inti diri di baliknya.
                                Guru BK dilatih untuk menciptakan ruang aman yang memungkinkan siswa merasa cukup berdaya
                                untuk jujur—
                                tentang impian, ketakutan, dan arah masa depan mereka, baik di dalam maupun luar negeri.
                                Di sinilah proses bimbingan berubah dari sekadar “mengarahkan” menjadi “memampukan”.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">The Power of Future-Oriented Questions:</strong>
                                Melalui seni bertanya yang tepat (<em>Powerful Questions</em>), kami membantu membongkar
                                pola pikir yang terjebak pada narasi kegagalan masa lalu.
                                Alih-alih berfokus pada “mengapa”, Guru BK belajar mengarahkan pada “apa yang bisa dibangun
                                ke depan”.
                                Pendekatan ini mendorong siswa untuk mengenali nilai hidup mereka, serta merancang
                                pengalaman ideal yang ingin dicapai di universitas—
                                sehingga setiap keputusan lahir dari kesadaran, bukan sekadar tekanan.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">The Art of Deep Connection:</strong>
                                Transformasi sejati dimulai dari koneksi yang otentik.
                                Melalui kehadiran penuh (<em>being present</em>) dan kemampuan mendengar secara mendalam,
                                Guru BK mampu membangun kepercayaan yang selama ini dicari siswa.
                                Dengan teknik <em>verbal affirmation</em> yang tepat, mereka membantu siswa yang sebelumnya
                                merasa tidak terlihat
                                menjadi pribadi yang lebih percaya diri, fleksibel, dan siap menghadapi dunia perkuliahan
                                dengan ketangguhan baru.
                            </li>
                        </ul>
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

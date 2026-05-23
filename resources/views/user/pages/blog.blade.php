@extends('user.layouts.app')

@section('title', 'NLP Institute Indonesia - Home')

@section('content')
    {{-- Header --}}
    <header class="bg-themes-whiteblue py-32 sm:pb-12 pb-6">
        <div class="max-w-7xl mx-auto px-6">
            <div
                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-3xl px-4 py-6 md:py-0 sm:px-10 grid sm:grid-cols-2 gap-10 items-center">

                <!-- Text -->
                <header>
                    <h2 class="text-2xl sm:text-5xl font-bold mb-4">
                        News & <span class="text-themes-brown underline underline-offset-10 decoration-2">Events</span>
                    </h2>

                    <p class="max-w-lg text-xs sm:text-base">
                        Structured growth journeys designed for children, teenagers, and parents.
                    </p>
                </header>

                <!-- Illustration -->
                <figure class="flex justify-center md:justify-end order-1 md:order-2 max-md:hidden">
                    <img src="{{ asset('images/user/blog-page/pic001.png') }}" class="w-20 md:w-60 object-contain"
                        alt="Blog Illustration">
                </figure>

            </div>
        </div>
    </header>

    {{-- Blog Section --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white mb-12">
        <div class="max-w-7xl mx-auto px-6 ">

            <!-- Section Header -->
            <header class="mb-4 md:mb-12 flex items-center justify-between">
                <h2 class="text-lg sm:text-3xl font-bold">
                    Latest <span class="text-themes-gold">Articles</span>
                </h2>

                <span class="w-32 h-1 bg-linear-to-r from-themes-gold to-themes-darkbrown"></span>
            </header>

            <!-- Blog List -->
            <div
                class="max-sm:grid max-sm:grid-cols-2 gap-2 sm:space-y-12 max-sm:[&>*:nth-last-child(1):nth-child(odd)]:col-span-2">
                <!-- Article -->
                <a href="https://daerah.sindonews.com/read/1686375/6/program-ramadan-nlp-institute-indonesia-dapat-sambutan-positif-pimpinan-lpka-1773338590"
                    class="flex flex-col md:flex-row gap-2 sm:gap-6 bg-white rounded-2xl p-3 sm:p-6 shadow hover:shadow-lg hover:-translate-y-1.5 transition-transform">

                    <!-- Date -->
                    <div class="text-center md:text-left shrink-0">
                        <div class="text-xl sm:text-3xl font-bold text-gray-800">13</div>
                        <div class="text-xs sm:text-sm font-semibold text-themes-gold">Maret</div>
                    </div>

                    <!-- Thumbnail -->
                    <figure class="shrink-0">
                        <img src="https://pict.sindonews.net/webp/732/pena/news/2026/03/13/6/1686375/program-ramadan-nlp-institute-indonesia-dapat-sambutan-positif-pimpinan-lpka-wyp.webp"
                            class="w-full sm:w-56 h-25 sm:h-44 object-cover rounded-xl" alt="Blog image">
                    </figure>

                    <!-- Content -->
                    <article class="flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg sm:text-xl leading-tight font-bold mb-1 sm:mb-2 text-themes-gold">
                                Program Ramadan NLP Institute Indonesia
                            </h3>

                            <p class="text-xs sm:text-sm text-gray-600 mb-4 max-w-xl">
                                Kegiatan berbagi dan buka puasa bersama yang digelar NLP Institute Indonesia bagi anak
                                binaan di Lembaga Pembinaan Khusus Anak (LPKA) Kelas I Tangerang mendapat sambutan positif
                                dari jajaran pimpinan LPKA...
                            </p>
                        </div>

                        <p class="text-xs sm:text-sm hover:text-blue-900 text-blue-600 font-semibold">View This Article <i
                                class="fa-solid fa-arrow-right -rotate-45"></i></p>
                    </article>

                </a>
                <!-- Article -->
                <a href="https://jakarta.suaramerdeka.com/nasional/13416859063/momen-ramadan-nlp-institute-indonesia-beri-motivasi-anak-binaan-lpka-cintai-diri-sendiri-dan-rancang-masa-depan"
                    class="flex flex-col md:flex-row gap-2 sm:gap-6 bg-white rounded-2xl p-3 sm:p-6 shadow hover:shadow-lg hover:-translate-y-1.5 transition-transform">

                    <!-- Date -->
                    <div class="text-center md:text-left shrink-0">
                        <div class="text-xl sm:text-3xl font-bold text-gray-800">13</div>
                        <div class="text-xs sm:text-sm font-semibold text-themes-gold">Maret</div>
                    </div>

                    <!-- Thumbnail -->
                    <figure class="shrink-0">
                        <img src="https://static.promediateknologi.id/crop/0x0:0x0/750x0/webp/photo/p1/134/2026/03/13/c651f554-b57c-4c5d-9508-f95357ad61ad-2847726463.jpeg"
                            class="w-full sm:w-56 h-25 sm:h-44 object-cover rounded-xl" alt="Blog image">
                    </figure>

                    <!-- Content -->
                    <article class="flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg sm:text-xl leading-tight font-bold mb-1 sm:mb-2 text-themes-gold">
                                NLP Institute Indonesia menggelar program Ramadan
                            </h3>

                            <p class="text-xs sm:text-sm text-gray-600 mb-4 max-w-xl">
                                Turut hadir pada acara ini, yaitu Komisaris NLP Institute Indonesia Hendra Kusuma beserta tim...
                            </p>
                        </div>

                        <p class="text-xs sm:text-sm hover:text-blue-900 text-blue-600 font-semibold">View This Article <i
                                class="fa-solid fa-arrow-right -rotate-45"></i></p>
                    </article>

                </a>
            </div>
        </div>
    </section>

    {{-- Videos Section --}}
    {{-- <section class="bg-themes-whiteblue">
        <div class="max-w-7xl mx-auto px-6 py-10">

            <!-- Section Header -->
            <header class="mb-4 md:mb-12 flex items-center justify-between">
                <span class="w-32 h-1 bg-linear-to-r from-themes-gold to-themes-darkbrown"></span>
                <h2 class="text-lg md:text-3xl font-bold">
                    Latest <span class="text-themes-gold">Video</span>
                </h2>

            </header>

               <!-- Cards Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 lg:gap-8 max-sm:[&>*:nth-last-child(1):nth-child(odd)]:col-span-2">

                <!-- Card -->
                <a href="#" class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm hover:shadow-md transition group">
                    <div class="relative overflow-hidden rounded-2xl">
                        <img src="https://picsum.photos/600/400"
                            class="w-full h-30 md:h-35 lg:h-56 object-cover group-hover:scale-105 transition duration-500" alt="Blog Image">

                        <!-- Arrow Button -->
                        <div class="absolute top-3 right-3">
                            <div
                                class="sm:py-3 sm:px-2.5 py-2 px-1.5 bg-black text-white rounded-full flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i
                                    class="fa-solid fa-play inline-block text-xs sm:text-sm group-hover:text-base transition-transform"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5">
                        <p class="text-xs sm:text-sm text-gray-600">
                            Subtitle
                        </p>
                        <h3 class="font-semibold text-sm sm:text-lg mb-2">Title</h3>
                        <hr class="my-4">
                        <p class="text-xs sm:text-sm hover:text-blue-900 text-blue-600 font-semibold">See This Video <i class="fa-solid fa-arrow-right -rotate-45"></i></p>
                    </div>
                </a>


            </div>
        </div>
    </section> --}}

@endsection

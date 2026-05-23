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
                    <i class="fa-solid fa-star"></i> For Kids & Teenager Growth
                </span>
            </div>

            <!-- Heading -->
            <div>
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Kids & <span class="text-themes-gold">Teens</span> Program
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Empower your child with emotional intelligence, learning strategies, and confidence they need to thrive
                    in school, relationships, and life.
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
                    <img src="{{ asset('images/user/programs/program-teens/001.jpg') }}"
                        alt="Pembicara sedang mempresentasikan materi di hadapan peserta berbaju merah"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Top Right -->
                <figure class="col-span-1 max">
                    <img src="{{ asset('images/user/programs/program-teens/002.jpg') }}"
                        alt="Foto bersama seluruh peserta dan panitia acara Rise and Shine di Gereja Santo Thomas Rasul"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="eager" width="600" height="400" />
                </figure>

                <!-- Bottom Left – highlighted with purple border -->
                <figure class="col-span-1 max ">
                    <img src="{{ asset('images/user/programs/program-teens/003.jpg') }}"
                        alt="Peserta duduk mendengarkan sesi materi dari pembicara"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

                <!-- Bottom Right -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-teens/004.jpg') }}"
                        alt="Pembicara wanita berbaju navy memegang mikrofon saat sesi presentasi"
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
                        <span class="text-black">SEPTEMBER</span> 2025
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                Rise & Shine/LIGHT UP YOUR LIGHT
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                Gereja Santo Thomas Rasul 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Setiap perjalanan besar selalu dimulai dari satu langkah keberanian untuk keluar dari zona
                            nyaman.
                            LIGHT UP YOUR LIGHT hadir bukan hanya sebagai program pelatihan biasa, melainkan sebuah titik
                            balik emosional
                            dan mental bagi para remaja untuk menggali kekuatan sejati yang selama ini tersembunyi di balik
                            keraguan diri.
                        </p>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Melalui rangkaian pengalaman di LIGHT UP YOUR LIGHT, kami membuka jalan bagi kamu untuk melewati
                            proses
                            "pembongkaran" pola pikir lama menuju puncak performa baru. Kami merangkum tiga aspek utama
                            transformasi
                            dalam acara ini:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700">
                            <li>
                                <strong class="font-bold text-gray-900">Mastering the Growth Mindset:</strong>
                                Bagaimana kamu mengubah hambatan mental (<em>limiting beliefs</em>) menjadi keberanian untuk
                                mengambil peluang besar.
                                Kamu akan belajar bahwa kegagalan hanyalah batu loncatan. Dari yang dulunya ragu-ragu dan
                                takut salah, kini
                                bertransformasi menjadi pribadi yang berani mencoba dan visioner.
                            </li>
                            <li>
                                <strong class="font-bold text-gray-900">The Mindset Diagnostic <span
                                        class="font-normal">("What Kind of Mindset Do You Have?"):</span></strong>
                                Melalui aktivitas interaktif ini, kami membedah navigasi mentalmu. Menggunakan pendekatan
                                metodologi NLP yang
                                berafiliasi dengan NLP University, Santa Cruz, kami membantumu mengenali apakah pola pikirmu
                                selama ini membangun
                                atau justru membatasi. Kamu akan belajar cara tetap tenang, fokus, dan tangguh di tengah
                                tekanan akademik maupun sosial.
                            </li>
                            <li>
                                <strong class="font-bold text-gray-900">Radiating Personal Success:</strong>
                                Ini adalah bukti nyata bahwa ketika komunikasi internal dan cara pandang seseorang selaras,
                                dunia luar akan mengikuti.
                                Dari peningkatan prestasi, kepercayaan diri yang meledak, hingga kemampuan memimpin rekan
                                sebaya. Kami menyiapkan kamu
                                untuk menjadi Champion yang siap bersinar di panggung dunia.
                            </li>
                        </ul>
                    </section>

                </article>
            </div>
        </article>
    </section>

    {{-- card 2 --}}
    <section class="bg-themes-whiteblue py-12">
        <article class="max-w-7xl mx-auto px-6">

            <!-- Photo Grid -->
            <section aria-label="Dokumentasi acara Rise &amp; Shine"
                class="grid sm:grid-cols-2 sm:grid-rows-1 gap-1 sm:gap-2 mb-6 sm:mb-8">

                <!-- Top Left -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-teens/005.jpg') }}"
                        alt="Pembicara sedang mempresentasikan materi di hadapan peserta berbaju merah"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-35 sm:h-full object-cover"
                        loading="eager" />
                </figure>


                <!-- Bottom Right -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-teens/006.jpg') }}"
                        alt="Pembicara wanita berbaju navy memegang mikrofon saat sesi presentasi"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-35 sm:h-full object-cover"
                        loading="lazy" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->
                <aside class="relative w-8 flex justify-center">
                    <span
                        class="absolute top-1/8 md:top-1/4 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-4xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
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
                            Merupakan program pengembangan diri komprehensif yang dirancang khusus bagi remaja usia 12-19
                            tahun. Kami memfasilitasi para peserta untuk mengenali potensi terbaik dalam diri mereka dan
                            bertransformasi menjadi pribadi yang lebih unggul.
                        </p>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Keunggulan LCTW Teens Camp:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700">
                            <li>
                                <strong class="font-bold text-gray-900">Pembelajaran Berbasis Pengalaman:</strong>
                                Belajar tidak lagi sebatas teori, tetapi melalui simulasi nyata dan aktivitas interaktif
                                yang dirancang untuk menciptakan pengalaman mendalam.
                                Setiap momen dirancang agar peserta tidak hanya memahami, tetapi benar-benar merasakan dan
                                menginternalisasi nilai-nilai kehidupan.
                                Dari sekadar “tahu” menjadi “terbentuk”, karena pengalaman adalah guru terbaik yang
                                meninggalkan kesan jangka panjang.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Lingkungan yang Aman dan Positif:</strong>
                                Didampingi oleh fasilitator berpengalaman dalam suasana yang suportif dan aman secara
                                psikologis,
                                peserta diberikan ruang untuk menjadi diri sendiri tanpa takut dihakimi.
                                Di sinilah keberanian tumbuh—untuk berbicara, berekspresi, dan mengeksplorasi potensi diri
                                secara autentik.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Penemuan Diri & Ketahanan:</strong>
                                Program ini membantu peserta menggali jati diri, memahami kekuatan unik mereka, serta
                                memetakan arah masa depan secara lebih jelas.
                                Tidak hanya itu, mereka juga dilatih membangun mental tangguh—kemampuan untuk bangkit,
                                bertahan, dan terus maju
                                meskipun menghadapi tekanan dan tantangan nyata.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Berorientasi ke Masa Depan:</strong>
                                Lebih dari sekadar motivasi sesaat, peserta dibekali dengan strategi konkret dan pola pikir
                                yang relevan
                                untuk menghadapi dinamika dunia nyata.
                                Fokusnya adalah membangun kesiapan jangka panjang—agar mereka tidak hanya bermimpi besar,
                                tetapi juga memiliki langkah nyata untuk mewujudkannya.
                            </li>
                        </ul>
                    </section>

                </article>
            </div>
        </article>
    </section>

    {{-- card 3 --}}
    <section class="bg-themes-white py-12">
        <article class="max-w-7xl mx-auto px-6">

            <!-- Photo Grid -->
            <section aria-label="Dokumentasi acara Rise &amp; Shine"
                class="grid sm:grid-cols-2 sm:grid-rows-1 gap-1 sm:gap-2 mb-6 sm:mb-8">

                <!-- Top Left -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-teens/007.jpg') }}"
                        alt="Pembicara sedang mempresentasikan materi di hadapan peserta berbaju merah"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-35 sm:h-full object-cover"
                        loading="eager" width="600" height="400" />
                </figure>


                <!-- Bottom Right -->
                <figure class="col-span-1">
                    <img src="{{ asset('images/user/programs/program-teens/008.jpg') }}"
                        alt="Pembicara wanita berbaju navy memegang mikrofon saat sesi presentasi"
                        class="rounded-xl transform hover:-translate-y-1 transition-transform hover:shadow-xl w-full h-35 sm:h-full object-cover"
                        loading="lazy" width="600" height="400" />
                </figure>

            </section>


            {{-- Body --}}
            <div class="flex">
                <!-- Tanggal -->
                <aside class="relative w-8 flex justify-center">
                    <span
                        class="absolute top-1/8 md:top-2/7 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-4xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
                        <span class="text-black">APRIL</span> 2025
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                Success Story of IFF Camp
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                NLP Institute Indonesia 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Setiap perjalanan besar selalu dimulai dari satu langkah keberanian untuk keluar dari zona
                            nyaman. IFF Camp hadir bukan hanya sebagai program pelatihan biasa, melainkan sebuah titik balik
                            emosional dan mental bagi para alumni untuk menggali kekuatan sejati yang selama ini tersembunyi
                            di balik keraguan diri.
                        </p>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">

                            Apa yang Kami Bagikan di Success Story Ini? <br>
                            Melalui seri Success Story ini, kami membuka tirai perjalanan para alumni yang telah berhasil
                            melewati proses "pembongkaran" diri hingga mencapai puncak performa baru. Kami merangkum tiga
                            aspek utama transformasi mereka:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700">
                            <li>
                                <strong class="font-bold text-gray-900">Transformasi Karakter & Pola Pikir:</strong>
                                Bagaimana para alumni mengubah hambatan mental (<em>limiting beliefs</em>) menjadi
                                keberanian untuk mengambil peluang besar.
                                Kamu akan menyaksikan perjalanan mereka yang dulunya penuh keraguan, kini berkembang menjadi
                                pribadi yang tegas, percaya diri, dan visioner.
                                Sebuah proses pembentukan ulang cara berpikir yang membuka pintu menuju potensi terbaik
                                dalam diri.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Ketangguhan Menghadapi Tantangan <span
                                        class="font-normal">(Mental Resilience & NLP Approach):</span></strong>
                                Melalui metodologi NLP yang telah kami terapkan sejak 2007 dan berafiliasi dengan NLP
                                University, Santa Cruz,
                                para alumni dibekali kemampuan untuk mengelola tekanan, menjaga fokus, dan tetap stabil
                                secara emosional.
                                Kamu akan memahami bagaimana mereka mampu bertahan dan bahkan bertumbuh di tengah situasi
                                krisis dan tantangan hidup yang kompleks.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Pencapaian Luar Biasa:</strong>
                                Ini adalah bukti nyata bahwa ketika komunikasi internal dan cara pandang seseorang selaras,
                                maka realitas eksternal pun ikut berubah.
                                Dari kesuksesan karier, hubungan yang lebih harmonis, hingga keberhasilan membangun bisnis
                                dari nol—
                                para alumni menunjukkan bahwa transformasi diri bukan hanya konsep, tetapi hasil nyata yang
                                bisa dicapai.
                            </li>
                        </ul>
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
                    <img src="{{ asset('images/user/programs/program-teens/009.jpg') }}"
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
                        class="absolute top-1/8 md:top-2/5 -translate-y-1/2 rotate-270 whitespace-nowrap text-2xl md:text-4xl font-bold text-themes-gold underline underline-offset-20 decoration-2">
                        <span class="text-black">FEBRUARI</span> 2025
                    </span>
                </aside>

                <!-- Konten -->
                <article class="ps-8 sm:ps-15 flex-1">

                    <!-- Header -->
                    <header class="mb-4">
                        <div
                            class="bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] inline-block px-4 py-2 rounded-md">
                            <h1 class="text-sm sm:text-base font-bold text-black">
                                Indonesia Future Founder
                            </h1>
                            <p class="text-xs sm:text-sm text-gray-700">
                                Sentul Bogor 📍
                            </p>
                        </div>
                    </header>

                    <!-- Body Content -->
                    <section aria-label="Deskripsi program">
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Indonesia Future Founder (IFF) hadir bukan hanya sebagai program pelatihan biasa, melainkan
                            sebuah titik balik emosional dan mental bagi para calon pemimpin muda untuk menggali kekuatan
                            sejati yang selama ini tersembunyi di balik keraguan diri.
                        </p>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4 text-gray-700">
                            Melalui seri IFF, kami membuka tirai perjalanan para "Future Founders" yang telah berhasil
                            melewati proses "pembongkaran" diri hingga mencapai puncak performa baru. Kami merangkum tiga
                            aspek utama transformasi mereka:
                        </p>
                        <ul class="list-disc list-outside pl-5 sm:pl-6 space-y-4 text-xs sm:text-sm text-gray-700">
                            <li>
                                <strong class="font-bold text-gray-900">Transformasi Karakter & Growth Mindset:</strong>
                                Bagaimana para calon founder mengubah hambatan mental (<em>limiting beliefs</em>) menjadi
                                keberanian untuk mengambil peluang besar.
                                Melalui aktivitas reflektif <span class="font-normal">("What Kind of Mindset Do You
                                    Have?")</span>, kamu akan melihat bagaimana mereka yang awalnya ragu
                                kini bertransformasi menjadi pemimpin yang tegas, adaptif, dan visioner—siap menghadapi
                                dinamika dunia nyata.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Ketangguhan Menghadapi Tantangan Global <span
                                        class="font-normal">(Mental Resilience & NLP Approach):</span></strong>
                                Kami membagikan bagaimana metodologi NLP yang telah kami terapkan sejak 2007, berafiliasi
                                dengan NLP University, Santa Cruz,
                                menjadi sistem navigasi mental bagi para founder muda.
                                Dari kemampuan menjaga ketenangan, mempertahankan fokus, hingga membangun ketangguhan di
                                tengah tekanan kompetisi global—
                                ini adalah fondasi mentalitas baja yang dibangun melalui pendekatan <em>Success Factor
                                    Modeling™</em>.
                            </li>

                            <li>
                                <strong class="font-bold text-gray-900">Pencapaian Luar Biasa <span
                                        class="font-normal">(The Champion's Legacy):</span></strong>
                                Dari keberhasilan menciptakan inovasi, membangun kepemimpinan yang berdampak, hingga
                                mengeksekusi ide dari nol menjadi nyata.
                                Ini adalah bukti bahwa ketika komunikasi internal selaras dengan misi <em>"Light Up Your
                                    Light"</em>,
                                maka realitas eksternal—baik dalam karier maupun bisnis—akan mengikuti.
                                Kami menyiapkan kamu untuk tidak hanya sukses, tetapi meninggalkan jejak sebagai seorang
                                Champion sejati.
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

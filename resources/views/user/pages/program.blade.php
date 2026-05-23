@extends('user.layouts.app')

@section('title', 'NLP Institute Indonesia - Home')

@section('content')
    <!-- Hero Section -->
    <section class="bg-themes-whiteblue py-32 pb-6">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Badge -->
            <div class="flex justify-center mb-3 sm:mb-6">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium">
                    <i class="fa-solid fa-star"></i> Transformational Programs
                </span>
            </div>
            <!-- Heading -->
            <div>
                <h2 class="sm:max-w-xl text-center mx-auto text-2xl sm:text-5xl font-bold leading-tight mb-3 sm:mb-6">
                    Our <span class="text-themes-gold">Transformational</span> Programs
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Structured growth journeys designed for children, teenagers, and parents.
                    Build emotional intelligence, unlock potential, and create lasting
                    transformation through evidence-based NLP coaching.
                </p>
            </div>
        </div>
    </section>

    {{-- Programs section --}}
    {{-- card 1 --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white">
        <div class="max-w-7xl mx-auto px-6 py-6 sm:py-12">
            <div class="grid md:grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-10 items-center">
                {{-- Image --}}
                <figure>
                    <img src="{{ asset('images/user/home-page/pic006.png') }}"
                        class="rounded-2xl shadow-lg w-full object-cover lg:h-full md:h-60 h-40">
                </figure>

                {{-- Information --}}
                <div>
                    {{-- header part --}}
                    <header class="mb-3 sm:mb-5">
                        <span
                            class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-3 py-1 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium">
                            For Kids & Teenager Growth
                        </span>

                        <h2 class="text-xl sm:text-3xl font-bold my-1 sm:my-3">
                            Kids & <span class="text-themes-gold">Teens</span> Program
                        </h2>

                        <p class="text-gray-600 max-w-xl max-sm:text-xs">
                            Empower your child with emotional intelligence, learning strategies,
                            and confidence they need to thrive in school, relationships,
                            and life.
                        </p>
                    </header>

                    {{-- card part --}}
                    <article class="mb-3 sm:mb-5">
                        <div class="grid grid-cols-2 gap-2 md:gap-6">
                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Pembelajaran Berbasis
                                    Pengalaman</h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Belajar lewat simulasi dan aktivitas seru (bukan teori membosankan) agar nilai-nilai
                                    kehidupan tertanam lebih dalam dan berkesan.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Lingkungan yang Aman dan
                                    Positif</h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Didampingi fasilitator ahli dalam ekosistem yang aman secara psikologis, sehingga remaja
                                    berani berekspresi dan mengeksplorasi jati diri.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Penemuan Diri & Ketahanan
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Membantu peserta memetakan impian masa depan dan membangun mental baja (ketangguhan)
                                    untuk
                                    mewujudkannya secara nyata.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Berorientasi ke Masa Depan
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Bukan sekadar motivasi sesaat, tapi pembekalan strategi konkret untuk menghadapi
                                    tantangan
                                    dunia nyata di masa depan.
                                </p>
                            </article>

                        </div>
                    </article>

                    {{-- button part --}}
                    <a href="{{ url('/program-teens') }}"
                        class="w-full inline-block bg-[linear-gradient(135deg,rgba(206,158,58),rgba(210,195,162))] hover:bg-amber-600 rounded-full px-6 py-3 text-center hover:shadow-xl hover:-translate-y-1 transition-transform group">
                        <div class=" text-white text-xs sm:text-sm font-bold">
                            <i class="fa-solid fa-star group-hover:rotate-180 transition-transform"></i> Learn More About
                            This Program
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- card 2 --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white">
        <div class="max-w-7xl mx-auto px-6 py-6 sm:py-12">
            <div class="grid md:grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-10 items-center">
                {{-- Information --}}
                <div class="order-2 md:order-1">
                    {{-- header part --}}
                    <header class="mb-3 sm:mb-5">
                        <span
                            class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-3 py-1 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium">
                            Empowering the Next Generation
                        </span>

                        <h2 class="text-xl sm:text-3xl font-bold my-1 sm:my-3">
                            <span class="text-themes-gold">Parents </span> Program
                        </h2>

                        <p class="text-gray-600 max-w-xl max-sm:text-xs">
                            Memberdayakan orang tua untuk menjadi pelatih inspiratif bagi anak melalui strategi praktis
                            berbasis NLP, membangun fondasi keluarga yang kuat dan mental anak yang tangguh.
                        </p>
                    </header>

                    {{-- card part --}}
                    <article class="mb-3 sm:mb-5">
                        <div class="grid grid-cols-2 gap-2 md:gap-6">
                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Mindset Understanding</h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Membangun ketahanan mental anak sejak dini.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Effective Dialogue</h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Teknik berbicara dengan anak agar pesan diterima dan anak merasa didengar.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Deep Connection
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Menciptakan ikatan aman, suportif, dan motivasi emosional yang tepat.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Problem Solving /
                                    Mentoring
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Membantu anak menemukan solusi mandiri dan membangun fondasi masa depan.
                                </p>
                            </article>
                        </div>
                    </article>

                    {{-- button part --}}
                    <a href="{{ url('/program-parents') }}"
                        class="w-full inline-block bg-[linear-gradient(135deg,rgba(206,158,58),rgba(210,195,162))] hover:bg-amber-600 rounded-full px-6 py-3 text-center hover:shadow-xl hover:-translate-y-1 transition-transform group">
                        <div class=" text-white text-xs sm:text-sm font-bold">
                            <i class="fa-solid fa-star group-hover:rotate-180 transition-transform"></i> Learn More About
                            This Program
                        </div>
                    </a>
                </div>

                {{-- Image --}}
                <figure class="order-1 md:order-2">
                    <img src="{{ asset('images/user/home-page/pic008.png') }}"
                        class="rounded-2xl shadow-lg w-full object-cover lg:h-full md:h-60 h-40">
                </figure>
            </div>
        </div>
    </section>

    {{-- card 3 --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white">
        <div class="max-w-7xl mx-auto px-6 py-6 sm:py-12">
            <div class="grid md:grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-10 items-center">
                {{-- Image --}}
                <figure>
                    <img src="{{ asset('images/user/home-page/pic007.png') }}"
                        class="rounded-2xl shadow-lg w-full object-cover lg:h-full md:h-60 h-40">
                </figure>

                {{-- Information --}}
                <div>
                    {{-- header part --}}
                    <header class="mb-3 sm:mb-5">
                        <span
                            class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-3 py-1 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium">
                            Adolescent Growth & Guidance
                        </span>

                        <h2 class="text-xl sm:text-3xl font-bold my-1 sm:my-3">
                            Lecture's <span class="text-themes-gold">Program</span>
                        </h2>

                        <p class="text-gray-600 max-w-xl max-sm:text-xs">
                            Melalui pendekatan coaching yang mendalam, program ini membuka jalan bagi pendidik untuk
                            membimbing remaja melewati transformasi mental menuju dunia perkuliahan.
                        </p>
                    </header>

                    {{-- card part --}}
                    <article class="mb-3 sm:mb-5">
                        <div class="grid grid-cols-2 gap-2 md:gap-6">
                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Soul-Centered Guidance</h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Fokus pada membimbing jiwa siswa, bukan hanya nilai akademik. Menciptakan ruang aman
                                    agar siswa berani jujur tentang impian kuliahnya.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Future-Oriented Questions</h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Menggunakan pertanyaan yang memicu solusi, bukan alasan kegagalan. Membantu siswa
                                    menyadari nilai hidup dan kualitas pengalaman yang ingin dicapai.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Deep Connection
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Kehadiran utuh dan pendengaran mendalam membangun kepercayaan diri siswa.
                                </p>
                            </article>

                            <article
                                class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-3 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                                <h3 class="font-bold mb-2 text-themes-brown max-sm:leading-tight text-sm md:text-lg">
                                    Transformative Mentoring
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600">
                                    Mentransformasi siswa menjadi pribadi fleksibel, tangguh, dan siap menghadapi dunia
                                    perkuliahan.
                                </p>
                            </article>

                        </div>
                    </article>

                    {{-- button part --}}
                    <a href="{{ url('/program-lectures') }}"
                        class="w-full inline-block bg-[linear-gradient(135deg,rgba(206,158,58),rgba(210,195,162))] hover:bg-amber-600 rounded-full px-6 py-3 text-center hover:shadow-xl hover:-translate-y-1 transition-transform group">
                        <div class=" text-white text-xs sm:text-sm font-bold">
                            <i class="fa-solid fa-star group-hover:rotate-180 transition-transform"></i> Learn More About
                            This Program
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Comparison Section --}}
    <section class="bg-themes-whiteblue">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <!-- Badge -->
            <div class="flex justify-center">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-6">
                    Program Comparison
                </span>
            </div>

            <!-- Heading -->
            <div class="mb-6 sm:mb-12">
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Compare Our <span class="text-themes-gold">Programs</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Each program is designed with specific age groups and outcomes in mind. Find the perfect fit for your
                    family's transformation journey.
                </p>
            </div>

            <!-- Grid Programs -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 sm:gap-5 mb-12">
                <!-- Card 1 -->
                <article
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] rounded-2xl p-3 sm:p-8 shadow-sm border-2 border-themes-gold/50 hover:-translate-y-1 hover:shadow-lg flex flex-col justify-between">
                    <div class="mb-15 md:mb-20 lg:mb-40">
                        <div
                            class="bg-[linear-gradient(135deg,#debe8d,#d4b472)] px-1 sm:px-3 py-2 w-full rounded-full text-center font-semibold max-sm:text-xs">
                            Ages 6-17
                        </div>
                        <h3 class="text-base sm:text-xl my-3 sm:my-5 font-bold ">
                            Kids and Teens Program
                        </h3>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Duration : 12 Weeks
                        </p>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Format : Weekly 90-min sessions
                        </p>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Primary Focus :
                        </p>
                        <p class="text-themes-brown font-semibold max-sm:text-xs">
                            Emotional Intelligence & Confidence
                        </p>
                    </div>


                    <div>
                        <h4 class="font-semibold max-sm:text-xs mb-3">
                            Key Outcome :
                        </h4>

                        <ul class="space-y-2 text-gray-700 list-disc list-inside max-sm:text-xs">
                            <li>Self-awareness & emotional regulation</li>
                            <li>Improved academic performance</li>
                            <li>Enhanced social skills</li>
                            <li>Resilience & growth mindset</li>
                        </ul>
                    </div>

                </article>

                <!-- Card 2 -->
                <article
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] rounded-2xl p-3 sm:p-8 shadow-sm border-2 border-themes-gold/50 hover:-translate-y-1 hover:shadow-lg flex flex-col justify-between">
                    <div class="mb-15 md:mb-20 lg:mb-40">
                        <div
                            class="bg-[linear-gradient(135deg,#debe8d,#d4b472)] px-1 sm:px-3 py-2 w-full rounded-full text-center font-semibold max-sm:text-xs">
                            Parents & Caregivers
                        </div>
                        <h3 class="text-base sm:text-xl my-3 sm:my-5 font-bold ">
                            Parents Program
                        </h3>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Duration : 8 Weeks
                        </p>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Format : Weekly 2-hour workshops
                        </p>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Primary Focus :
                        </p>
                        <p class="text-themes-brown font-semibold max-sm:text-xs">
                            Conscious Parenting & Communication
                        </p>
                    </div>


                    <div>
                        <h4 class="font-semibold max-sm:text-xs mb-3">
                            Key Outcome :
                        </h4>

                        <ul class="space-y-2 text-gray-700 list-disc list-inside max-sm:text-xs">
                            <li>Effective parent-child communication</li>
                            <li>Stress management techniques</li>
                            <li>Supportive home environment</li>
                            <li>Family harmony & bonding</li>
                        </ul>
                    </div>

                </article>

                <!-- Card 3 -->
                <article
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] rounded-2xl p-3 sm:p-8 shadow-sm border-2 border-themes-gold/50 hover:-translate-y-1 hover:shadow-lg flex flex-col justify-between max-sm:col-span-2">
                    <div class="mb-15 md:mb-20 lg:mb-40">
                        <div
                            class="bg-[linear-gradient(135deg,#debe8d,#d4b472)] px-1 sm:px-3 py-2 w-full rounded-full text-center font-semibold max-sm:text-xs">
                            Ages 17+
                        </div>
                        <h3 class="text-base sm:text-xl my-3 sm:my-5 font-bold ">
                            Lecturer's Program
                        </h3>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Duration : 12 Weeks
                        </p>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Format : Weekly 90-min sessions
                        </p>
                        <p class="text-gray-700 mb-2 sm:mb-3 max-sm:text-xs">
                            Primary Focus :
                        </p>
                        <p class="text-themes-brown font-semibold max-sm:text-xs">
                            University Readiness & Leadership
                        </p>
                    </div>


                    <div>
                        <h4 class="font-semibold max-sm:text-xs mb-3">
                            Key Outcome :
                        </h4>

                        <ul class="space-y-2 text-gray-700 list-disc list-inside max-sm:text-xs">
                            <li>Career clarity & planning</li>
                            <li>Leadership & public speaking</li>
                            <li>Self-coaching & resilience</li>
                            <li>Professional networking skills</li>
                        </ul>
                    </div>

                </article>
            </div>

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

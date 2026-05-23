@extends('user.layouts.app')

@section('title', 'NLP Institute Indonesia - Home')

@section('content')

    <!-- Hero Section -->
    <section class="bg-themes-whiteblue py-32 max-sm:pb-12">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <span
                        class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium">
                        <i class="fa-solid fa-heart"></i> NLP INSTITUTE INDONESIA
                    </span>

                    <h2 class="text-3xl sm:text-5xl font-bold leading-tight my-1 sm:my-6">
                        Scholar's <span class="text-themes-gold">Mind 🎓</span><br>
                        A Moma's <span class="text-themes-darkbrown">Heart ❤️</span>
                    </h2>

                    <h3 class="text-base sm:text-xl font-semibold mb-1 sm:mb-6">
                        Passionate Coach for All Season.
                    </h3>

                    <p class="text-xs sm:text-base text-gray-600">
                        NLP transforms the educational landscape by
                        providing targeted development programs for Kids & Teens.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 py-8">
                        <a href="{{ url('/program') }}"
                            class="text-xs sm:text-base bg-themes-gold text-white px-6 py-3 rounded-full font-medium group hover:bg-themes-darkbrown transition">
                            Explore Programs <i
                                class="fa-solid fa-arrow-right group-hover:translate-x-1 transition transform duration-300"></i>
                        </a>
                        {{-- <a href="#"
                            class="text-xs sm:text-base border border-themes-gold text-themes-gold px-6 py-3 rounded-full font-medium group hover:bg-themes-gold hover:text-white transition">
                            Contact <i
                                class="fa-solid fa-arrow-right -rotate-45 inline-block group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a> --}}
                    </div>

                    <div class="max-w-6xl">
                        <!-- Title with lines -->
                        <div class="flex items-center justify-between gap-5 mb-8">
                            <div class="h-px bg-gray-400 lg:w-24 md:w-52 w-10"></div>
                            <h2 class="sm:text-xl text-xs font-semibold text-themes-darkbrown text-center">
                                Our International Affiliation
                            </h2>
                            <div class="h-px bg-gray-400 lg:w-24 md:w-52 w-10"></div>
                        </div>

                        <!-- Logos -->
                        <div class="grid grid-cols-4 md:grid-cols-4 gap-0 md:gap-10 items-center justify-items-center">

                            <img loading="eager" src="{{ asset('images/user/home-page/logo001.png') }}"
                                class="h-16 md:h-24 object-contain hover:backdrop-grayscale transition-transform duration-300">

                            <img loading="eager" src="{{ asset('images/user/home-page/logo002.png') }}"
                                class="h-16 md:h-24 object-contain">

                            <img loading="eager" src="{{ asset('images/user/home-page/logo003.png') }}"
                                class="h-16 md:h-24 object-contain">

                            <img loading="eager" src="{{ asset('images/user/home-page/logo004.png') }}"
                                class="h-16 md:h-24 object-contain">

                        </div>

                        <!-- Bottom divider -->
                        <div class="mt-8 border-t border-gray-400"></div>

                    </div>
                </div>

                <!-- Right Images -->
                <div class="grid grid-cols-3 gap-6 max-sm:hidden">

                    <!-- Gambar kiri atas (besar) -->
                    <div class="col-span-2 row-span-1 h-100">
                        <img src="{{ asset('images/user/home-page/pic001.png') }}"
                            class="w-full h-full object-cover rounded-2xl hover:shadow-lg hover:-translate-y-1 transition-transform">
                    </div>

                    <!-- Gambar kanan atas (tinggi/portrait) -->
                    <div class="col-span-1 row-span-2 h-156.25">
                        <img src="{{ asset('images/user/home-page/pic002.png') }}"
                            class="w-full h-full object-cover rounded-2xl hover:shadow-lg hover:-translate-y-1 transition-transform">
                    </div>

                    <!-- Gambar kiri bawah -->
                    <div class="col-span-1 h-50">
                        <img src="{{ asset('images/user/home-page/pic003.png') }}"
                            class="w-full h-full object-cover rounded-2xl hover:shadow-lg hover:-translate-y-1 transition-transform">
                    </div>

                    <!-- Gambar kanan bawah -->
                    <div class="col-span-1 h-50">
                        <img src="{{ asset('images/user/home-page/pic004.png') }}"
                            class="w-full h-full object-cover rounded-2xl hover:shadow-lg hover:-translate-y-1 transition-transform">
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Badge -->
            <div class="flex justify-center mb-3 sm:mb-6">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium">
                    <i class="fa-solid fa-star"></i> About Our Approach
                </span>
            </div>

            <!-- Heading -->
            <div class="mb-6 sm:mb-12">
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Transforming Lives Through <br><span class="text-themes-gold">Science-Backed NLP</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    We believe every child, teenager, and parent has unlimited potential.
                    Our mission is to unlock that potential through evidence-based Neuro-Linguistic Programming.
                </p>
            </div>

            <!-- Main Grid -->
            <div class="grid lg:grid-cols-2 gap-6 sm:gap-12 items-start">

                <!-- LEFT SIDE -->
                <div>
                    <!-- Mission -->
                    <div
                        class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-4 sm:p-6 rounded-3xl flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition-transform">
                        <div class="flex flex-column items-center pb-3 sm:pb-5">
                            <div class="inline-block">
                                <div class="px-3 py-3 rounded-2xl bg-themes-gold flex">
                                    <i class="fa-solid fa-bullseye text-themes-brown text-base sm:text-2xl"></i>
                                </div>
                            </div>
                            <h3 class="font-semibold text-base sm:text-lg ps-2">Mission</h3>
                        </div>

                        <ul class="text-xs sm:text-sm text-gray-700 list-disc pl-5 space-y-1 ">
                            <li>To develop and maximize Human Potentials</li>
                            <li>To deliver High Quality of Training and Coaching with Passion for Excellence</li>
                            <li>To consistently Improve with Continuity of Learning</li>
                            <li>To contribute and be Socially Responsible for Community</li>

                        </ul>
                    </div>
                    <!-- Cards -->
                    <div class="mt-3 sm:mt-8 grid grid-cols-2 gap-6">
                        <!-- Vision -->
                        <div
                            class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-4 sm:p-6 rounded-3xl flex flex-col hover:shadow-xl hover:-translate-y-1 transition-transform">
                            <div class="flex max-sm:flex-col items-center">
                                <div class="inline-block max-sm:mb-2">
                                    <div class="px-3 py-3 rounded-2xl bg-themes-gold flex">
                                        <i class="fa-solid fa-heart text-themes-brown text-base sm:text-2xl"></i>
                                    </div>
                                </div>
                                <h3 class="font-semibold text-base sm:text-lg max-sm:text-center leading-tight sm:ps-2">
                                    Vision</h3>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-700">
                                <br>To create a better life by transforming people through training and coaching.
                            </p>
                        </div>
                        <!-- Achievement -->
                        <div
                            class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-4 sm:p-6 rounded-3xl flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition-transform">
                            <div class="flex max-sm:flex-col items-center">
                                <div class="inline-block max-sm:mb-2">
                                    <div class="px-3 py-3 rounded-2xl bg-themes-gold flex">
                                        <i class="fa-solid fa-trophy text-themes-brown text-base sm:text-2xl"></i>
                                    </div>
                                </div>
                                <h3 class="font-semibold text-base sm:text-lg max-sm:text-center leading-tight sm:ps-2">Our
                                    Achievements</h3>
                            </div>

                            <p class="text-xs sm:text-sm text-gray-700">
                                <br>Milestone <strong>10,000+</strong> Coachee. <br><br>
                                Proven story to more than <strong>10,000 Alumni</strong>
                                who is <strong>break free from limits.</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="space-y-4 sm:space-y-8">
                    <div>
                        <h3 class="text-lg sm:text-2xl font-bold mb-1 sm:mb-3">Our Focus</h3>
                        <p class="text-gray-600 leading-relaxed text-xs sm:text-sm">
                            After 17 years raising a Champion, we’ve experienced that
                            individuals who have a strong foundation for success
                            can unlock their potential at a young age.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg sm:text-2xl font-bold mb-1 sm:mb-3">
                            What is NLP <span class="text-themes-darkbrown">Institute Indonesia?</span>
                        </h3>
                        <p class="text-gray-600 leading-relaxed text-xs sm:text-sm">
                            NLP (Neuro-Linguistic Programming) is a cutting-edge thinking technology that serves as the
                            heart of communication and transformation across all aspects of human life, from business
                            and leadership to health. <br><br>

                            As a global innovation that has empowered millions, we introduce NLP Next Generation, moving
                            beyond conventional techniques toward a systemic and generative approach. <br><br>

                            Through 'field-based' techniques and a whole-system perspective (fourth position), this
                            Third Generation NLP focuses on higher levels of learning including identity, vision, and
                            mission to drive profound change for individuals, teams, and organizational culture as a
                            whole.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg sm:text-2xl font-bold mb-1 sm:mb-3">
                            Why We Are <span class="text-themes-darkbrown">Different?</span>
                        </h3>
                        <p class="text-gray-600 leading-relaxed text-xs sm:text-sm">
                            NLP Institute Indonesia (under PT. Inspirasi Cipta Indonesia) is a premier training and
                            consulting firm established on October 30, 2007. <br><br>

                            Founded by Irene Corry, the first and only authorized NLP Master Trainer in Indonesia
                            affiliated with Robert Dilts and Judith DeLozier, we specialize in high-quality programs for
                            Management, HRD, and International Certification. <br><br>

                            We provide tailored Training, Coaching, and Assessment for corporate, government, and
                            personal needs, dedicated to unlocking human potential through the advanced technology of
                            Neuro-Linguistic Programming. <br><br>
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="bg-themes-whiteblue py-12">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Badge -->
            <div class="flex justify-center mb-3 sm:mb-6">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium">
                    <i class="fa-solid fa-star"></i> Transformational Programs
                </span>
            </div>

            <!-- Heading -->
            <div class="mb-6 sm:mb-12">
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Programs Designed for <br> <span class="text-themes-gold">Every Journey</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Comprehensive NLP-based programs tailored to meet the unique needs
                    of children, teenagers, parents, and young adults preparing for their future.
                </p>
            </div>

            <!-- Cards -->
            <div class="grid gap-3 sm:gap-8 grid-cols-2 lg:grid-cols-3">
                <!-- CARD 1 -->
                <div
                    class="bg-white rounded-3xl shadow-sm hover:shadow-lg hover:-translate-y-1 transform transition duration-300 overflow-hidden flex flex-col group">
                    <a href="{{ url('/program-teens') }}">
                        <!-- Image -->
                        <div class="h-30 sm:h-56 overflow-hidden">
                            <img src="{{ asset('images/user/home-page/pic0006.jpg') }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <!-- Content -->
                        <div class="p-3 sm:p-8 flex flex-col grow max-sm:h-80">
                            <div
                                class="p-3 inline-flex self-start items-center justify-center rounded-xl bg-[linear-gradient(135deg,#ce9e3a,#faf5e3)] my-2 sm:my-3">
                                <i class="fa-solid fa-star text-sm sm:text-base text-themes-brown"></i>
                            </div>
                            <h3 class="text-base sm:text-2xl max-sm:leading-tight font-semibold my-1 sm:my-3">
                                Kids and Teens Program
                            </h3>
                            <p class="text-gray-600 text-xs md:text-base sm:leading-relaxed grow max-sm:mt-2">
                                Build confidence, emotional intelligence, and resilience in young minds
                                through fun, engaging NLP techniques.
                            </p>
                            <div class="mt-6 border-t pt-6">
                                <div
                                    class="group inline-block w-full text-center bg-[linear-gradient(135deg,#ce9e3a,#d2c3a2)] text-white sm:px-0 py-3 rounded-full font-medium transition duration-300 text-xs sm:text-base">
                                    Explore Programs <i
                                        class="fa-solid fa-arrow-right text-sm sm:text-base group-hover:translate-x-2 transition transform duration-300"></i>
                                </div>
                            </div>

                        </div>
                    </a>
                </div>

                <!-- CARD 2 -->
                <div
                    class="bg-white rounded-3xl shadow-sm hover:shadow-lg hover:-translate-y-1 transform transition duration-300 overflow-hidden flex flex-col group">
                    <a href="{{ url('/program-parents') }}">
                        <div class="h-30 sm:h-56 overflow-hidden">
                            <img src="{{ asset('images/user/home-page/pic008.png') }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>

                        <div class="p-3 sm:p-8 flex flex-col grow max-sm:h-80">

                            <div
                                class="p-3 inline-flex self-start items-center justify-center rounded-xl bg-[linear-gradient(135deg,#ce9e3a,#faf5e3)] my-2 sm:my-3">
                                <i class="fa-solid fa-users text-sm sm:text-base text-themes-brown"></i>
                            </div>

                            <h3 class="text-base sm:text-2xl max-sm:leading-tight font-semibold my-1 sm:my-3">
                                Parents Program
                            </h3>

                            <p class="text-gray-600 text-xs md:text-base sm:leading-relaxed grow max-sm:mt-2">
                                Transform your parenting approach with NLP tools to create deeper
                                connections and nurture your child’s potential.
                            </p>

                            <div class="mt-6 border-t pt-6 ">
                                <div
                                    class="group inline-block w-full text-center bg-[linear-gradient(135deg,#ce9e3a,#d2c3a2)] text-white sm:px-0 py-3 rounded-full font-medium transition duration-300 text-xs sm:text-base">
                                    Explore Programs <i
                                        class="fa-solid fa-arrow-right group-hover:translate-x-2 transition transform duration-300"></i>
                                </div>
                            </div>

                        </div>
                    </a>
                </div>

                <!-- CARD 3 -->
                <div
                    class="bg-white rounded-3xl shadow-sm hover:shadow-lg hover:-translate-y-1 transform transition duration-300 overflow-hidden flex flex-col group col-span-2 lg:col-span-1">
                    <a href="{{ url('/program-lectures') }}">
                        <div class="h-30 sm:h-56 overflow-hidden">
                            <img src="{{ asset('images/user/home-page/pic007.png') }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>

                        <div class="p-3 sm:p-8 flex flex-col grow">

                            <div
                                class="p-3 inline-flex self-start items-center justify-center rounded-xl bg-[linear-gradient(135deg,#ce9e3a,#faf5e3)] my-2 sm:my-3">
                                <i class="fa-solid fa-graduation-cap text-themes-brown"></i>
                            </div>

                            <h3 class="text-base sm:text-2xl max-sm:leading-tight font-semibold my-1 sm:my-3">
                                Lecturer's Program
                            </h3>

                            <p class="text-gray-600 text-xs md:text-base sm:leading-relaxed grow max-sm:mt-2">
                                Prepare for university success with advanced NLP strategies for
                                leadership, presentation skills, and career planning.
                            </p>

                            <div class="mt-6 border-t pt-6 ">
                                <div
                                    class="group inline-block w-full text-center bg-[linear-gradient(135deg,#ce9e3a,#d2c3a2)] text-white sm:px-0 py-3 rounded-full font-medium transition duration-300 text-xs sm:text-base">
                                    Explore Programs <i
                                        class="fa-solid fa-arrow-right group-hover:translate-x-2 transition transform duration-300"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonian Section -->
    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Badge -->
            <div class="flex justify-center">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-6">
                    <i class="fa-solid fa-heart"></i> About their Comments
                </span>
            </div>

            <!-- Heading -->
            <div class="mb-6 sm:mb-12">
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Proven Results. <span class="text-themes-gold">Real Stories.</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Our clients’ success speaks for itself. Explore how we turn challenges
                    into measurable growth and lasting impact.
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 sm:gap-6 mb-12">

                <!-- Card 1 -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-2xl   p-3 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-transform flex flex-col justify-between">
                    <div>
                        <div class="text-amber-500 mb-3">★★★★★</div>
                        <p class="text-gray-700 text-xs sm:text-sm mb-6">
                            “Camp nya seru, materinya sangat bermanfaat dan cara mengajarnya
                            seru dan berguna bagi kehidupanku.”
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="py-2 px-1 bg-black rounded-full flex justify-center items-center "><i
                                class="fa-solid fa-user text-themes-gold text-lg sm:text-2xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm">Natan</p>
                            <p class="text-xs text-gray-500">Global Prestasi School</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-2xl p-3 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-transform flex flex-col justify-between">
                    <div>
                        <div class="text-amber-500 mb-3">★★★★★</div>
                        <p class="text-gray-700 text-xs sm:text-sm mb-6">
                            “Training ini sangat membantu saya dalam kehidupan kedepannya dan
                            materi yang diberikan dapat di implementasikan dalam sekolah dan kehidupan ku.”
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-1 py-2 bg-black rounded-full flex justify-center items-center"><i
                                class="fa-solid fa-user text-themes-gold text-lg sm:text-2xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm">Vincent Cohen</p>
                            <p class="text-xs text-gray-500">Jhon’s Paul School</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-2xl p-3 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-transform flex flex-col justify-between">
                    <div>
                        <div class="text-amber-500 mb-3">★★★★★</div>
                        <p class="text-gray-700 text-xs sm:text-sm mb-6">
                            “Camp ini sangat bermanfaat bagi saya dan membantu saya
                            mengarahkan untuk mencapai goal dan masa depan.”
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-1 py-2 bg-black rounded-full flex justify-center items-center"><i
                                class="fa-solid fa-user text-themes-gold text-lg sm:text-2xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm">Ivana</p>
                            <p class="text-xs text-gray-500">SMA Santa Ursula</p>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-2xl p-3 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-transform flex flex-col justify-between">
                    <div>
                        <div class="text-amber-500 mb-3">★★★★★</div>
                        <p class="text-gray-700 text-xs sm:text-sm mb-6">
                            “Camp ini sangat bermanfaat bagi saya, saya akan mengajak teman-teman
                            untuk mengikuti camp ini. Banyak hal baru yang saya dapat dalam camp ini.”
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-1 py-2 bg-black rounded-full flex justify-center items-center"><i
                                class="fa-solid fa-user text-themes-gold text-lg sm:text-2xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm">Angel</p>
                            <p class="text-xs text-gray-500">SMP Waringin Bandung</p>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-2xl p-3 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-transform flex flex-col justify-between max-sm:hidden">
                    <div>
                        <div class="text-amber-500 mb-3">★★★★★</div>
                        <p class="text-gray-700 text-xs sm:text-sm mb-6">
                            “Saya sangat puas dalam mengikuti Training Genius Teens ini.
                            Saya banyak belajar hal baru yang tidak di ajarkan di sekolah.”
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-1 py-2 bg-black rounded-full flex justify-center items-center"><i
                                class="fa-solid fa-user text-themes-gold text-lg sm:text-2xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm">Priscilla</p>
                            <p class="text-xs text-gray-500">SMA Santa Ursula</p>
                        </div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 rounded-2xl p-3 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-transform flex flex-col justify-between max-sm:hidden">
                    <div>
                        <div class="text-amber-500 mb-3">★★★★★</div>
                        <p class="text-gray-700 text-xs sm:text-sm mb-6">
                            “Saya puas banget bisa ikut camp ini, saya bisa ketemu banyak orang baru,
                            saya bisa lebih percaya diri.”
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-1 py-2 bg-black rounded-full flex justify-center items-center"><i
                                class="fa-solid fa-user text-themes-gold text-lg sm:text-2xl"></i></div>
                        <div>
                            <p class="font-semibold text-sm">Tari</p>
                            <p class="text-xs text-gray-500">SMA Santa Ursula POS</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Video Section -->
            <div class="bg-gray-200 rounded-3xl flex flex-col lg:flex-row gap-8 items-center mb-6 sm:mb-12">

                <!-- Image -->
                <a href="" class="relative w-full lg:w-1/2 overflow-hidden rounded-3xl group">
                    <img src="{{ asset('images/user/home-page/pic009.png') }}"
                        class=" w-full object-cover scale-105 brightness-50" alt="Video Testimonial">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div
                            class="w-16 h-16 bg-black bg-opacity-70 rounded-full flex items-center justify-center text-white group-hover:-translate-y-1 transition-transform">
                            <i class="fa-solid fa-play group-hover:text-2xl"></i>
                        </div>
                    </div>
                </a>

                <!-- Content -->
                <div class="px-5 lg:w-1/2 me-10">
                    <span
                        class="inline-block text-themes-brown bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-xs px-4 py-2 rounded-full mb-3">
                        <i class="fa-solid fa-video"></i> Testimonial Video
                    </span>
                    <h3 class="text-xl md:text-3xl font-bold mb-3">
                        What they say about The Invisible Support
                    </h3>
                    <p class="text-gray-600 text-xs sm:text-sm mb-6">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                        eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="bg-themes-whiteblue py-12">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Badge -->
            <div class="flex justify-center">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium mb-3 sm:mb-6">
                    <i class="fa-solid fa-microphone"></i> Blog & Events
                </span>
            </div>

            <!-- Heading -->
            <div class="mb-6 sm:mb-12">
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Latest Updates &
                    <span class="text-themes-gold">Upcoming Events</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Follow our journey through key updates, achievements, and events
                    that shape our progress and future direction.
                </p>
            </div>

            <!-- Cards Grid -->
            <div
                class="grid grid-cols-2 sm:grid-cols-2 gap-2 lg:gap-8 mb-6 sm:mb-12 max-sm:[&>*:nth-last-child(1):nth-child(odd)]:col-span-2">

                <!-- Card -->
                <a href="https://daerah.sindonews.com/read/1686375/6/program-ramadan-nlp-institute-indonesia-dapat-sambutan-positif-pimpinan-lpka-1773338590"
                    class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="relative overflow-hidden rounded-2xl mb-2 sm:mb-3">
                            <img src="https://pict.sindonews.net/webp/732/pena/news/2026/03/13/6/1686375/program-ramadan-nlp-institute-indonesia-dapat-sambutan-positif-pimpinan-lpka-wyp.webp"
                                class="w-full h-30 lg:h-56 object-cover group-hover:scale-105 transition duration-500"
                                alt="Blog Image">

                            <!-- Arrow Button -->
                            <div class="absolute top-3 right-3">
                                <div
                                    class="py-2 px-1.5 bg-black text-white rounded-full flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <i
                                        class="fa-solid fa-arrow-right -rotate-45 inline-block text-xs sm:text-sm group-hover:text-base transition-transform"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm sm:text-lg mb-0 sm:mb-1">Program Ramadan NLP Institute
                                Indonesia</h3>
                            <p class="text-xs sm:text-base text-gray-600">
                                Kegiatan berbagi dan buka puasa bersama yang digelar NLP Institute Indonesia bagi anak
                                binaan di Lembaga Pembinaan Khusus Anak (LPKA) Kelas I Tangerang mendapat sambutan positif
                                dari jajaran pimpinan LPKA...
                            </p>
                        </div>
                    </div>

                    <div>
                        <hr class="my-4">
                        <p class="text-xs sm:text-sm text-black font-semibold">13 Maret</p>
                    </div>
                </a>
                <a href="https://jakarta.suaramerdeka.com/nasional/13416859063/momen-ramadan-nlp-institute-indonesia-beri-motivasi-anak-binaan-lpka-cintai-diri-sendiri-dan-rancang-masa-depan"
                    class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="relative overflow-hidden rounded-2xl mb-2 sm:mb-3">
                            <img src="https://static.promediateknologi.id/crop/0x0:0x0/750x0/webp/photo/p1/134/2026/03/13/c651f554-b57c-4c5d-9508-f95357ad61ad-2847726463.jpeg"
                                class="w-full h-30 lg:h-56 object-cover group-hover:scale-105 transition duration-500"
                                alt="Blog Image">

                            <!-- Arrow Button -->
                            <div class="absolute top-3 right-3">
                                <div
                                    class="py-2 px-1.5 bg-black text-white rounded-full flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <i
                                        class="fa-solid fa-arrow-right -rotate-45 inline-block text-xs sm:text-sm group-hover:text-base transition-transform"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm sm:text-lg mb-0 sm:mb-1">NLP Institute Indonesia menggelar
                                program Ramadan</h3>
                            <p class="text-xs sm:text-base text-gray-600">
                                Turut hadir pada acara ini, yaitu Komisaris NLP Institute Indonesia Hendra Kusuma beserta
                                tim...
                            </p>
                        </div>
                    </div>

                    <div>
                        <hr class="my-4">
                        <p class="text-xs sm:text-sm text-black font-semibold">20 June 2026</p>
                    </div>
                </a>

            </div>

            <!-- CTA -->
            <div class="text-center">
                <h4 class="text-lg sm:text-2xl font-bold mb-1 sm:mb-3">
                    Want to See Other News & Events?
                </h4>
                <p class="text-gray-600 text-xs md:text-sm mb-4 sm:mb-6 max-w-lg mx-auto">
                    Explore what’s happening right now. From company news to special events,
                    see how we’re making an impact every day.
                </p>
                <a href="{{ url('/blog') }}"
                    class="bg-themes-gold hover:bg-themes-darkbrown text-white px-6 py-3 rounded-full text-xs sm:text-sm font-medium transition group">
                    See Other News & Event <i
                        class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform "></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Badge -->
            <div class="flex justify-center">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-full text-xs sm:text-sm font-medium mb-6">
                    <i class="fa-solid fa-heart"></i> Get In Touch
                </span>
            </div>

            <!-- Heading -->
            <div class="mb-6 sm:mb-12">
                <h2
                    class="max-w-4xl text-center mx-auto text-xl md:text-3xl lg:text-4xl font-bold leading-tight mb-3 sm:mb-6">
                    Let's Start Your <span class="text-themes-gold">Transformation Journey</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Have questions or ready to begin? We're here to help you take the first
                    step towards a more empowered, emotionally intelligent future.
                </p>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- LEFT COLUMN -->
                <div class="lg:col-span-2 space-y-4 sm:space-y-8">

                    <!-- Contact Form -->
                    <div class="bg-white rounded-3xl p-4 sm:p-10 shadow-sm border">
                        <h3 class="text-base sm:text-xl font-semibold mb-8">Send us a Message</h3>

                        <form class="space-y-6">

                            <!-- Row 1 -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium mb-2">Full Name *</label>
                                    <input type="text" placeholder="Your name"
                                        class="w-full bg-gray-100 rounded-full px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-themes-darkbrown">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium mb-2">Email Address *</label>
                                    <input type="email" placeholder="you@example.com"
                                        class="w-full bg-gray-100 rounded-full px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-themes-darkbrown">
                                </div>
                            </div>

                            <!-- Row 2 -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium mb-2">Phone Number *</label>
                                    <input type="text" placeholder="+1 000-0000"
                                        class="w-full bg-gray-100 rounded-full px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-themes-darkbrown">
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium mb-2">Program You Interested in
                                        *</label>
                                    <select
                                        class="w-full bg-gray-100 rounded-full px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-themes-darkbrown">
                                        <option>Selected Program</option>
                                        <option>Leadership Camp</option>
                                        <option>Emotional Intelligence Training</option>
                                        <option>Teen Development Program</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Message -->
                            <div>
                                <label class="block text-xs sm:text-sm font-medium mb-2">Your Message *</label>
                                <textarea rows="4" placeholder="Tell us about your goals and what you're looking for..."
                                    class="w-full bg-gray-100 rounded-2xl px-5 py-4 text-sm focus:outline-none focus:ring-2 focus:ring-themes-darkbrown"></textarea>
                            </div>

                            <!-- Button -->
                            <button type="submit"
                                class="w-full md:w-auto bg-themes-gold hover:bg-themes-darkbrown text-white px-8 py-3 rounded-full text-xs sm:text-sm font-medium transition group">
                                Send Message <span
                                    class="group-hover:translate-x-1 inline-block transition-transform">➤</span>
                            </button>

                        </form>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-3xl p-4 sm:p-8 shadow-sm border">
                        <h3 class="text-sm sm:text-lg font-semibold mb-6">Follow Our Journey</h3>

                        <div class="flex flex-wrap gap-4">
                            <a href="#"
                                class="px-1.5 py-2 flex items-center justify-center rounded-full sm:rounded-2xl bg-linear-to-r from-pink-500 to-purple-500 text-white text-xl sm:text-3xl hover:brightness-75"><i
                                    class="fa-brands fa-instagram"></i></a>
                            <a href="#"
                                class="px-1.5 py-2 flex items-center justify-center rounded-full sm:rounded-2xl bg-blue-600 text-white text-xl sm:text-3xl hover:brightness-75"><i
                                    class="fa-brands fa-facebook"></i></a>
                            <a href="#"
                                class="px-1.5 py-2 flex items-center justify-center rounded-full sm:rounded-2xl bg-red-600 text-white text-xl sm:text-3xl hover:brightness-75"><i
                                    class="fa-brands fa-youtube"></i></a>
                            <a href="#"
                                class="px-1.5 py-2 flex items-center justify-center rounded-full sm:rounded-2xl bg-sky-500 text-white text-xl sm:text-3xl hover:brightness-75"><i
                                    class="fa-brands fa-twitter"></i></a>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN -->
                <div class="space-y-4 sm:space-y-8">

                    <!-- WhatsApp Card -->
                    <div class="rounded-3xl p-4 sm:p-8 text-white bg-linear-to-br from-green-400 to-emerald-700">
                        <div class="text-3xl sm:text-4xl mb-4"><i class="fa-solid fa-comment"></i></div>
                        <h3 class="text-base sm:text-xl font-semibold mb-3">Prefer WhatsApp?</h3>
                        <p class="text-xs sm:text-sm text-white/90 mb-6">
                            Chat with us directly for quick answers and instant support.
                        </p>
                        <a href="#"
                            class="inline-block w-full py-3 bg-white text-green-700 rounded-full text-xs sm:text-sm text-center font-medium hover:bg-gray-100 transition">
                            Open WhatsApp Chat
                        </a>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-white rounded-3xl p-4 sm:p-8 shadow-sm border">
                        <h3 class="text-sm sm:text-lg font-semibold mb-6">Contact information</h3>

                        <div class="space-y-5 text-sm text-gray-700">

                            <div>
                                <p class="max-sm:text-xs font-medium mb-1">✉️ Email</p>
                                <a href="mailto:ani.nlpinstituteindonesia@gmail.com"
                                    class="text-themes-gold underline max-sm:text-xs">
                                    ani.nlpinstituteindonesia@gmail.com
                                </a>
                            </div>

                            <div>
                                <p class="max-sm:text-xs font-medium mb-1">📍 Location</p>
                                <a href="https://maps.app.goo.gl/vTqLiLBmWiZByBdg7"
                                    class="text-themes-gold underline max-sm:text-xs">
                                    Jl. Angkasa Kav B6, Kec. Kemayoran,<br>
                                    Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10610
                                </a>
                            </div>

                            <div>
                                <p class="max-sm:text-xs font-medium mb-1">📞 Phone</p>
                                <a href="tel:+6287777111697" class="text-themes-gold underline max-sm:text-xs">
                                    +62 877-7711-1697
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

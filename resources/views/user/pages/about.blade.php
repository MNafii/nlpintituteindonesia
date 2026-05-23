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
                    <i class="fa-solid fa-info"></i> Information About NLP Institute Indonesia
                </span>
            </div>
            <!-- Heading -->
            <div>
                <h2 class="max-w-4xl text-center mx-auto text-4xl sm:text-5xl font-bold leading-tight mb-3 sm:mb-6">
                    About <span class="text-themes-gold">us</span>
                </h2>
                <p class="text-center max-w-xl mx-auto text-gray-600 text-xs sm:text-base">
                    Structured growth journeys designed for children, teenagers, and parents.
                    Build emotional intelligence, unlock potential, and create lasting
                    transformation through evidence-based NLP coaching.
                </p>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="bg-linear-to-b from-themes-whiteblue to-white py-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-center">
                <img src="{{ asset('images/user/about-page/pic001.jpg') }}"
                    class="rounded-xl object-cover w-full h-32 md:h-40 hover:-translate-y-1 hover:shadow-2xl transition-transform">
                <img src="{{ asset('images/user/about-page/pic002.jpg') }}"
                    class="rounded-xl object-cover w-full h-32 md:h-52 hover:-translate-y-1 hover:shadow-2xl transition-transform">
                <img src="{{ asset('images/user/about-page/pic003.jpg') }}"
                    class="rounded-xl object-cover w-full h-32 md:h-40 hover:-translate-y-1 hover:shadow-2xl transition-transform">
                <img src="{{ asset('images/user/about-page/pic004.jpg') }}"
                    class="rounded-xl object-cover w-full h-32 md:h-52 hover:-translate-y-1 hover:shadow-2xl transition-transform">
            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section class="max-w-7xl mx-auto px-6 py-12 bg-white">
        <!-- Title -->
        <h2 class="text-2xl md:text-4xl font-bold mb-3 sm:mb-6 sm:max-w-xl">
            What is <span class="text-themes-gold">NLP Institute Indonesia?</span> & What’s its focus on?
        </h2>

        <!-- Main Grid -->
        <div class="grid md:grid-cols-[2fr_1fr] gap-6 items-start">
            <!-- LEFT COLUMN -->
            <div class="space-y-6">
                <!-- NLP Explanation -->
                <article
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-4 sm:p-6 rounded-3xl hover:-translate-y-1 hover:shadow-xl transition-transform">
                    <div class="pb-6">
                        <h1 class="text-lg sm:text-xl mb-1 sm:mb-3 font-bold text-themes-brown">What Is NLP Institute
                            Indonesia?</h1>
                        <p class="text-gray-700 text-xs sm:text-sm leading-relaxed">
                            <strong>NLP (Neuro-Linguistic Programming)</strong> is a cutting-edge thinking technology
                            that serves as the
                            heart of communication and transformation across all aspects of human life, from business
                            and leadership to health.
                        </p>
                        <p class="text-gray-700 text-xs sm:text-sm leading-relaxed mt-3">
                            Through 'field-based' techniques and a whole-system perspective (fourth position), this
                            Third Generation <strong>NLP focuses on higher levels</strong> of learning including
                            identity, vision, and
                            mission to drive profound change for individuals, teams, and organizational culture as a
                            whole.
                        </p>
                        <p class="text-gray-700 text-xs sm:text-sm leading-relaxed mt-3">
                            As a global innovation that has empowered millions, we introduce <strong>NLP Next
                                Generation</strong>, moving
                            beyond conventional techniques toward a systemic and generative approach.
                        </p>
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl mb-1 sm:mb-3 font-bold text-themes-brown">What's NLP Institute
                            Indonesia
                            Focus
                            on?</h1>
                        <p class="text-gray-700 text-xs sm:text-sm leading-relaxed">
                            After 17 years raising a Champion, we’ve experienced that Individual who has a Strong
                            Foundation for Success while we <strong>Unlock Their Potential at a Young Age.</strong>
                        </p>
                    </div>
                </article>

                <!-- Image -->
                <figure class="hover:-translate-y-1 hover:shadow-xl transition-transform overflow-hidden rounded-2xl">
                    <img src="{{ asset('images/user/about-page/pic0001.svg') }}"
                        class=" object-cover w-full h-55 lg:h-80 scale-105">
                </figure>
            </div>

            <!-- RIGHT COLUMN -->
            <div>
                <!-- Mission -->
                <div
                    class="bg-[linear-gradient(135deg,rgba(212,180,114,0.5),rgba(250,245,227,0.5))] border-2 border-themes-gold/50 p-4 sm:p-6 rounded-3xl flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition-transform mb-3">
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
                <div class="grid max-sm:grid-cols-2 gap-3">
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
        </div>
    </section>

    <!-- Managing Partner Section -->
    <section class="bg-themes-whiteblue py-12">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Title -->
            <header class="flex justify-center mb-3 sm:mb-6">
                <span
                    class="inline-block bg-[radial-gradient(circle_at_50%_50%,#faf5e3_0%,#d4b472_100%)] text-themes-brown px-4 py-2 rounded-xl text-sm font-medium text-center">
                    <span class="font-bold max-sm:text-xs">Managing Partner <br></span> Of NLP INSTITUTE INDONESIA
                </span>
            </header>

            {{-- Figure --}}
            <div class="grid md:grid-cols-[1fr_2fr] gap-3 sm:gap-10 items-start mb-6">
                <!-- Photo -->
                <figure class="mx-auto md:mx-0">
                    <img src="{{ asset('images/user/about-page/pic005.svg') }}" class="object-cover w-64 md:w-80">
                </figure>

                <!-- Profile -->
                <article>
                    <div>
                        <h1 class="text-lg sm:text-3xl font-bold">
                            Coach Ani Kusumadewi SE. MM.
                        </h1>
                        <p class="max-sm:text-xs text-gray-600 mb-1 sm:mb-3">
                            Managing Partner
                        </p>
                        <p class="text-sm sm:text-lg text-gray-500 mb-1">
                            CEC, CIC, CP.NLP, CSFM, CP.LABPROFILE
                        </p>
                    </div>

                    <ul class="space-y-2 text-md">
                        <li class="flex items-center">
                            <i class="fa-solid fa-medal text-themes-gold pe-5"></i>
                            <p class="text-xs sm:text-base leading-relaxed uppercase max-w-xl">INTERNATIONAL CERTIFIED
                                EXECUTIVE COACH -
                                INTERNATiONAL COACHING COMMUNITY -
                                LAMBENT
                                UK.</p>

                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-medal text-themes-gold pe-5"></i>
                            <p class="text-xs sm:text-base leading-relaxed uppercase max-w-xl">INTERNATIONAL certified coach
                                -
                                international coaching commuNity -
                                LAMBENT UK.</p>

                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-medal text-themes-gold pe-5"></i>
                            <p class="text-xs sm:text-base leading-relaxed uppercase max-w-xl">PRACTITIONER NEURO-LINGUISTIC
                                PROGRAMMING - NLP UNIVERSITY - SANTA
                                CRUZ, CALIFORNIA.</p>

                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-medal text-themes-gold pe-5"></i>
                            <p class="text-xs sm:text-base leading-relaxed uppercase max-w-xl">SUCCESS FACTOR MODELING NEXT
                                GENERATION ENTREPRENEUR - DILTS STRATEGY
                                GROUP PARtNERSHIP WITH NLP INSTITUTE OF INDONESIA.</p>

                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-medal text-themes-gold pe-5"></i>
                            <p class="text-xs sm:text-base leading-relaxed uppercase max-w-xl">LAB PROFILE PRACTITIONER -
                                success
                                strategies de reussite - CANada.
                            </p>

                        </li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-medal text-themes-gold pe-5"></i>
                            <p class="text-xs sm:text-base leading-relaxed uppercase max-w-xl">CERTIFIED PUBLIC SPEAKER
                                (CPS) FROM
                                INDONESIAN PROFESSIONAL SPEAKERS
                                ASSOCIATION.</p>

                        </li>
                    </ul>

                </article>
            </div>

            <!-- About -->
            <div>
                <header class="mb-3 sm:mb-6">
                    <h2 class="text-xl md:text-2xl font-bold">
                        About | Ani Kusumadewi
                    </h2>
                    <p class="text-sm md:text-base text-themes-darkbrown">
                        Partner to manage a complete business transformation
                    </p>
                </header>

                <article class="space-y-6 ps-6 pe-3">
                    <ol class="relative border-s-2 border-themes-gold">
                        <li class="mb-10 ms-6">
                            <span
                                class="absolute flex items-center justify-center w-8 h-8 rounded-full -inset-s-5 ring-4 ring-themes-gold bg-themes-gold">
                                <i class="fa-solid fa-hand text-white"></i>
                            </span>
                            <h3 class="flex items-center mb-1 sm:text-lg font-semibold text-black">Diverse Background</h3>
                            <p class="mb-4 text-xs sm:text-base font-normal text-gray-700 lg:max-w-276">Ani’s
                                prestigious
                                background encompasses <span class="font-semibold">entrepreneurship, professional
                                    expertise,
                                    academia,</span> and <span class="font-semibold">politics.</span>
                                This diverse experience provides her with unique insights into adaptability, resilience,
                                wisdom, and knowledge. Her various roles have given her a deep understanding of the
                                challenges, multicultural differences and dynamics phases within specific professions
                                and
                                industries.
                            </p>
                        </li>
                        <li class="mb-10 ms-6">
                            <span
                                class="absolute flex items-center justify-center w-8 h-8 rounded-full -inset-s-5 ring-4 ring-themes-gold bg-themes-gold">
                                <i class="fa-solid fa-medal text-white"></i>
                            </span>
                            <h3 class="flex items-center mb-1 sm:text-lg font-semibold text-black">Proven Expertise</h3>
                            <p class="mb-4 text-xs sm:text-base font-normal text-gray-700 lg:max-w-160">Ani had
                                developed a <span class="font-semibold">“can-do”</span> attitude with innovative
                                methods to
                                break down
                                long-term goals into manageable steps.
                            </p>
                        </li>
                        <li class="ms-6">
                            <span
                                class="absolute flex items-center justify-center w-8 h-8 rounded-full -inset-s-5 ring-4 ring-themes-gold bg-themes-gold">
                                <i class="fa-solid fa-fire-flame-curved text-white"></i>
                            </span>
                            <h3 class="flex items-center mb-1 sm:text-lg font-semibold text-black">Passion for Transition
                            </h3>
                            <p class="text-xs sm:text-base font-normal text-gray-700 lg:max-w-160">
                                Ani has consistently achieved her objectives across various fields, demonstrating a
                                remarkable ability to adapt and excel in diverse environments.
                            </p>
                        </li>
                    </ol>
                </article>
            </div>
        </div>
    </section>

    <!-- Founder Section -->
    <section class="bg-themes-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Title -->
            <header class="flex justify-center mb-3 sm:mb-6">
                <span
                    class="text-white inline-block bg-gray-700 px-4 py-2 rounded-xl text-sm font-normal text-center">
                    <span class="font-bold max-sm:text-xs">Founder Of <br></span> NLP INSTITUTE INDONESIA
                </span>
            </header>

            {{-- Figure --}}
            <div class="grid md:grid-cols-3 gap-10 items-center">

                <!-- Text -->
                <article class="md:col-span-2 order-2 md:order-1">
                    <p class="text-gray-700 sm:text-xl leading-tight mb-4">
                        The Late Coach <strong>Irene Corry</strong> <br>
                        <span class="text-2xl sm:text-3xl font-bold">
                            Founder
                        </span>
                    </p>
                    <p class="text-gray-700 text-xs sm:text-base leading-relaxed mb-3">
                        NLP Master Trainer and Coach, the first person from Indonesia to be certified NLP Master Trainer
                        from Robert Dilts and Judith DeLozier, NLP University - Santa Cruz USA and also the only one
                        from Indonesia affiliated with Robert Dilts and Judith DeLozier since 2010 as a certified NLP
                        training service provider from the USA.
                    </p>
                    <p class="text-gray-700 text-xs sm:text-base leading-relaxed mb-3">
                        She had established a variety of programs in Management, Human Resource Development, Training,
                        Coaching and Assessment with an experienced Master Trainer and also a high quality Practitioner
                        in the field. To create a better life by transforming people through training and coaching.
                    </p>
                    <p class="text-xs sm:text-base text-gray-500 md:mb-6">
                        06 June 1967 ~ 09 February 2022 <i class="fa-solid fa-cross"></i>
                    </p>
                </article>

                <!-- Founder Photo -->
                <figure class="mx-auto md:mx-0 md:col-span-1 order-1 md:order-2">
                    <img src="{{ asset('images/user/about-page/pic006.svg') }}" class="object-cover w-64 md:w-auto">
                </figure>
            </div>

            <!-- Gallery -->
            <div class="grid grid-cols-6 gap-2 mt-5 md:mt-0">

                <!-- BIG IMAGE -->
                <div class="col-span-6 md:col-span-3 overflow-hidden hover:shadow-xl">
                    <img src="{{ asset('images/user/about-page/0001.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <!-- SMALL IMAGE -->
                <div class="col-span-3 md:col-span-1 overflow-hidden hover:shadow-xl">
                    <img src="{{ asset('images/user/about-page/0002.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <div class="col-span-3 md:col-span-2 overflow-hidden hover:shadow-xl">
                    <img src="{{ asset('images/user/about-page/0003.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <!-- SECOND ROW -->
                <div class="col-span-3 md:col-span-2 overflow-hidden hover:shadow-xl">
                    <img src="{{ asset('images/user/about-page/0004.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <div class="col-span-3 md:col-span-2 overflow-hidden hover:shadow-xl">
                    <img src="{{ asset('images/user/about-page/0011.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <div class="col-span-6 md:col-span-2 overflow-hidden hover:shadow-xl max-sm:hidden">
                    <img src="{{ asset('images/user/about-page/0010.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <!-- THIRD ROW -->
                <div class="col-span-3 md:col-span-2 overflow-hidden hover:shadow-xl max-sm:hidden">
                    <img src="{{ asset('images/user/about-page/0007.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <div class="col-span-3 md:col-span-2 overflow-hidden hover:shadow-xl max-sm:hidden">
                    <img src="{{ asset('images/user/about-page/0008.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

                <div class="col-span-6 md:col-span-2 overflow-hidden hover:shadow-xl max-sm:hidden">
                    <img src="{{ asset('images/user/about-page/0009.png') }}"
                        class="w-full h-full object-cover  hover:-translate-y-1 transition-transform">
                </div>

            </div>

        </div>

    </section>
@endsection

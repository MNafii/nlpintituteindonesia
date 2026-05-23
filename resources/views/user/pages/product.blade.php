@extends('user.layouts.app')

@section('title', 'NLP Institute Indonesia - Home')

@section('content')
    {{-- Header --}}
    <header class="bg-themes-whiteblue py-32 sm:pb-12 pb-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-cover bg-center flex justify-end items-center text-end rounded-xl md:rounded-3xl"
                style="background-image: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.5)), url('{{ asset('images/user/product-page/banner.jpg') }}')">

                <!-- Text -->
                <header class="my-8 sm:py-15 lg:py-20 mx-3 sm:mx-5 lg:mx-10">
                    <h2 class="text-2xl sm:text-5xl font-bold mb-4 text-white">
                        Our <span class="text-themes-gold underline underline-offset-10 decoration-2">Products</span>
                    </h2>

                    <p class="max-w-62.5 sm:max-w-md leading-tight text-xs md:text-sm lg:text-base text-white">
                        Structured growth journeys designed for children, teenagers, and parents.
                    </p>
                </header>
            </div>
        </div>
    </header>

    {{-- Product Section --}}
    <section class="bg-linear-to-b from-themes-whiteblue to-white pb-16">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <header class="mb-2 sm:mb-5 flex items-center justify-between">
                <h2 class="text-lg sm:text-3xl font-bold">
                    Featured <span class="text-themes-gold">Products</span>
                </h2>

                <span class="w-32 h-1 bg-linear-to-r from-themes-gold to-themes-darkbrown"></span>
            </header>

            <!-- Cards Grid -->
            <div
                class="grid grid-cols-2 md:grid-cols-3 gap-2 lg:gap-8 max-sm:[&>*:nth-last-child(1):nth-child(odd)]:col-span-2">

                <!-- Card -->
                <a href="https://lynk.id/ani_kusuma/g87JWo1" class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm hover:shadow-md transition group">
                    <div class="relative overflow-hidden rounded-2xl">
                        <img src="{{ asset('images/user/product-page/001.jpg') }}"
                            class="w-full h-30 md:h-35 lg:h-56 object-cover group-hover:scale-105 transition duration-500"
                            alt="Blog Image">

                        <!-- Arrow Button -->
                        <div class="absolute top-3 right-3">
                            <div
                                class="sm:py-3 sm:px-2.5 py-2 px-1.5 bg-black text-white rounded-full flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i
                                    class="fa-solid fa-basket-shopping inline-block text-xs sm:text-sm group-hover:text-base transition-transform"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5">
                        <p class="text-xs sm:text-sm text-gray-600">
                            Ebook
                        </p>
                        <h3 class="font-semibold text-sm sm:text-lg mb-2">Heart to Heart</h3>
                        <hr class="my-4">
                        <p class="text-xs sm:text-sm hover:text-blue-900 text-blue-600 font-semibold">View This Product <i
                                class="fa-solid fa-arrow-right -rotate-45"></i></p>
                    </div>
                </a>
                <!-- Card -->
                <a href="https://lynk.id/ani_kusuma/a217gdB" class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm hover:shadow-md transition group">
                    <div class="relative overflow-hidden rounded-2xl">
                        <img src="{{ asset('images/user/product-page/002.jpg') }}"
                            class="w-full h-30 md:h-35 lg:h-56 object-cover group-hover:scale-105 transition duration-500"
                            alt="Blog Image">

                        <!-- Arrow Button -->
                        <div class="absolute top-3 right-3">
                            <div
                                class="sm:py-3 sm:px-2.5 py-2 px-1.5 bg-black text-white rounded-full flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i
                                    class="fa-solid fa-basket-shopping inline-block text-xs sm:text-sm group-hover:text-base transition-transform"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5">
                        <p class="text-xs sm:text-sm text-gray-600">
                            Ebook
                        </p>
                        <h3 class="font-semibold text-sm sm:text-lg mb-2">Goal Setting Journal for Teen's. Becoming The Greatest You</h3>
                        <hr class="my-4">
                        <p class="text-xs sm:text-sm hover:text-blue-900 text-blue-600 font-semibold">View This Product <i
                                class="fa-solid fa-arrow-right -rotate-45"></i></p>
                    </div>
                </a>
                <!-- Card -->
                <a href="https://lynk.id/ani_kusuma/rwj5d8k143p6" class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm hover:shadow-md transition group">
                    <div class="relative overflow-hidden rounded-2xl">
                        <img src="{{ asset('images/user/product-page/003.jpg') }}"
                            class="w-full h-30 md:h-35 lg:h-56 object-cover group-hover:scale-105 transition duration-500"
                            alt="Blog Image">

                        <!-- Arrow Button -->
                        <div class="absolute top-3 right-3">
                            <div
                                class="sm:py-3 sm:px-2.5 py-2 px-1.5 bg-black text-white rounded-full flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i
                                    class="fa-solid fa-basket-shopping inline-block text-xs sm:text-sm group-hover:text-base transition-transform"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5">
                        <p class="text-xs sm:text-sm text-gray-600">
                            Ebook
                        </p>
                        <h3 class="font-semibold text-sm sm:text-lg mb-2">GOLDEN PATH</h3>
                        <hr class="my-4">
                        <p class="text-xs sm:text-sm hover:text-blue-900 text-blue-600 font-semibold">View This Product <i
                                class="fa-solid fa-arrow-right -rotate-45"></i></p>
                    </div>
                </a>

            </div>
        </div>
    </section>
@endsection

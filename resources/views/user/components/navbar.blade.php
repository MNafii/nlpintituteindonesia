{{-- /* --------------------------------- Navbar --------------------------------- */ --}}

<header class="bg-transparent absolute top-0 right-0 w-full flex items-center z-10">
    <div class="w-full max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between relative">
            <a href="{{ url('/') }}" class="py-6 ">
                <img src="{{ asset('images/logo/logo.png') }}" alt="NLP Institute Indonesia" width="200">
            </a>
            <div class="flex items-center">
                <button id="hamburger" type="button" class="block absolute right-4 lg:hidden">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
                <nav id="nav-menu"
                    class="hidden absolute py-5 bg-white shadow-lg rounded-lg w-full right-4 top-full lg:block lg:static lg:bg-transparent lg:shadow-none">
                    <ul class="block lg:flex">

                        <li class="nav-item">
                            <a href="{{ url('/') }}"
                                class="nav-link text-base text-black font-semibold py-2 mx-6 flex hover:text-themes-gold">
                                Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/about') }}"
                                class="nav-link text-base text-black font-semibold py-2 mx-6 flex hover:text-themes-gold">
                                About
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/program') }}"
                                class="nav-link text-base text-black font-semibold py-2 mx-6 flex hover:text-themes-gold">
                                Programs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/product') }}"
                                class="nav-link text-base text-black font-semibold py-2 mx-6 flex hover:text-themes-gold">
                                Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/blog') }}"
                                class="nav-link text-base text-black font-semibold py-2 mx-6 flex hover:text-themes-gold">
                                Blogs
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Contact Button -->
            {{-- <div class="hidden lg:block">
                <a href="{{ url('/contact') }}"
                    class="group flex items-center bg-[linear-gradient(135deg,rgba(212,180,114),rgba(250,245,190))] text-white px-3 py-2 rounded-full overflow-hidden">
                    <i class="fa-solid fa-phone"></i>
                    <span
                        class="ml-0 max-w-0 overflow-hidden group-hover:max-w-25 group-hover:ml-2 transition-all duration-500 whitespace-nowrap">
                        Contact
                    </span>
                </a>
            </div> --}}
        </div>
    </div>
</header>

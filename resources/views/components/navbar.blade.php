<nav
    class="fixed top-0 w-full z-50 transition-all duration-300 bg-brand-dark/20 backdrop-blur-md border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <div class="shrink-0 flex items-center gap-2 cursor-pointer">
                <img class="h-8 w-8" src="../assets/img/logo.png" alt="Provent Mandiri Logo" />
                <span class="font-semibold tracking-wide text-sm md:text-base">Provent Mandiri</span>
            </div>

            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-8 text-sm font-medium">
                    <a href="#" class="hover:text-blue-400 transition">Service</a>
                    <a href="#" class="hover:text-blue-400 transition">Event Calculator</a>
                    <a href="#" class="hover:text-blue-400 transition">Article</a>
                    <a href="#"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full transition flex items-center gap-2">
                        <span>Contact</span>
                    </a>
                </div>
            </div>

            <div class="-mr-2 flex md:hidden">
                <button onclick="toggleMenu()" type="button"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-white/10 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="hidden md:hidden bg-brand-dark border-b border-white/10 absolute w-full" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 text-center">
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium hover:bg-white/10 transition">Service</a>
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium hover:bg-white/10 transition">Event
                Calculator</a>
            <a href="#"
                class="block px-3 py-2 rounded-md text-base font-medium hover:bg-white/10 transition">Article</a>
            <a href="#" class="block px-3 py-2 mt-4 bg-green-600 rounded-full text-white font-bold">Contact Us</a>
        </div>
    </div>
</nav>

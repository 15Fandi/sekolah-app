<nav x-data="{ open: false }"
     class="fixed top-0 left-0 w-full z-50 bg-white/70 backdrop-blur-md border-b border-slate-200 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- LOGO -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">

                     <img src="{{ asset('storage/logo/logo.png') }}"
         class="h-9 w-auto"
         alt="Clinic Logo">

                    <span class="font-bold text-blue-600 text-lg">
                        Bio RX Klinik
                    </span>

                </a>
            </div>

            <!-- NAV LINKS (DESKTOP) -->
            <div class="hidden md:flex space-x-8 items-center text-sm font-medium">

                <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    Home
                </x-nav-link>

                <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                    Tentang Kami
                </x-nav-link>

                <x-nav-link :href="route('services')" :active="request()->routeIs('services')">
                    Layanan
                </x-nav-link>

                <x-nav-link :href="route('doctors')" :active="request()->routeIs('doctors')">
                    Doctors
                </x-nav-link>

                <x-nav-link :href="route('facilities')" :active="request()->routeIs('facilities')">
                    Fasilitas
                </x-nav-link>

                <x-nav-link :href="route('articles')" :active="request()->routeIs('articles')">
                    artikel
                </x-nav-link>


                <x-nav-link :href="route('booking.create')" :active="request()->routeIs('booking')">
                    Booking Online
                </x-nav-link>


                {{-- <x-nav-link :href="route('education')" :active="request()->routeIs('education')">
                    Edukasi
                </x-nav-link> --}}

                <!-- CTA CONTACT -->
                <a href="{{ route('contact') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 transition">
                    Hubungi Kami
                </a>

            </div>

            <!-- AUTH (DESKTOP) -->
            <div class="hidden md:flex items-center space-x-4">

                @auth
                <div class="relative" x-data="{ drop:false }">

                    <button @click="drop = !drop"
                        class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">

                        <span>{{ Auth::user()->name }}</span>
                        <span>▼</span>

                    </button>

                    <div x-show="drop"
                         class="absolute right-0 mt-2 w-48 bg-white border rounded-xl shadow-lg p-2">

                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 hover:bg-gray-100 rounded-lg">
                            Profile
                        </a>

                       <form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit">
        Logout
    </button>
</form>
                    </div>

                </div>
                @endauth

                @guest
                <a href="{{ route('login') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Login
                </a>

                
                @endguest

            </div>

            <!-- MOBILE BUTTON -->
            <button @click="open = !open"
                    class="md:hidden text-2xl text-gray-700">
                ☰
            </button>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open"
         class="md:hidden bg-white border-t px-4 py-4 space-y-3">

        <a href="{{ route('home') }}" class="block">Home</a>
        <a href="{{ route('about') }}" class="block">Tentang Kami</a>
        <a href="{{ route('services') }}" class="block">Layanan</a>
        <a href="{{ route('doctors') }}" class="block">Doctors</a>
        <a href="{{ route('facilities') }}" class="block">Fasilitas</a>
        <a href="{{ route('education') }}" class="block">Edukasi</a>
        <a href="{{ route('contact') }}" class="block text-blue-600 font-bold">Kontak</a>

    </div>

</nav>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bio-RX Klinik</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

@include('layouts.navigation')

<main>
    {{ $slot }}
</main>

{{-- ini baru --}}


@auth
    @if(auth()->user()->role === 'admin')

        <!-- ADMIN MENU -->
        <a href="/admin/dashboard">Admin Dashboard</a>
        <a href="/admin/doctors">Manage Doctors</a>

    @elseif(auth()->user()->role === 'doctor')

        <!-- DOCTOR MENU -->
        <a href="/doctor/dashboard">Doctor Dashboard</a>
        <a href="/doctor/profile">My Profile</a>

    @endif
@endauth

{{-- end --}}
<footer class="relative mt-20">

    <div class="absolute inset-0 bg-gradient-to-r from-blue-700 via-cyan-600 to-blue-500 opacity-90"></div>

    <div class="relative backdrop-blur-xl bg-white/10 text-white">

        <div class="max-w-7xl mx-auto px-6 py-14 grid md:grid-cols-4 gap-10">

            <div>
                <h2 class="text-2xl font-bold">Bio RX Clinic</h2>
                <p class="text-white/80 mt-3 text-sm">
                    Klinik modern dan profesional berbasis teknologi.
                </p>
            </div>

            <div>
                <h3 class="font-semibold mb-4">Menu</h3>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="/" class="hover:text-white">Home</a></li>
                    <li><a href="/about" class="hover:text-white">Tentang Kami</a></li>
                     <li><a href="/services" class="hover:text-white">Layayan</a></li>
                    <li><a href="/facilities" class="hover:text-white">Fasilitas</a></li>
                    <li><a href="/doctors" class="hover:text-white">Dokter</a></li>
                    <li><a href="/articles" class="hover:text-white">Artikel</a></li>
                    <li><a href="/booking" class="hover:text-white">Booking Online</a></li>

                </ul>
            </div>

            <div>
                <h3 class="font-semibold mb-4">Kontak</h3>
                <p> <a href="https://wa.me/628118100126" class="text-white/80 text-sm">📞 +62 811-8100-126</a> </p>
                <p><a href="info@biorx73@gmail.com" class="text-white/80 text-sm mt-2">✉ info@clinic.com</a> </p>
                <p class="text-white/80 text-sm"> Alamat : JL. Harsono RM No.73, RT.08/RW.04, Ragunan,Kec. Pasar Minggu, Jakarta Selatan</p>
            </div>

            <div>
                <h3 class="font-semibold mb-4">Sosial</h3>
                <p class="text-white/80 text-sm"> <a href="/" class="hover:text-white">Instagram</a></p>
                <p class="text-white/80 text-sm"> <a href="/" class="hover:text-white">WhatsApp</a></p>
            </div>

        </div>

        <div class="border-t border-white/20 text-center py-4 text-sm text-white/70">
            © 2026 Clinic Bio Rx App
        </div>

    </div>
</footer>
</body>
</html>
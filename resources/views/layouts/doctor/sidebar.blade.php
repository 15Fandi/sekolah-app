<div class="w-72 bg-slate-900 text-white min-h-screen flex flex-col">

<div class="p-6 border-b border-slate-700">

    <h1 class="text-2xl font-bold">
        🏥 Bio RX Clinic
    </h1>

    <p class="text-slate-400 text-sm mt-1">
        Management System
    </p>

</div>

<nav class="flex-1 p-5 space-y-2">

    @if(auth()->user()->role == 'admin')

        <a href="{{ route('admin.dashboard') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            📊 Dashboard
        </a>

        <a href="{{ route('admin.doctors.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            👨‍⚕️ Dokter
        </a>

        <a href="{{ route('admin.articles.index') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            📰 Artikel
        </a>

        <a href="#"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            📅 Booking
        </a>

        <a href="#"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            🩺 Layanan
        </a>

        <a href="#"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            👥 Pengguna
        </a>

        <a href="#"
           class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            ⚙ Pengaturan
        </a>

    @else

        <a href="{{ route('doctor.dashboard') }}"
       class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
        📊 Dashboard
    </a>

    <a href="{{ route('profile.edit') }}"
       class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
        👤 Profil Saya
    </a>

    <a href="{{ route('doctor.articles.index') }}"
       class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
        📰 Artikel Saya
    </a>

    <a href="{{ route('doctor.schedules.index') }}"
   class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">

    📅 Jadwal Praktik

</a>

    <a href="{{ route('doctor.bookings.index') }}"
       class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
        📋 Booking Saya
    </a>

    @endif

</nav>

<div class="p-5 border-t border-slate-700">

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            class="w-full bg-red-500 hover:bg-red-600 rounded-lg py-3 font-semibold transition">

            Logout

        </button>

    </form>

</div>

</div>

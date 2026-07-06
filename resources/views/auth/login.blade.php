<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bio RX Clinic</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-cyan-50">

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- LEFT SIDE -->
    <div class="lg:w-1/2 relative overflow-hidden hidden lg:flex">

        <img
            src="https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?q=80&w=1800"
            class="absolute inset-0 w-full h-full object-cover"
            alt="Clinic">

        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-blue-700/70 to-cyan-600/70"></div>

        <div class="relative z-10 flex flex-col justify-center px-16 text-white">

            <div data-aos="fade-right">

                <h1 class="text-5xl font-bold leading-tight mb-6">
                    Bio RX Clinic
                </h1>

                <p class="text-xl text-white/90 leading-relaxed">
                    Klinik modern dengan layanan kesehatan profesional,
                    integratif, dan berbasis evidence.
                </p>

                <div class="grid grid-cols-3 gap-6 mt-12">

                    <div>
                        <h3 class="text-4xl font-bold">10+</h3>
                        <p class="text-white/80 mt-1">Dokter Ahli</p>
                    </div>

                    <div>
                        <h3 class="text-4xl font-bold">5000+</h3>
                        <p class="text-white/80 mt-1">Pasien</p>
                    </div>

                    <div>
                        <h3 class="text-4xl font-bold">8</h3>
                        <p class="text-white/80 mt-1">Layanan</p>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-10">

        <div
            data-aos="zoom-in"
            class="w-full max-w-md">

            <!-- Logo -->
            <div class="text-center mb-8">

                <img
                    src="{{ asset('storage/logo/logo.png') }}"
                    class="h-20 mx-auto mb-4"
                    alt="Logo">

                <h2 class="text-3xl font-bold text-slate-800">
                    Selamat Datang
                </h2>

                <p class="text-slate-500 mt-2">
                    Login untuk mengakses dashboard klinik
                </p>

            </div>

            <!-- Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 border border-slate-100">

                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"/>

                    </div>

                    <!-- Password -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Password
                        </label>

                        <div class="relative">

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-4 top-3 text-gray-500">

                                👁

                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"/>

                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between mb-6">

                        <label class="flex items-center">

                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-300 text-blue-600">

                            <span class="ml-2 text-sm text-gray-600">
                                Remember Me
                            </span>

                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm text-blue-600 hover:text-blue-800">

                                Lupa Password?

                            </a>
                        @endif

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-cyan-500 text-white py-3 rounded-xl font-semibold hover:shadow-xl transition duration-300">

                        Login

                    </button>

                </form>

            </div>

            <!-- Back Website -->
            <div class="text-center mt-6">

                <a href="{{ route('home') }}"
                   class="text-slate-500 hover:text-blue-600 text-sm">

                    ← Kembali ke Website

                </a>

            </div>

        </div>

    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');

    password.type =
        password.type === 'password'
            ? 'text'
            : 'password';
}
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>

</body>
</html>
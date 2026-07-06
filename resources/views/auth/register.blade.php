<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bio RX Clinic</title>


@vite(['resources/css/app.css', 'resources/js/app.js'])

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">


</head>

<body class="min-h-screen bg-gradient-to-br from-cyan-50 via-white to-blue-50">

<div class="min-h-screen flex flex-col lg:flex-row">


<!-- LEFT SIDE -->
<div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">

    <img
        src="https://images.unsplash.com/photo-1587351021759-3e566b6af7cc?q=80&w=1800"
        class="absolute inset-0 w-full h-full object-cover"
        alt="Clinic">

    <div class="absolute inset-0 bg-gradient-to-br from-cyan-900/80 via-blue-700/70 to-blue-500/70"></div>

    <div class="relative z-10 flex flex-col justify-center px-16 text-white">

        <div data-aos="fade-right">

            <h1 class="text-5xl font-bold mb-6">
                Bergabung dengan
                <span class="text-cyan-300">Bio RX Clinic</span>
            </h1>

            <p class="text-xl text-white/90 leading-relaxed">
                Akses dashboard profesional untuk mengelola layanan kesehatan,
                dokter, artikel edukasi, dan informasi klinik.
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

    <div class="w-full max-w-lg" data-aos="zoom-in">

        <!-- LOGO -->
        <div class="text-center mb-8">

            <img
                src="{{ asset('storage/logo/logo.png') }}"
                class="h-20 mx-auto mb-4"
                alt="Logo">

            <h2 class="text-3xl font-bold text-slate-800">
                Buat Akun Baru
            </h2>

            <p class="text-slate-500 mt-2">
                Daftar untuk mengakses sistem Bio RX Clinic
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 p-8">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- NAME -->
                <div class="mb-5">

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2" />

                </div>

                <!-- EMAIL -->
                <div class="mb-5">

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2" />

                </div>

                <!-- PASSWORD -->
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
                            onkeyup="checkPasswordStrength()"
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                        <button
                            type="button"
                            onclick="togglePassword('password')"
                            class="absolute right-4 top-3 text-gray-500">
                            👁
                        </button>

                    </div>

                    <div class="mt-2">
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div id="strengthBar" class="h-full w-0 transition-all duration-300"></div>
                        </div>

                        <p id="strengthText"
                           class="text-xs mt-1 text-slate-500">
                            Kekuatan Password
                        </p>
                    </div>

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2" />

                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="mb-6">

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Konfirmasi Password
                    </label>

                    <div class="relative">

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                        <button
                            type="button"
                            onclick="togglePassword('password_confirmation')"
                            class="absolute right-4 top-3 text-gray-500">
                            👁
                        </button>

                    </div>

                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-cyan-500 text-white py-3 rounded-xl font-semibold hover:shadow-xl transition duration-300">

                    Buat Akun

                </button>

            </form>

        </div>

        <!-- LOGIN -->
        <div class="text-center mt-6">

            <p class="text-slate-500">

                Sudah punya akun?

                <a href="{{ route('login') }}"
                   class="font-semibold text-blue-600 hover:text-blue-800">

                    Login

                </a>

            </p>

        </div>

    </div>

</div>
```

</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);

    input.type =
        input.type === 'password'
        ? 'text'
        : 'password';
}

function checkPasswordStrength() {

    let password = document.getElementById('password').value;
    let bar = document.getElementById('strengthBar');
    let text = document.getElementById('strengthText');

    let strength = 0;

    if(password.length >= 6) strength++;
    if(password.match(/[A-Z]/)) strength++;
    if(password.match(/[0-9]/)) strength++;
    if(password.match(/[^A-Za-z0-9]/)) strength++;

    if(strength == 1){
        bar.className = "h-full bg-red-500";
        bar.style.width = "25%";
        text.innerHTML = "Password Lemah";
    }
    else if(strength == 2){
        bar.className = "h-full bg-yellow-500";
        bar.style.width = "50%";
        text.innerHTML = "Password Sedang";
    }
    else if(strength == 3){
        bar.className = "h-full bg-blue-500";
        bar.style.width = "75%";
        text.innerHTML = "Password Baik";
    }
    else if(strength >= 4){
        bar.className = "h-full bg-green-500";
        bar.style.width = "100%";
        text.innerHTML = "Password Sangat Kuat";
    }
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

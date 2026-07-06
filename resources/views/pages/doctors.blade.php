<x-app-layout>

<!-- ================= HERO DOKTER PREMIUM ================= -->

<section class="relative overflow-hidden bg-gradient-to-br from-sky-900 via-blue-700 to-cyan-500 min-h-[90vh] flex items-center">

    <!-- Background Blur -->
    <div class="absolute inset-0 overflow-hidden">

        <div class="absolute -top-40 -left-40 w-[520px] h-[520px] rounded-full bg-cyan-300 opacity-20 blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] rounded-full bg-blue-300 opacity-20 blur-3xl"></div>

    </div>

    <!-- Pattern -->

    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0);
                background-size:35px 35px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- LEFT -->

            <div data-aos="fade-right">

                <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 backdrop-blur-md rounded-full px-5 py-2 text-white">

                    👨‍⚕️ Tim Medis Profesional

                </span>

                <h1 class="mt-8 text-5xl lg:text-7xl font-extrabold leading-tight text-white">

                    Dokter

                    <span class="block text-cyan-200">

                        Bio RX Clinic

                    </span>

                </h1>

                <p class="mt-8 text-xl leading-9 text-blue-100 max-w-xl">

                    Didukung oleh dokter yang berpengalaman dalam berbagai bidang
                    pelayanan kesehatan dengan pendekatan
                    <b>Integrative Natural Medical Care</b>
                    untuk memberikan pelayanan terbaik bagi setiap pasien.

                </p>

                <div class="mt-10 flex flex-wrap gap-5">

                    <a href="{{ route('booking.create') }}"
                       class="bg-white text-blue-700 font-semibold px-8 py-4 rounded-xl shadow-xl hover:scale-105 transition">

                        Booking Dokter

                    </a>

                    <a href="#dokter"
                       class="border border-white text-white px-8 py-4 rounded-xl hover:bg-white hover:text-blue-700 transition">

                        Lihat Dokter

                    </a>

                </div>

                <!-- Statistik -->

                <div class="grid grid-cols-3 gap-8 mt-16">

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            {{ $doctors->count() }}+

                        </h3>

                        <p class="text-blue-100">

                            Dokter

                        </p>

                    </div>

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            18+

                        </h3>

                        <p class="text-blue-100">

                            Tahun Pengalaman

                        </p>

                    </div>

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            100%

                        </h3>

                        <p class="text-blue-100">

                            Professional Care

                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="hidden lg:block relative" data-aos="fade-left">

                <div class="relative">

                    <img
                        src="{{ asset('images/doctors-hero.png') }}"
                        onerror="this.src='https://placehold.co/700x760/f8fafc/2563eb?text=Professional+Doctors'"
                        class="rounded-[40px] shadow-2xl">

                    <!-- Card 1 -->

                    <div class="absolute top-8 -right-10 bg-white rounded-3xl shadow-xl px-8 py-6">

                        <div class="text-center">

                            <div class="text-4xl">

                                🩺

                            </div>

                            <h3 class="font-bold mt-2">

                                Expert Doctor

                            </h3>

                            <p class="text-gray-500 text-sm">

                                Certified Medical Team

                            </p>

                        </div>

                    </div>

                    <!-- Card 2 -->

                    <div class="absolute bottom-10 -left-12 bg-white rounded-3xl shadow-xl p-6 w-72">

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">

                                ❤️

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Human Centered Care

                                </h4>

                                <p class="text-sm text-gray-500">

                                    Mengutamakan kenyamanan pasien

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Card 3 -->

                    <div class="absolute top-1/2 -left-16 bg-white rounded-3xl shadow-xl px-6 py-5">

                        <div class="flex items-center gap-3">

                            <div class="text-3xl">

                                ⭐

                            </div>

                            <div>

                                <h3 class="font-bold">

                                    Trusted Clinic

                                </h3>

                                <p class="text-gray-500 text-sm">

                                    Since 2007

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="max-w-7xl mx-auto py-16 px-6">

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

        @forelse($doctors as $doctor)

        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition overflow-hidden group">

            <!-- IMAGE -->
            <div class="bg-gradient-to-r from-blue-600 to-cyan-500 p-6 flex justify-center">
                <img src="{{ $doctor->image ? asset('storage/'.$doctor->image) : 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=2563eb&color=fff&size=256' }}"
                     class="w-28 h-28 rounded-full border-4 border-white group-hover:scale-110 transition">
            </div>

            <!-- CONTENT -->
            <div class="p-5 text-center">

                <h3 class="font-bold text-lg">
                    {{ $doctor->name }}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $doctor->specialization }}
                </p>

                <span class="inline-block mt-2 text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full">
                    {{ $doctor->category }}
                </span>

                <p class="text-xs text-gray-400 mt-3">
                    {{ $doctor->experience }}
                </p>

            </div>

        </div>

        @empty

        <div class="col-span-full text-center text-gray-500">
            Belum ada data dokter
        </div>

        @endforelse

    </div>

</section>

</x-app-layout>
<x-app-layout>

<!-- ================= HERO PREMIUM ================= -->

<section class="relative overflow-hidden bg-gradient-to-br from-sky-900 via-blue-700 to-cyan-500 min-h-[90vh] flex items-center">

    <!-- Background Blur -->
    <div class="absolute inset-0 overflow-hidden">

        <div class="absolute -top-40 -left-32 w-[500px] h-[500px] bg-cyan-300 opacity-20 blur-3xl rounded-full"></div>

        <div class="absolute bottom-0 right-0 w-[550px] h-[550px] bg-blue-300 opacity-20 blur-3xl rounded-full"></div>

    </div>

    <!-- Pattern -->
    <div class="absolute inset-0 opacity-10"
        style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size:35px 35px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- LEFT -->

            <div data-aos="fade-right">

                <span class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-white">

                    🩺 Premium Healthcare Service

                </span>

                <h1 class="mt-8 text-5xl lg:text-7xl font-extrabold leading-tight text-white">

                    Layanan

                    <span class="block text-cyan-200">

                        Bio RX Clinic

                    </span>

                </h1>

                <p class="mt-8 text-xl text-blue-100 leading-9 max-w-xl">

                    Kami menghadirkan layanan kesehatan modern yang menggabungkan
                    Kedokteran Konvensional, Functional Integrative Medicine,
                    Wellness, hingga terapi holistik untuk membantu Anda hidup
                    lebih sehat secara menyeluruh.

                </p>

                <div class="mt-10 flex flex-wrap gap-5">

                    <a href="{{ route('booking.create') }}"
                        class="bg-white text-blue-700 px-8 py-4 rounded-xl font-semibold shadow-xl hover:scale-105 transition">

                        Booking Sekarang

                    </a>

                    <a href="#layanan"
                        class="border border-white text-white px-8 py-4 rounded-xl hover:bg-white hover:text-blue-700 transition">

                        Lihat Layanan

                    </a>

                </div>

                <!-- Statistics -->

                <div class="grid grid-cols-3 gap-10 mt-16">

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            8+

                        </h3>

                        <p class="text-blue-100">

                            Layanan Medis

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

                            Human Centered Care

                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="hidden lg:block relative" data-aos="fade-left">

                <div class="relative">

                    <img
                        src="{{ asset('images/services-hero.png') }}"
                        onerror="this.src='https://placehold.co/700x720/f8fafc/2563eb?text=Bio+RX+Clinic'"
                        class="rounded-[40px] shadow-2xl">

                    <!-- Floating Card -->

                    <div class="absolute -left-10 bottom-8 bg-white rounded-3xl shadow-2xl p-6 w-72">

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">

                                ❤️

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Patient First

                                </h4>

                                <p class="text-sm text-gray-500">

                                    Pelayanan ramah & profesional

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Floating Card -->

                    <div class="absolute top-10 -right-10 bg-white rounded-3xl shadow-xl px-8 py-6">

                        <div class="text-center">

                            <div class="text-4xl">

                                🌿

                            </div>

                            <h3 class="font-bold text-gray-800 mt-3">

                                Integrative

                            </h3>

                            <p class="text-gray-500 text-sm">

                                Healthcare

                            </p>

                        </div>

                    </div>

                    <!-- Floating Card -->

                    <div class="absolute top-1/2 -left-14 bg-white rounded-3xl shadow-xl px-6 py-5">

                        <div class="flex items-center gap-3">

                            <div class="text-3xl">

                                ⭐

                            </div>

                            <div>

                                <h3 class="font-bold text-gray-800">

                                    Trusted Clinic

                                </h3>

                                <p class="text-sm text-gray-500">

                                    Sejak 2007

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- SERVICES -->
<section class="py-24 bg-slate-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800">
                Layanan Unggulan Bio RX Clinic
            </h2>

            <p class="text-gray-500 mt-4">
                Pelayanan profesional dengan pendekatan kesehatan yang menyeluruh.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- Dokter Umum -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">🩺</div>
                <h3 class="text-xl font-bold mb-4">Dokter Umum</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Pemeriksaan kesehatan umum dan konsultasi medis profesional.
                </p>
                <button onclick="openModal('dokterUmum')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- Fisioterapi -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">🏃</div>
                <h3 class="text-xl font-bold mb-4">Fisioterapi</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Membantu pemulihan cedera dan meningkatkan mobilitas tubuh.
                </p>
                <button onclick="openModal('fisioterapi')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- KIA -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">👶</div>
                <h3 class="text-xl font-bold mb-4">KIA</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Pelayanan kesehatan ibu dan anak secara menyeluruh.
                </p>
                <button onclick="openModal('kia')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- Wellness -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">💎</div>
                <h3 class="text-xl font-bold mb-4">Wellness</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Program kesehatan preventif untuk kualitas hidup lebih baik.
                </p>
                <button onclick="openModal('wellness')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- Naturopati -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">🌿</div>
                <h3 class="text-xl font-bold mb-4">Naturopati</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Pendekatan kesehatan alami melalui nutrisi dan gaya hidup sehat.
                </p>
                <button onclick="openModal('naturopati')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- Aromaterapi -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">🌸</div>
                <h3 class="text-xl font-bold mb-4">Aromaterapi Medik</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Membantu relaksasi dan keseimbangan tubuh secara alami.
                </p>
                <button onclick="openModal('aromaterapi')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- Functional -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">🧬</div>
                <h3 class="text-xl font-bold mb-4">Functional Integrative Medicine</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Fokus mencari akar penyebab masalah kesehatan.
                </p>
                <button onclick="openModal('functional')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

            <!-- Akupuntur -->
            <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:scale-105 hover:-translate-y-2 hover:ring-2 hover:ring-blue-200 transition-all duration-500 hover:bg-gradient-to-br hover:from-blue-600 hover:to-cyan-500 hover:text-white">
                <div class="text-5xl mb-5">🎯</div>
                <h3 class="text-xl font-bold mb-4">Akupuntur</h3>
                <p class="text-gray-600 group-hover:text-blue-100">
                    Terapi titik tubuh untuk membantu pemulihan kesehatan.
                </p>
                <button onclick="openModal('akupuntur')" class="mt-6 px-5 py-2 bg-blue-600 text-white rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                    Pelajari Lebih Lanjut
                </button>
            </div>

        </div>

    </div>

</section>

<!-- MODAL -->
<div id="serviceModal" class="fixed inset-0 bg-black/60 hidden z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl max-w-2xl w-full p-8 relative">

        <button onclick="closeModal()" class="absolute top-4 right-5 text-3xl text-gray-500 hover:text-red-500">
            ×
        </button>

        <h2 id="modalTitle" class="text-3xl font-bold mb-5"></h2>

        <p id="modalContent" class="text-gray-600 leading-relaxed"></p>

    </div>

</div>



<script>

const services = {

    dokterUmum: {
        title: "Dokter Umum",
        content: "Bio Rx Integrative Natural Medical Care, merupakan klinik pratama yang menyediakan layanan pemeriksaan kesehatan dasar bagi masyarakat dengan dukungan dokter umum yang berpengalaman. Pelayanan ini mencakup konsultasi kesehatan, pemeriksaan fisik, serta tindakan medis sederhana seperti terapi injeksi, pemasangan infus hingga penjahitan luka."
    },

    fisioterapi: {
        title: "Fisioterapi",
        content: "Fisioterapi di Bio Rx ditujukan untuk membantu pasien dalam proses pemulihan fungsi gerak, mengurangi nyeri, serta meningkatkan kualitas hidup. Layanan ini meliputi terapi manual, penggunaan alat fisioterapi modern, hingga program rehabilitasi yang disesuaikan dengan kondisi pasien."
    },

    kia: {
        title: "KIA",
        content: "Bio-Rx juga menghadirkan layanan kebidanan dan KIA untuk mendukung kesehatan ibu hamil, ibu menyusui, serta tumbuh kembang anak. Layanan ini meliputi pemeriksaan kehamilan, konseling laktasi, edukasi kesehatan reproduksi serta kesehatan dan tumbuh kembang anak."
    },

    wellness: {
        title: "Wellness",
        content: "Wellness merupakan pendekatan holistik untuk menjaga keseimbangan tubuh, pikiran, dan gaya hidup. Layanan ini bermanfaat untuk meningkatkan vitalitas, mengurangi stres, serta membantu penyembuhan alami, seperti pemberian obat dari bahan alam, suplemen, infus Nutrisi (vtamin, mineral dan herbal), laser Photo-biomodulation untuk merevitalisai dan menyeimbangkan fungsi organ-organ tubuh, Ozone untuk meningkatkan oksigenasi sel-sel tubuh dan Aromaterapi massage untuk menyeimbangkan fungsi organ-organ tubuh, pikiran dan emosi."
    },

    naturopati: {
        title: "Naturopati",
        content: "Naturophatic Medicine atau Kedokteran Naturopatik, adalah pendekatan kedokteran yang meningkatkan Kapasitas alami tubuh utk menyembuhkan diri sendiri ( Natural Self Healing), sehingga terjadi keseimbangan PNEI (Psiko, Neuro, Endocrine, Immune) - keseimbangan kondisi kejiwaan dan emosi, sistim syaraf, sistim hormonal dan sistim imun/kekebalan tubuh."
    },

    aromaterapi: {
        title: "Aromaterapi Medik",
        content: "Medical Aromatherapy atau Aromaterapi Medik adalah penggunaan minyak essential (minyak atsiri) untuk menyeimbangkan fungsi sintem organ tubuh, sehingga membantu mempercepat penyembuhan penyakit."
    },

    functional: {
        title: "Functional Integrative Medicine",
        content: "Functional Integrative Medicine atau Kedokteran Fungsional Integratif adalah Penanganan penyakit Pasien dengan melihat karakter pasien, mencari akar masalah (root-cause) penyakit, serta hubungan faktor-faktor lain yang menyebabkan timbul nya penyakit serta keterlibatan berbagai sistim di dalam tubuh (Matrix FM) yang kemudian diperbaiki semua nya untuk mencapai keseimbangan biofisiologi tubuh dan kesembuhan penyakit nya, tanpa harus minum obat kimia sintetis seumur hidup."
    },

    akupuntur: {
        title: "Akupuntur",
        content: "Bio–Rx menyediakan layanan akupunktur medis sebagai terapi holistik yang merupakan bagian dari penganan kedokteran Fungsional Intergratif  untuk meyeimbangkan energi dan fungsi organ-organ tubuh, meningkatkan metabolisme untuk program penurunan berta badan, membantu mempercepat penyembuhan penyakit, mengurangi nyeri, mengatasi stres, memperbaiki kualitas tidur, dan mendukung pemulihan kesehatan."
    }

};

function openModal(service)
{
    document.getElementById('modalTitle').innerText = services[service].title;
    document.getElementById('modalContent').innerText = services[service].content;
    document.getElementById('serviceModal').classList.remove('hidden');
}

function closeModal()
{
    document.getElementById('serviceModal').classList.add('hidden');
}

</script>

</x-app-layout>
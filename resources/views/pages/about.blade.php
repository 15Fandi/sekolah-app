<x-app-layout>



<!-- ================= HERO ================= -->

<section class="relative overflow-hidden bg-gradient-to-r from-sky-700 via-blue-700 to-cyan-500 text-white">

    <div class="absolute inset-0 opacity-10">

        <div class="absolute top-0 left-0 w-72 h-72 bg-white rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-300 rounded-full blur-3xl"></div>

    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-28">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <div data-aos="fade-right">

                <span class="bg-white/20 px-4 py-2 rounded-full text-sm">

                    Bio RX Clinic

                </span>

                <h1 class="mt-8 text-5xl md:text-6xl font-extrabold leading-tight">

                    Pelayanan Kesehatan

                    <span class="text-cyan-200">

                        Holistik

                    </span>

                    Untuk Kehidupan Yang Lebih Baik

                </h1>

                <p class="mt-8 text-blue-100 text-lg leading-relaxed">

                    Kami percaya bahwa kesehatan bukan hanya mengobati penyakit,
                    tetapi membangun kualitas hidup melalui pelayanan medis modern,
                    integrative medicine, wellness, serta tenaga kesehatan yang profesional.

                </p>

                <div class="mt-10 flex flex-wrap gap-4">

                    <a href="{{ route('booking.create') }}"
                        class="bg-white text-blue-700 px-8 py-4 rounded-xl font-semibold hover:scale-105 transition">

                        Booking Sekarang

                    </a>

                    <a href="{{ route('doctors') }}"
                        class="border border-white px-8 py-4 rounded-xl hover:bg-white hover:text-blue-700 transition">

                        Lihat Dokter

                    </a>

                </div>

            </div>

            <div data-aos="fade-left">

                <img src="{{ asset('images/about-clinic.png') }}"
                    onerror="this.src='https://placehold.co/700x550'"
                    class="rounded-3xl shadow-2xl">

            </div>

        </div>

    </div>

</section>

<!-- ================= TENTANG ================= -->

<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <div data-aos="zoom-in">

                <img src="{{ asset('images/clinic-building.jpg') }}"
                    onerror="this.src='https://placehold.co/700x500'"
                    class="rounded-3xl shadow-xl">

            </div>

            <div data-aos="fade-left">

                <span class="text-blue-600 font-semibold uppercase">

                    Tentang Kami

                </span>

                <h2 class="text-4xl font-bold mt-4">

                    Bio RX Clinic

                </h2>

                <p class="mt-6 text-gray-600 leading-8">

                    Bio RX Clinic merupakan klinik modern yang mengintegrasikan
                    pelayanan kedokteran konvensional dengan pendekatan
                    wellness, naturopati, functional medicine,
                    aromaterapi medik, akupunktur,
                    serta fisioterapi.

                </p>

                <p class="mt-6 text-gray-600 leading-8">

                    Sejak tahun 2007 kami terus berkembang untuk memberikan
                    pelayanan kesehatan terbaik dengan mengedepankan
                    kualitas, kenyamanan serta pendekatan yang menyeluruh
                    terhadap setiap pasien.

                </p>

                <div class="grid grid-cols-2 gap-5 mt-10">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">

                            ❤️

                        </div>

                        <span>Pelayanan Humanis</span>

                    </div>

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">

                            🌿

                        </div>

                        <span>Integrative Medicine</span>

                    </div>

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 bg-cyan-100 rounded-full flex items-center justify-center">

                            🏥

                        </div>

                        <span>Fasilitas Modern</span>

                    </div>

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">

                            👨‍⚕️

                        </div>

                        <span>Dokter Profesional</span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= KEUNGGULAN ================= -->

<section class="py-24 bg-slate-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <span class="text-blue-600 font-semibold">

                KEUNGGULAN

            </span>

            <h2 class="text-4xl font-bold mt-3">

                Kenapa Memilih Bio RX Clinic?

            </h2>

            <p class="text-gray-500 mt-4">

                Kami memberikan pengalaman pelayanan kesehatan yang nyaman,
                profesional dan terpercaya.

            </p>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @php

            $items = [

            ['❤️','Pelayanan Humanis','Selalu mengutamakan kenyamanan dan kepuasan pasien.'],

            ['⚡','Fast Response','Pelayanan cepat mulai dari pendaftaran hingga konsultasi.'],

            ['👨‍⚕️','Dokter Berpengalaman','Ditangani tenaga medis profesional dan kompeten.'],

            ['🌿','Holistic Care','Menggabungkan berbagai pendekatan kesehatan modern dan alami.'],

            ['🏥','Fasilitas Modern','Didukung fasilitas klinik yang nyaman dan lengkap.'],

            ['🛡️','Pelayanan Terpercaya','Mengutamakan keselamatan dan kualitas pelayanan.']

            ];

            @endphp

            @foreach($items as $item)

            <div
                data-aos="fade-up"
                class="bg-white rounded-3xl p-8 shadow hover:shadow-2xl hover:-translate-y-2 transition">

                <div class="text-5xl">

                    {{ $item[0] }}

                </div>

                <h3 class="mt-6 text-xl font-bold">

                    {{ $item[1] }}

                </h3>

                <p class="mt-4 text-gray-500 leading-7">

                    {{ $item[2] }}

                </p>

            </div>

            @endforeach

        </div>

    </div>

</section>


<!-- TIMELINE -->
<section class="py-20 bg-slate-50">
    <div class="max-w-5xl mx-auto px-6">

        <h2 class="text-3xl font-bold text-center mb-12">
            Sejarah Klinik
        </h2>

        <div class="space-y-8">

            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
                <h3 class="font-bold text-blue-600">2007 - Awal Berdiri</h3>
                <p class="text-gray-600 mt-2">
                    Klinik ini dibangun di atas tanah dengan Sertifikat HM No : 07233, Tertanggal 26 Agustus
1997, seluas 747 m² dan luas bangunan 428 m2 dengan Nomor IMB : No. 8818/IMB/2007.
Awal nya merupakan Tempat Praktek Mandiri Dr.dr.Amarullah H. Siregar, DIHom,
DNMed, MSc.PhD dan dr, Rachmi Primadiati, DArom, DHebMed, CIDESCO sejak tahun
2007 sampai 2025 dengan nama : Bio-Rx, Intrgrative Natural Medical Care yang
melakukan layanan Kedokteran Konvensional, Kedokteran Naturopati, Kedokteran
Fungsional Integratif dan Aromaterapi Medik. Kemudian di  bulan Agustus tahun 2025
menjadi Klinik Pratama, dengan layanan Medik Dasar (Kedokteran Konvensional),
Kedokteran Naturopati, Kedokteran Fungsional Integratif, Wellness, Aromaterapi Medik,
Akupunktur dan Fisioterapi.
                </p>
            </div>

            
        </div>

    </div>
</section>

<!-- VISI MISI -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10">

        <!-- VISI -->
        <div class="bg-gradient-to-br from-blue-600 to-cyan-500 text-white rounded-3xl p-10 shadow-xl hover:scale-105 transition">
            <h2 class="text-3xl font-bold mb-4">Visi</h2>
            <p>
                Menjadi Klinik Pratama terpercaya memberikan pelayanan dan edukasi Kesehatan
Secara Holistik, Humanis dan Berkualitas bagi Masyarakat
            </p>
        </div>

        <!-- MISI -->
        <div class="bg-white border rounded-3xl p-10 shadow hover:shadow-xl transition">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Misi</h2>

            <ul class="space-y-3 text-gray-600">
                <li>✔ Memberikan pelayanan medis profesional</li>
                <li>✔ Mengembangkan integrative medicine</li>
                <li>✔ Mengutamakan kenyamanan pasien</li>
                <li>✔ Meningkatkan kualitas SDM medis</li>
            </ul>

        </div>

    </div>
</section>

<!-- VALUES -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-3xl font-bold text-center mb-12">
            Tata Nilai Klinik
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white p-8 rounded-3xl shadow hover:shadow-2xl hover:-translate-y-2 transition text-center">
                <div class="text-5xl mb-4">💙</div>
                <h3 class="font-bold text-xl">Care</h3>
                <p class="text-gray-500 mt-2">Peduli terhadap setiap pasien tanpa pengecualian.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow hover:shadow-2xl hover:-translate-y-2 transition text-center">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="font-bold text-xl">Fast Response</h3>
                <p class="text-gray-500 mt-2">Pelayanan cepat dan responsif.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow hover:shadow-2xl hover:-translate-y-2 transition text-center">
                <div class="text-5xl mb-4">🏥</div>
                <h3 class="font-bold text-xl">Professional</h3>
                <p class="text-gray-500 mt-2">Tenaga medis berpengalaman dan terpercaya.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow hover:shadow-2xl hover:-translate-y-2 transition text-center">
                <div class="text-5xl mb-4">🏥</div>
                <h3 class="font-bold text-xl">Integritas</h3>
                <p class="text-gray-500 mt-2">Jujur dan bertanggung jawab dalam memberikan pelayanan.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow hover:shadow-2xl hover:-translate-y-2 transition text-center">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="font-bold text-xl">Akurat</h3>
                <p class="text-gray-500 mt-2">Diagnosis dan penanganan yang tepat dan terpercaya.</p>
            </div>

        </div>

    </div>
</section>



</x-app-layout>
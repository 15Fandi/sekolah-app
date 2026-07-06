<x-app-layout>

<!-- DARK MODE SCRIPT -->
<script>
function toggleDarkMode() {
    document.documentElement.classList.toggle('dark');
}
</script>

<!-- =====================================================
 HERO PREMIUM
====================================================== -->

<section class="relative overflow-hidden bg-gradient-to-br from-blue-800 via-blue-700 to-cyan-500 text-white">

    <!-- Background Blur -->
    <div class="absolute -top-20 -left-20 w-72 h-72 bg-cyan-300 opacity-20 rounded-full blur-3xl animate-pulse"></div>

    <div class="absolute top-20 right-10 w-80 h-80 bg-blue-300 opacity-20 rounded-full blur-3xl animate-pulse"></div>

    <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-sky-200 opacity-10 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 py-24 lg:py-32 relative z-10">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT -->

            <div data-aos="fade-right">

                <span class="inline-flex items-center bg-white/20 backdrop-blur-md px-5 py-2 rounded-full text-sm mb-6">

                    🏥 Modern Integrative Healthcare

                </span>

                <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight">

                    Pelayanan
                    <span class="text-cyan-200">

                        Kesehatan Modern

                    </span>

                    Untuk Keluarga Anda

                </h1>

                <p class="mt-8 text-blue-100 text-lg leading-8">

                    Bio RX Clinic memberikan pelayanan kesehatan modern,
                    profesional, cepat, dan nyaman dengan sistem booking online,
                    dokter berpengalaman, serta fasilitas klinik yang lengkap.

                </p>

                <!-- BUTTON -->

                <div class="mt-10 flex flex-wrap gap-5">

                    <a href="{{ route('booking.create') }}"
                        class="bg-white text-blue-700 px-8 py-4 rounded-full font-bold shadow-xl hover:scale-105 transition">

                        📅 Booking Sekarang

                    </a>

                    <a href="/contact"
                        class="border-2 border-white px-8 py-4 rounded-full hover:bg-white hover:text-blue-700 transition">

                        📞 Hubungi Kami

                    </a>

                </div>

                <!-- INFO -->

                <div class="grid grid-cols-2 gap-6 mt-12">

                    <div class="flex gap-4">

                        <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-2xl">

                            🩺

                        </div>

                        <div>

                            <h4 class="font-bold">

                                Dokter Profesional

                            </h4>

                            <p class="text-blue-100 text-sm">

                                Berpengalaman & Bersertifikat

                            </p>

                        </div>

                    </div>

                    <div class="flex gap-4">

                        <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-2xl">

                            ❤️

                        </div>

                        <div>

                            <h4 class="font-bold">

                                Pelayanan Ramah

                            </h4>

                            <p class="text-blue-100 text-sm">

                                Cepat & Nyaman

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div
                class="relative hidden lg:flex justify-center"
                data-aos="fade-left">

                <!-- Lingkaran -->

                <div
                    class="absolute w-[480px] h-[480px] rounded-full bg-white/20 backdrop-blur-md">

                </div>

                <!-- Gambar -->

                <img

                    src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=900&q=80"

                    class="relative z-10 w-[430px] rounded-3xl shadow-2xl hover:scale-105 transition duration-500">

                <!-- Floating Card -->

                <div
                    class="absolute top-10 -left-6 bg-white rounded-2xl shadow-2xl p-5 text-gray-700 animate-bounce z-20">

                    <div class="flex items-center gap-3">

                        <div
                            class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-xl">

                            ✅

                        </div>

                        <div>

                            <h4 class="font-bold">

                                Booking Online

                            </h4>

                            <small>

                                Mudah & Cepat

                            </small>

                        </div>

                    </div>

                </div>

                <!-- Floating Card -->

                <div
                    class="absolute bottom-10 -right-6 bg-white rounded-2xl shadow-2xl p-5 text-gray-700 z-20">

                    <div class="flex items-center gap-3">

                        <div
                            class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">

                            👨‍⚕️

                        </div>

                        <div>

                            <h4 class="font-bold">

                                10+ Dokter

                            </h4>

                            <small>

                                Siap Melayani

                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- SCROLL -->

    <div
        class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="w-8 h-8 text-white"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 9l-7 7-7-7"/>

        </svg>

    </div>

    <!-- WAVE -->

    <svg
        class="absolute bottom-0 left-0 w-full"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 1440 320">

        <path
            fill="#ffffff"
            fill-opacity="1"
            d="M0,224L80,202.7C160,181,320,139,480,144C640,149,800,203,960,202.7C1120,203,1280,149,1360,122.7L1440,96L1440,320L0,320Z">

        </path>

    </svg>

</section>

<!-- =====================================================
COUNTER PREMIUM
====================================================== -->

<section class="relative -mt-20 z-20">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-4 gap-6">

            <div class="bg-white rounded-3xl shadow-xl p-8 text-center hover:-translate-y-2 transition duration-300">

                <div class="w-16 h-16 mx-auto rounded-full bg-blue-100 flex items-center justify-center text-3xl">

                    👨‍⚕️

                </div>

                <h2 class="counter text-4xl font-bold text-blue-700 mt-5"
                    data-target="10">

                    0

                </h2>

                <p class="text-gray-500 mt-2">

                    Dokter Berpengalaman

                </p>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-8 text-center hover:-translate-y-2 transition duration-300">

                <div class="w-16 h-16 mx-auto rounded-full bg-cyan-100 flex items-center justify-center text-3xl">

                    🏥

                </div>

                <h2 class="counter text-4xl font-bold text-cyan-600 mt-5"
                    data-target="8">

                    0

                </h2>

                <p class="text-gray-500 mt-2">

                    Layanan Klinik

                </p>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-8 text-center hover:-translate-y-2 transition duration-300">

                <div class="w-16 h-16 mx-auto rounded-full bg-green-100 flex items-center justify-center text-3xl">

                    ❤️

                </div>

                <h2 class="counter text-4xl font-bold text-green-600 mt-5"
                    data-target="1200">

                    0

                </h2>

                <p class="text-gray-500 mt-2">

                    Pasien Puas

                </p>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-8 text-center hover:-translate-y-2 transition duration-300">

                <div class="w-16 h-16 mx-auto rounded-full bg-yellow-100 flex items-center justify-center text-3xl">

                    ⭐

                </div>

                <h2 class="text-4xl font-bold text-yellow-500 mt-5">

                    24/7

                </h2>

                <p class="text-gray-500 mt-2">

                    Pelayanan

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
WHY CHOOSE US
====================================================== -->

<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <span class="text-blue-600 font-semibold uppercase tracking-widest">

                Kenapa Memilih Kami

            </span>

            <h2 class="text-5xl font-bold mt-4">

                Solusi Kesehatan Terpercaya

            </h2>

            <p class="mt-5 text-gray-500 max-w-3xl mx-auto text-lg">

                Kami menghadirkan pelayanan kesehatan modern dengan
                teknologi digital, dokter profesional, dan pelayanan yang
                cepat sehingga pengalaman berobat menjadi lebih nyaman.

            </p>

        </div>

        <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-8">

            <div class="bg-gradient-to-br from-blue-50 to-white rounded-3xl p-8 shadow hover:shadow-2xl transition hover:-translate-y-2">

                <div class="w-20 h-20 rounded-full bg-blue-600 text-white flex items-center justify-center text-4xl">

                    👨‍⚕️

                </div>

                <h3 class="text-xl font-bold mt-6">

                    Dokter Profesional

                </h3>

                <p class="text-gray-500 mt-4">

                    Dokter berpengalaman dan bersertifikat yang siap memberikan pelayanan terbaik.

                </p>

            </div>

            <div class="bg-gradient-to-br from-cyan-50 to-white rounded-3xl p-8 shadow hover:shadow-2xl transition hover:-translate-y-2">

                <div class="w-20 h-20 rounded-full bg-cyan-600 text-white flex items-center justify-center text-4xl">

                    💻

                </div>

                <h3 class="text-xl font-bold mt-6">

                    Booking Online

                </h3>

                <p class="text-gray-500 mt-4">

                    Booking dokter secara online tanpa perlu antre di klinik.

                </p>

            </div>

            <div class="bg-gradient-to-br from-green-50 to-white rounded-3xl p-8 shadow hover:shadow-2xl transition hover:-translate-y-2">

                <div class="w-20 h-20 rounded-full bg-green-600 text-white flex items-center justify-center text-4xl">

                    ❤️

                </div>

                <h3 class="text-xl font-bold mt-6">

                    Pelayanan Ramah

                </h3>

                <p class="text-gray-500 mt-4">

                    Kepuasan pasien merupakan prioritas utama kami.

                </p>

            </div>

            <div class="bg-gradient-to-br from-yellow-50 to-white rounded-3xl p-8 shadow hover:shadow-2xl transition hover:-translate-y-2">

                <div class="w-20 h-20 rounded-full bg-yellow-500 text-white flex items-center justify-center text-4xl">

                    🏥

                </div>

                <h3 class="text-xl font-bold mt-6">

                    Fasilitas Modern

                </h3>

                <p class="text-gray-500 mt-4">

                    Peralatan medis modern untuk menunjang pelayanan yang maksimal.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- ============================= -->
<!-- LAYANAN UNGGULAN -->
<!-- ============================= -->

<section class="py-24 bg-gradient-to-b from-slate-50 to-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-16">

            <span class="text-blue-600 font-semibold uppercase tracking-widest">
                Medical Services
            </span>

            <h2 class="text-5xl font-bold mt-3">

                Layanan Kesehatan Bio RX Clinic

            </h2>

            <p class="mt-5 text-gray-500 max-w-3xl mx-auto">

                Kami menghadirkan berbagai layanan kesehatan modern dengan pendekatan integrative medicine
                yang dipadukan dengan teknologi digital untuk memberikan pengalaman pelayanan terbaik.

            </p>

        </div>

        <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-8">

            @foreach([

            [
                'icon'=>'🩺',
                'title'=>'General Check Up',
                'desc'=>'Pemeriksaan kesehatan menyeluruh untuk mengetahui kondisi tubuh secara lengkap.'
            ],

            [
                'icon'=>'❤️',
                'title'=>'Medical Consultation',
                'desc'=>'Konsultasi langsung dengan dokter profesional sesuai kebutuhan pasien.'
            ],

            [
                'icon'=>'🌿',
                'title'=>'Integrative Medicine',
                'desc'=>'Pendekatan pengobatan modern yang dipadukan dengan terapi alami.'
            ],

            [
                'icon'=>'💉',
                'title'=>'Immunotherapy',
                'desc'=>'Terapi peningkatan sistem imun untuk membantu proses penyembuhan.'
            ],

            [
                'icon'=>'🦴',
                'title'=>'Physiotherapy',
                'desc'=>'Rehabilitasi cedera otot, sendi dan tulang dengan terapi profesional.'
            ],

            [
                'icon'=>'🪡',
                'title'=>'Medical Acupuncture',
                'desc'=>'Terapi akupuntur medis untuk membantu mengurangi berbagai keluhan.'
            ],

            [
                'icon'=>'🌸',
                'title'=>'Medical Aromatherapy',
                'desc'=>'Terapi relaksasi menggunakan essential oil yang dikombinasikan dengan medis.'
            ],

            [
                'icon'=>'📋',
                'title'=>'Medical Screening',
                'desc'=>'Deteksi dini berbagai penyakit melalui pemeriksaan laboratorium dan konsultasi.'
            ],

            ] as $service)

            <div
                data-aos="zoom-in"
                class="group bg-white rounded-3xl p-8 shadow hover:shadow-2xl transition duration-500 hover:-translate-y-3 border border-gray-100">

                <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-4xl group-hover:bg-blue-600 group-hover:text-white transition">

                    {{ $service['icon'] }}

                </div>

                <h3 class="text-xl font-bold mt-6">

                    {{ $service['title'] }}

                </h3>

                <p class="text-gray-500 mt-4 leading-7">

                    {{ $service['desc'] }}

                </p>

                <a href="/services"
                    class="inline-flex items-center gap-2 mt-6 font-semibold text-blue-600 group-hover:translate-x-2 transition">

                    Pelajari Selengkapnya

                    <span>→</span>

                </a>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!-- BOOKING ONLINE -->

<section class="py-24 bg-gradient-to-r from-blue-700 to-cyan-600 text-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <div data-aos="fade-right">

                <span class="uppercase tracking-widest text-blue-200">

                    Booking Online

                </span>

                <h2 class="text-5xl font-bold mt-4 leading-tight">

                    Tidak Perlu Antre Lagi

                </h2>

                <p class="mt-6 text-blue-100 text-lg leading-8">

                    Pesan jadwal pemeriksaan langsung dari rumah.
                    Pilih dokter, tanggal, dan jam praktik hanya dalam beberapa menit.

                </p>

                <div class="mt-10 flex gap-4">

                    <a href="{{ route('booking.create') }}"
                        class="bg-white text-blue-700 px-8 py-4 rounded-full font-bold hover:scale-105 transition">

                        Booking Sekarang

                    </a>

                    <a href="{{ route('doctors') }}"
                        class="border border-white px-8 py-4 rounded-full hover:bg-white hover:text-blue-700 transition">

                        Lihat Dokter

                    </a>

                </div>

            </div>

            <div data-aos="fade-left">

                <div class="bg-white rounded-3xl p-10 shadow-2xl">

                    <h3 class="text-2xl font-bold text-gray-800">

                        Proses Booking

                    </h3>

                    <div class="mt-8 space-y-6">

                        <div class="flex gap-5">

                            <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">

                                1

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Pilih Dokter

                                </h4>

                                <p class="text-gray-500">

                                    Pilih dokter sesuai kebutuhan Anda.

                                </p>

                            </div>

                        </div>

                        <div class="flex gap-5">

                            <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">

                                2

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Pilih Jadwal

                                </h4>

                                <p class="text-gray-500">

                                    Tentukan hari dan jam praktik.

                                </p>

                            </div>

                        </div>

                        <div class="flex gap-5">

                            <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">

                                3

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Datang ke Klinik

                                </h4>

                                <p class="text-gray-500">

                                    Tanpa antre panjang.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- JADWAL DOKTER -->

<section class="py-24 bg-white">

<div class="max-w-7xl mx-auto px-6">

<div class="text-center mb-16">

<span class="text-blue-600 uppercase tracking-widest">

Hari Ini

</span>

<h2 class="text-5xl font-bold mt-4">

Jadwal Praktik Dokter

</h2>

<p class="text-gray-500 mt-5">

Lihat jadwal praktik dokter hari ini.

</p>

</div>

<div class="overflow-hidden rounded-3xl shadow-xl">

<table class="w-full">

<thead class="bg-blue-600 text-white">

<tr>

<th class="py-5">Dokter</th>

<th>Spesialis</th>

<th>Hari</th>

<th>Jam</th>

</tr>

</thead>

<tbody>

@foreach([

['Dr Ahmad','Umum','Senin','08.00 - 12.00'],

['Dr Rina','Akupuntur','Senin','13.00 - 17.00'],

['Dr Budi','Fisioterapi','Selasa','09.00 - 15.00']

] as $doctor)

<tr class="border-b hover:bg-blue-50">

<td class="py-5 text-center">

{{ $doctor[0] }}

</td>

<td class="text-center">

{{ $doctor[1] }}

</td>

<td class="text-center">

{{ $doctor[2] }}

</td>

<td class="text-center">

{{ $doctor[3] }}

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<div class="text-center mt-10">

<a href="{{ route('doctors') }}"

class="bg-blue-600 text-white px-8 py-3 rounded-full hover:bg-blue-700">

Lihat Semua Dokter

</a>

</div>

</div>

</section>

<section class="py-24 bg-slate-50">

<div class="max-w-7xl mx-auto px-6">

<div class="text-center mb-16">

<h2 class="text-5xl font-bold">

Tim Dokter Profesional

</h2>

<p class="text-gray-500 mt-4">

Didukung dokter yang berpengalaman di bidangnya.

</p>

</div>

<div class="grid md:grid-cols-3 gap-10">

@forelse($doctors as $doctor)

<div class="bg-white rounded-3xl overflow-hidden shadow hover:shadow-xl transition">

@if($doctor->photo)

<img
src="{{ asset('storage/'.$doctor->photo) }}"
class="w-full h-72 object-cover">

@else

<img
src="https://ui-avatars.com/api/?name={{ urlencode($doctor->name) }}&background=2563eb&color=fff"
class="w-full h-72 object-cover">

@endif

<div class="p-6">

<h3 class="text-xl font-bold">

{{ $doctor->name }}

</h3>

@if(isset($doctor->specialist))

<p class="text-blue-600 mt-2">

{{ $doctor->specialist }}

</p>

@endif

<a
href="{{ route('doctors') }}"
class="inline-block mt-5 text-blue-600 font-semibold">

Lihat Profil →

</a>

</div>

</div>

@empty

<div class="col-span-4 text-center text-gray-500">

Belum ada dokter.

</div>

@endforelse

</div>

</div>

</section>

<section class="py-24 bg-white">

<div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

<div>

<img

src="https://images.unsplash.com/photo-1579684385127-1ef15d508118"

class="rounded-3xl shadow-2xl">

</div>

<div>

<span class="text-blue-600 uppercase tracking-widest">

Tentang Kami

</span>

<h2 class="text-5xl font-bold mt-5">

Bio RX Clinic

</h2>

<p class="mt-8 text-gray-600 leading-8">

Bio RX Clinic hadir sebagai klinik modern yang menggabungkan teknologi, pelayanan profesional, dan pendekatan kesehatan holistik. Kami berkomitmen memberikan pelayanan terbaik dengan fasilitas lengkap dan tenaga medis berpengalaman.

</p>

<div class="grid grid-cols-2 gap-6 mt-10">

<div>

<h3 class="text-3xl font-bold text-blue-600">

10+

</h3>

<p>Dokter Profesional</p>

</div>

<div>

<h3 class="text-3xl font-bold text-blue-600">

1200+

</h3>

<p>Pasien Terlayani</p>

</div>

<div>

<h3 class="text-3xl font-bold text-blue-600">

8+

</h3>

<p>Layanan</p>

</div>

<div>

<h3 class="text-3xl font-bold text-blue-600">

24/7

</h3>

<p>Support</p>

</div>

</div>

</div>

</div>

</section>


<!-- ARTICLE -->

<section class="py-24 bg-slate-50">

<div class="max-w-7xl mx-auto px-6">

<div class="flex justify-between items-center mb-12">

<div>

<h2 class="text-4xl font-bold">
Artikel Kesehatan
</h2>

<p class="text-gray-500 mt-2">
Tips kesehatan terbaru dari dokter kami.
</p>

</div>

<a href="{{ route('articles') }}"
class="text-blue-600 font-semibold">

Lihat Semua →

</a>

</div>

<div class="grid md:grid-cols-3 gap-8">

@foreach($articles ?? [] as $article)

<div class="bg-white rounded-3xl overflow-hidden shadow hover:shadow-xl transition">

@if($article->image)

<img
src="{{ asset('storage/'.$article->image) }}"
class="h-56 w-full object-cover">

@endif

<div class="p-6">

<div class="text-sm text-blue-600">

{{ $article->created_at->format('d M Y') }}

</div>

<h3 class="text-xl font-bold mt-3">

{{ $article->title }}

</h3>

<p class="text-gray-500 mt-3">

{{ Str::limit(strip_tags($article->content),100) }}

</p>

<a
href="{{ route('article.show',$article->slug) }}"
class="inline-block mt-5 text-blue-600 font-semibold">

Baca Selengkapnya →

</a>

</div>

</div>

@endforeach

</div>

</div>

</section>


<!-- FAQ -->

<section class="py-24 bg-white">

<div class="max-w-5xl mx-auto px-6">

<div class="text-center mb-14">

<h2 class="text-4xl font-bold">

Pertanyaan yang Sering Ditanyakan

</h2>

</div>

<div class="space-y-5">

@foreach([

[
'Apakah harus booking terlebih dahulu?',
'Disarankan booking agar tidak perlu antre lama.'
],

[
'Apakah menerima BPJS?',
'Silakan hubungi admin untuk informasi layanan BPJS.'
],

[
'Apakah bisa konsultasi online?',
'Ya, konsultasi dapat dilakukan melalui WhatsApp.'
],

[
'Bagaimana cara membatalkan booking?',
'Hubungi admin sebelum jadwal pemeriksaan.'
]

] as $faq)

<details class="bg-slate-50 rounded-2xl p-6 cursor-pointer">

<summary class="font-bold text-lg">

{{ $faq[0] }}

</summary>

<p class="mt-4 text-gray-600">

{{ $faq[1] }}

</p>

</details>

@endforeach

</div>

</div>

</section>



<!-- COUNTER SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {
        counter.innerText = '0';

        const update = () => {
            const target = +counter.getAttribute('data-target');
            const current = +counter.innerText;

            const increment = target / 100;

            if (current < target) {
                counter.innerText = Math.ceil(current + increment);
                setTimeout(update, 20);
            } else {
                counter.innerText = target;
            }
        };

        update();
    });
});
</script>

</x-app-layout>
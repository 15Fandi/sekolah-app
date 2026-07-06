<x-app-layout>
<div class="bg-red-100 p-4 rounded mb-4">
    <h2 class="font-bold">DEBUG</h2>

    <p>booking_id : {{ session('booking_id') }}</p>

    <p>success : {{ session('success') }}</p>
</div>


<div class="min-h-[80vh] flex items-center justify-center px-6 py-12">

    <div class="max-w-2xl w-full bg-white rounded-3xl shadow-2xl p-10 text-center">

        {{-- Icon Success --}}
        <div class="flex justify-center">

            <div class="w-28 h-28 rounded-full bg-green-100 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-16 h-16 text-green-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>

                </svg>

            </div>

        </div>

        {{-- Title --}}
        <h1 class="text-4xl font-bold text-gray-800 mt-8">

            Booking Berhasil

        </h1>

        <p class="mt-4 text-gray-500 text-lg leading-relaxed">

            Terima kasih telah melakukan booking di
            <span class="font-semibold text-blue-600">
                Bio RX Clinic
            </span>.

            <br><br>

            Data booking Anda telah berhasil kami terima dan sedang menunggu
            konfirmasi dari admin klinik.

        </p>

        {{-- Information Card --}}
        <div class="mt-10 bg-blue-50 border border-blue-100 rounded-2xl p-6 text-left">

            <h3 class="font-bold text-blue-700 mb-4">

                Informasi Selanjutnya

            </h3>

            <ul class="space-y-3 text-gray-700">

                <li class="flex">

                    <span class="mr-3">✅</span>

                    <span>
                        Admin akan melakukan verifikasi booking Anda.
                    </span>

                </li>

                <li class="flex">

                    <span class="mr-3">✅</span>

                    <span>
                        Pastikan nomor WhatsApp yang Anda masukkan aktif.
                    </span>

                </li>

                <li class="flex">

                    <span class="mr-3">✅</span>

                    <span>
                        Datang sesuai jadwal yang telah dipilih.
                    </span>

                </li>

                <li class="flex">

                    <span class="mr-3">✅</span>

                    <span>
                        Harap datang 15 menit lebih awal untuk proses administrasi.
                    </span>

                </li>

            </ul>

        </div>

        {{-- Buttons --}}
        <div class="mt-10 flex flex-col md:flex-row gap-4 justify-center">

            <a href="{{ route('home') }}"
               class="px-8 py-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">

                Kembali ke Beranda

            </a>

            <a href="{{ route('booking.create') }}"
               class="px-8 py-4 rounded-xl border border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold transition">

                Booking Lagi

            </a>

            
        @if(session('booking_id'))

<a
    href="{{ route('booking.pdf', session('booking_id')) }}"
    class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl">

    Download Bukti Booking PDF

</a>

@endif

        </div>

        {{-- Footer --}}
        <div class="mt-10 text-sm text-gray-400">

            Bio RX Clinic © {{ date('Y') }}

        </div>

    </div>

</div>

</x-app-layout>
<x-app-layout>

<!-- ================= HERO PREMIUM ================= -->

<section class="relative overflow-hidden bg-gradient-to-br from-sky-900 via-blue-700 to-cyan-500 min-h-[90vh] flex items-center">

    <!-- Blur Background -->

    <div class="absolute inset-0 overflow-hidden">

        <div class="absolute -top-40 -left-40 w-[520px] h-[520px] bg-cyan-300 opacity-20 blur-3xl rounded-full"></div>

        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-blue-300 opacity-20 blur-3xl rounded-full"></div>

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

                <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 rounded-full px-5 py-2 text-white">

                    📚 Bio RX Health Knowledge

                </span>

                <h1 class="mt-8 text-5xl lg:text-7xl font-extrabold leading-tight text-white">

                    Artikel

                    <span class="block text-cyan-200">

                        Kesehatan

                    </span>

                </h1>

                <p class="mt-8 text-xl leading-9 text-blue-100 max-w-xl">

                    Temukan berbagai artikel kesehatan terpercaya yang ditulis
                    berdasarkan pengalaman klinis dan pendekatan
                    <strong>Integrative Natural Medical Care</strong>
                    untuk membantu Anda menjalani hidup yang lebih sehat.

                </p>

                <div class="mt-10 flex flex-wrap gap-5">

                    <a href="#artikel"
                       class="bg-white text-blue-700 px-8 py-4 rounded-xl font-semibold shadow-xl hover:scale-105 transition">

                        Jelajahi Artikel

                    </a>

                    <a href="{{ route('booking.create') }}"
                       class="border border-white text-white px-8 py-4 rounded-xl hover:bg-white hover:text-blue-700 transition">

                        Konsultasi Dokter

                    </a>

                </div>

                <!-- Statistik -->

                <div class="grid grid-cols-3 gap-8 mt-16">

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            {{ $articles->total() }}

                        </h3>

                        <p class="text-blue-100">

                            Artikel

                        </p>

                    </div>

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            100%

                        </h3>

                        <p class="text-blue-100">

                            Edukatif

                        </p>

                    </div>

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            Trusted

                        </h3>

                        <p class="text-blue-100">

                            Medical Source

                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="hidden lg:block relative" data-aos="fade-left">

                <div class="relative">

                    <img
                        src="{{ asset('images/articles-hero.png') }}"
                        onerror="this.src='https://placehold.co/700x760/f8fafc/2563eb?text=Health+Articles'"
                        class="rounded-[40px] shadow-2xl">

                    <!-- Floating Card -->

                    <div class="absolute top-10 -right-10 bg-white rounded-3xl shadow-xl px-8 py-6">

                        <div class="text-center">

                            <div class="text-4xl">

                                📖

                            </div>

                            <h3 class="font-bold mt-3">

                                Health Tips

                            </h3>

                            <p class="text-gray-500 text-sm">

                                Easy to Understand

                            </p>

                        </div>

                    </div>

                    <!-- Floating Card -->

                    <div class="absolute bottom-10 -left-12 bg-white rounded-3xl shadow-xl p-6 w-72">

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-2xl">

                                🩺

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Doctor Verified

                                </h4>

                                <p class="text-sm text-gray-500">

                                    Informasi terpercaya

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Floating Card -->

                    <div class="absolute top-1/2 -left-16 bg-white rounded-3xl shadow-xl px-6 py-5">

                        <div class="flex items-center gap-3">

                            <div class="text-3xl">

                                ⭐

                            </div>

                            <div>

                                <h3 class="font-bold">

                                    Health Education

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

<section class="py-16">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-8">

            @forelse($articles as $article)

            <div class="bg-white rounded-xl shadow hover:shadow-xl duration-300 overflow-hidden">

                @if($article->thumbnail)
                    <img
                        src="{{ asset('storage/'.$article->thumbnail) }}"
                        class="w-full h-56 object-cover">
                @endif

                <div class="p-6">

                    <p class="text-sm text-blue-600">
                        {{ $article->created_at->format('d M Y') }}
                    </p>

                    <h2 class="text-xl font-bold mt-2">
                        {{ $article->title }}
                    </h2>

                    <p class="text-gray-500 mt-3">
                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content),120) }}
                    </p>

                    <a
                        href="{{ route('article.show', $article->slug) }}"
                        class="inline-block mt-5 text-blue-600 font-semibold">
                        Baca Selengkapnya →
                    </a>

                </div>

            </div>

            @empty

                <div class="col-span-3 text-center py-20">
                    <h2 class="text-2xl font-bold">
                        Belum ada artikel
                    </h2>
                </div>

            @endforelse

        </div>

        <div class="mt-10">
            {{ $articles->links() }}
        </div>

    </div>

</section>

</x-app-layout>
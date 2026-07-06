<x-app-layout>

<!-- HERO -->
<section class="bg-gradient-to-r from-blue-700 via-blue-600 to-cyan-500 text-white py-24">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">

        <h1 class="text-5xl md:text-6xl font-bold">
            Health Education Center
        </h1>

        <p class="mt-6 text-blue-100 max-w-2xl mx-auto text-lg">
            Edukasi kesehatan berbasis klinis untuk membantu Anda memahami kondisi tubuh secara lebih dalam.
        </p>

    </div>
</section>

<!-- FILTER -->
<section class="bg-white py-8 border-b">
    <div class="max-w-7xl mx-auto px-6 flex flex-wrap justify-center gap-3">

        @php
        $categories = ['All','Fisioterapi','Wellness','Akupuntur','General','Functional'];
        @endphp

        @foreach($categories as $cat)
        <button
            onclick="filterArticles('{{ $cat }}')"
            class="px-5 py-2 rounded-full border text-sm font-medium transition">
            {{ $cat }}
        </button>
        @endforeach

    </div>
</section>

<!-- GRID -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">

        @php
        $articles = [

        [
            'title' => 'Kapan Harus ke Fisioterapi?',
            'cat' => 'Fisioterapi',
            'img' => 'https://images.unsplash.com/photo-1576765607924-3f7b8410a787',
            'content' => 'Fisioterapi diperlukan ketika Anda mengalami nyeri otot berkepanjangan, cedera olahraga, atau gangguan mobilitas. Terapi ini membantu memulihkan fungsi tubuh melalui latihan fisik dan alat terapi khusus. Dokter biasanya menyarankan fisioterapi jika rasa sakit tidak membaik dalam 3–5 hari.'
        ],
        [
            'title' => 'Apa itu Wellness Medicine?',
            'cat' => 'Wellness',
            'img' => 'https://images.unsplash.com/photo-1545205597-3d9d02c29597',
            'content' => 'Wellness medicine berfokus pada pencegahan penyakit, gaya hidup sehat, pola makan, dan keseimbangan mental. Tujuannya bukan hanya mengobati, tetapi meningkatkan kualitas hidup secara menyeluruh.'
        ],
        [
            'title' => 'Dasar Akupuntur Modern',
            'cat' => 'Akupuntur',
            'img' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d',
            'content' => 'Akupuntur adalah terapi dengan menusukkan jarum halus pada titik tertentu tubuh untuk merangsang sistem saraf dan energi tubuh. Terapi ini efektif untuk nyeri kronis, stres, dan gangguan tidur.'
        ],
        [
            'title' => 'Pentingnya Medical Check Up',
            'cat' => 'General',
            'img' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074',
            'content' => 'Medical check up penting dilakukan minimal 1 tahun sekali untuk mendeteksi penyakit sejak dini. Banyak penyakit serius seperti diabetes dan hipertensi tidak menunjukkan gejala awal.'
        ],
        [
            'title' => 'Functional Medicine Dasar',
            'cat' => 'Functional',
            'img' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528',
            'content' => 'Functional medicine fokus pada akar penyebab penyakit, bukan hanya gejala. Pendekatan ini menggabungkan nutrisi, gaya hidup, dan kondisi biologis pasien.'
        ],

        ];
        @endphp

        @foreach($articles as $i => $a)

        <div
            data-category="{{ $a['cat'] }}"
            data-aos="fade-up"
            class="article-card bg-white rounded-3xl overflow-hidden shadow hover:shadow-2xl transition">

            <img src="{{ $a['img'] }}" class="h-52 w-full object-cover">

            <div class="p-6">

                <span class="text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full">
                    {{ $a['cat'] }}
                </span>

                <h3 class="mt-4 font-bold text-lg">
                    {{ $a['title'] }}
                </h3>

                <p class="text-gray-500 mt-3 text-sm">
                    Klik untuk membaca penjelasan medis lebih lengkap.
                </p>

                <button
                    onclick="openModal('{{ $a['title'] }}','{{ $a['content'] }}','{{ $a['img'] }}')"
                    class="mt-4 text-blue-600 font-semibold hover:underline">
                    Baca Selengkapnya →
                </button>

            </div>

        </div>

        @endforeach

    </div>
</section>

<!-- MODAL -->
<div id="modal"
class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden">

        <img id="modalImg" class="w-full h-64 object-cover">

        <div class="p-6">

            <h2 id="modalTitle" class="text-2xl font-bold"></h2>

            <p id="modalContent" class="text-gray-600 mt-4 leading-relaxed"></p>

            <button onclick="closeModal()"
            class="mt-6 bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700">
                Tutup
            </button>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>

function openModal(title, content, img)
{
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalContent').innerText = content;
    document.getElementById('modalImg').src = img;
    document.getElementById('modal').classList.remove('hidden');
}

function closeModal()
{
    document.getElementById('modal').classList.add('hidden');
}

function filterArticles(category)
{
    let cards = document.querySelectorAll('.article-card');

    cards.forEach(card => {
        if(category === 'All') {
            card.style.display = 'block';
        } else {
            card.style.display = card.dataset.category === category ? 'block' : 'none';
        }
    });
}

</script>

</x-app-layout>